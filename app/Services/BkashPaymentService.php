<?php

namespace App\Services;

use App\Models\Shop\ShopOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class BkashPaymentService
{
    public function isConfigured(): bool
    {
        return setting('bkash_enabled') === '1'
            && !empty(setting('bkash_app_key'))
            && !empty(setting('bkash_app_secret'))
            && !empty(setting('bkash_username'))
            && !empty(setting('bkash_password'));
    }

    public function getMode(): string
    {
        return setting('bkash_mode', 'sandbox') === 'live' ? 'live' : 'sandbox';
    }

    public function getBaseUrl(): string
    {
        $configured = trim((string) setting('bkash_base_url', ''));
        if ($configured !== '') {
            return rtrim($configured, '/');
        }
        return $this->getMode() === 'live'
            ? 'https://tokenized.pay.bka.sh/v2'
            : 'https://tokenized.sandbox.bka.sh/v2';
    }

    public function isV2(): bool
    {
        return str_ends_with(strtolower($this->getBaseUrl()), '/v2');
    }

    public function getDiscountPercent(): float
    {
        $pct = (float) setting('bkash_discount_percent', '0');
        return ($pct > 0 && $pct <= 50) ? $pct : 0.0;
    }

    protected function endpoint(string $action): string
    {
        $base = $this->getBaseUrl();
        if ($this->isV2()) {
            return match ($action) {
                'grant'   => $base . '/tokenized-checkout/auth/grant-token',
                'refresh' => $base . '/tokenized-checkout/auth/refresh-token',
                'create'  => $base . '/tokenized-checkout/payment/create',
                'execute' => $base . '/tokenized-checkout/payment/execute',
                'query'   => $base . '/tokenized-checkout/query/payment',
                default   => $base,
            };
        }

        return match ($action) {
            'grant'   => $base . '/tokenized/checkout/token/grant',
            'refresh' => $base . '/tokenized/checkout/token/refresh',
            'create'  => $base . '/tokenized/checkout/create',
            'execute' => $base . '/tokenized/checkout/execute',
            'query'   => $base . '/tokenized/checkout/payment/status',
            default   => $base,
        };
    }

    /**
     * Strictly follows bKash Grant/Refresh Token Integration Guidelines:
     * 1. Reuse existing valid id_token (valid 3600s) stored in DB.
     * 2. Before expiry / when expired, call Refresh Token API using refresh_token.
     * 3. Enforce max 2 Grant/Refresh Token calls per rolling 60-minute window.
     * 4. All API calls use 30-second timeout.
     */
    public function getValidToken(): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'bKash পেমেন্ট গেটওয়ে কনফিগার বা সক্রিয় করা নেই।'];
        }

        $mode = $this->getMode();
        $row = DB::table('bkash_tokens')->where('mode', $mode)->first();

        // 1. Reuse existing valid id_token (keep 120s safety buffer before 3600s expiry)
        if ($row && !empty($row->id_token) && !empty($row->expires_at)) {
            $expiresAt = Carbon::parse($row->expires_at);
            if ($expiresAt->gt(now()->addSeconds(120))) {
                return ['success' => true, 'id_token' => $row->id_token, 'source' => 'cached_reuse'];
            }
        }

        // Check rolling 1-hour rate limit (max 2 token calls/hour)
        $windowStart = ($row && $row->grant_window_start) ? Carbon::parse($row->grant_window_start) : null;
        $callsCount = $row ? (int) $row->grant_calls_count : 0;

        if ($windowStart && $windowStart->gt(now()->subHour())) {
            if ($callsCount >= 2) {
                return [
                    'success' => false,
                    'message' => 'bKash Token hourly limit (2/hour) reached. Please wait until the current 1-hour window resets.',
                ];
            }
        } else {
            $windowStart = now();
            $callsCount = 0;
        }

        // 2. Try Refresh Token API first if refresh_token exists
        if ($row && !empty($row->refresh_token)) {
            $refreshResult = $this->requestRefreshToken($mode, $row->refresh_token, $windowStart, $callsCount);
            if ($refreshResult['success']) {
                return $refreshResult;
            }
            $callsCount++;
            if ($callsCount >= 2) {
                return $refreshResult;
            }
        }

        // 3. Fallback to Grant Token API
        return $this->requestGrantToken($mode, $windowStart, $callsCount);
    }

    protected function requestGrantToken(string $mode, Carbon $windowStart, int $currentCalls): array
    {
        $url = $this->endpoint('grant');

        try {
            $resp = Http::timeout(30)->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
                'username'     => setting('bkash_username'),
                'password'     => setting('bkash_password'),
            ])->post($url, [
                'app_key'    => setting('bkash_app_key'),
                'app_secret' => setting('bkash_app_secret'),
            ]);

            $data = $resp->json() ?: [];
            $idToken = $data['id_token'] ?? ($data['token'] ?? null);
            $refreshToken = $data['refresh_token'] ?? null;
            $expiresIn = max(300, (int) ($data['expires_in'] ?? 3600));

            DB::table('bkash_tokens')->updateOrInsert(
                ['mode' => $mode],
                [
                    'id_token'           => $idToken,
                    'refresh_token'      => $refreshToken,
                    'expires_at'         => $idToken ? now()->addSeconds($expiresIn - 60) : null,
                    'grant_window_start' => $windowStart,
                    'grant_calls_count'  => $currentCalls + 1,
                    'updated_at'         => now(),
                    'created_at'         => now(),
                ]
            );

            if (empty($idToken)) {
                return [
                    'success' => false,
                    'message' => $data['statusMessage'] ?? $data['msg'] ?? 'bKash Grant Token পাওয়া যায়নি। ক্রেডেনশিয়াল যাচাই করুন।',
                ];
            }

            return ['success' => true, 'id_token' => $idToken, 'source' => 'grant'];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'bKash Grant Token এরর: ' . $e->getMessage()];
        }
    }

    protected function requestRefreshToken(string $mode, string $refreshToken, Carbon $windowStart, int $currentCalls): array
    {
        $url = $this->endpoint('refresh');

        try {
            $resp = Http::timeout(30)->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
                'username'     => setting('bkash_username'),
                'password'     => setting('bkash_password'),
            ])->post($url, [
                'app_key'       => setting('bkash_app_key'),
                'app_secret'    => setting('bkash_app_secret'),
                'refresh_token' => $refreshToken,
            ]);

            $data = $resp->json() ?: [];
            $idToken = $data['id_token'] ?? ($data['token'] ?? null);
            $newRefresh = $data['refresh_token'] ?? $refreshToken;
            $expiresIn = max(300, (int) ($data['expires_in'] ?? 3600));

            DB::table('bkash_tokens')->where('mode', $mode)->update([
                'id_token'           => $idToken ?: DB::raw('id_token'),
                'refresh_token'      => $newRefresh,
                'expires_at'         => $idToken ? now()->addSeconds($expiresIn - 60) : null,
                'grant_window_start' => $windowStart,
                'grant_calls_count'  => $currentCalls + 1,
                'updated_at'         => now(),
            ]);

            if (empty($idToken)) {
                return ['success' => false, 'message' => $data['statusMessage'] ?? 'Refresh token failed'];
            }

            return ['success' => true, 'id_token' => $idToken, 'source' => 'refresh'];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function createPayment(ShopOrder $order, string $callbackUrl): array
    {
        $tokenRes = $this->getValidToken();
        if (!$tokenRes['success']) {
            return $tokenRes;
        }

        $url = $this->endpoint('create');
        $payerRef = preg_replace('/[^0-9]/', '', (string) $order->phone) ?: '01700000000';

        try {
            $resp = Http::timeout(30)->withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => $tokenRes['id_token'],
                'X-APP-Key'     => setting('bkash_app_key'),
            ])->post($url, [
                'mode'                  => '0011', // Without Agreement (Direct Checkout)
                'payerReference'        => $payerRef,
                'callbackURL'           => $callbackUrl,
                'amount'                => number_format((float) $order->total_amount, 2, '.', ''),
                'currency'              => 'BDT',
                'intent'                => 'sale',
                'merchantInvoiceNumber' => $order->order_number,
            ]);

            $data = $resp->json() ?: [];
            $paymentId = $data['paymentID'] ?? ($data['paymentId'] ?? null);
            $bkashUrl = $data['bkashURL'] ?? ($data['bkashUrl'] ?? null);

            if (!empty($bkashUrl) && !empty($paymentId)) {
                $order->update(['bkash_payment_id' => $paymentId]);
                return [
                    'success'    => true,
                    'payment_id' => $paymentId,
                    'bkash_url'  => $bkashUrl,
                ];
            }

            return [
                'success' => false,
                'message' => $data['statusMessage'] ?? 'bKash পেমেন্ট তৈরি করা যায়নি।',
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'bKash Create Payment এরর: ' . $e->getMessage()];
        }
    }

    /**
     * Execute Payment with automatic Query Payment fallback (per bKash official guidelines)
     */
    public function executePayment(string $paymentId): array
    {
        $tokenRes = $this->getValidToken();
        if (!$tokenRes['success']) {
            return $tokenRes;
        }

        $url = $this->endpoint('execute');
        $payload = $this->isV2() ? ['paymentId' => $paymentId, 'paymentID' => $paymentId] : ['paymentID' => $paymentId];

        try {
            $resp = Http::timeout(30)->withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => $tokenRes['id_token'],
                'X-APP-Key'     => setting('bkash_app_key'),
            ])->post($url, $payload);

            $data = $resp->json() ?: [];
            $status = $data['transactionStatus'] ?? '';
            $trxId = $data['trxID'] ?? ($data['trxId'] ?? null);
            $payerAccount = $data['customerMsisdn'] ?? ($data['payerAccount'] ?? null);

            if ($status === 'Completed' && !empty($trxId)) {
                return [
                    'success'       => true,
                    'trx_id'        => $trxId,
                    'amount'        => (float) ($data['amount'] ?? 0),
                    'payer_account' => $payerAccount,
                    'data'          => $data,
                ];
            }

            // Backup: Query Payment API if Execute did not immediately confirm Completed
            return $this->queryPayment($paymentId, $tokenRes['id_token'], $data['statusMessage'] ?? 'bKash পেমেন্ট সম্পন্ন হয়নি।');
        } catch (\Throwable $e) {
            // Backup: Query Payment on timeout / network hiccup
            return $this->queryPayment($paymentId, $tokenRes['id_token'], 'bKash Execute এরর: ' . $e->getMessage());
        }
    }

    public function queryPayment(string $paymentId, ?string $idToken = null, string $fallbackMsg = 'Payment not completed'): array
    {
        if (empty($idToken)) {
            $tokenRes = $this->getValidToken();
            if (!$tokenRes['success']) {
                return $tokenRes;
            }
            $idToken = $tokenRes['id_token'];
        }

        $url = $this->endpoint('query');
        $payload = $this->isV2() ? ['paymentId' => $paymentId, 'paymentID' => $paymentId] : ['paymentID' => $paymentId];

        try {
            $resp = Http::timeout(30)->withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => $idToken,
                'X-APP-Key'     => setting('bkash_app_key'),
            ])->post($url, $payload);

            $data = $resp->json() ?: [];
            $status = $data['transactionStatus'] ?? '';
            $trxId = $data['trxID'] ?? ($data['trxId'] ?? null);
            $payerAccount = $data['customerMsisdn'] ?? ($data['payerAccount'] ?? null);

            if ($status === 'Completed' && !empty($trxId)) {
                return [
                    'success'       => true,
                    'trx_id'        => $trxId,
                    'amount'        => (float) ($data['amount'] ?? 0),
                    'payer_account' => $payerAccount,
                    'data'          => $data,
                ];
            }

            return [
                'success' => false,
                'message' => $data['statusMessage'] ?? $fallbackMsg,
                'data'    => $data,
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $fallbackMsg];
        }
    }

    public function getTokenHealthStatus(): array
    {
        $mode = $this->getMode();
        $row = DB::table('bkash_tokens')->where('mode', $mode)->first();
        $isValid = $row && !empty($row->id_token) && !empty($row->expires_at) && Carbon::parse($row->expires_at)->gt(now());
        $windowActive = $row && !empty($row->grant_window_start) && Carbon::parse($row->grant_window_start)->gt(now()->subHour());

        return [
            'mode'            => $mode,
            'has_valid_token' => $isValid,
            'expires_at'      => ($row && $row->expires_at) ? Carbon::parse($row->expires_at)->format('d M, Y h:i A') : null,
            'grant_calls_hr'  => $windowActive ? (int) $row->grant_calls_count : 0,
        ];
    }
}
