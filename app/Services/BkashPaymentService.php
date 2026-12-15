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
            ? 'https://tokenized.pay.bka.sh/v1.2.0-beta'
            : 'https://tokenized.sandbox.bka.sh/v1.2.0-beta';
    }

    public function getDiscountPercent(): float
    {
        $pct = (float) setting('bkash_discount_percent', '0');
        return ($pct > 0 && $pct <= 50) ? $pct : 0.0;
    }

    /**
     * Strictly follows bKash Grant Token Integration Guidelines:
     * 1. Reuse existing valid id_token (valid 3600s) from DB.
     * 2. When expired, call Refresh Token API first using stored refresh_token.
     * 3. Enforce max 2 Grant Token API calls per rolling 60-minute window.
     */
    public function getValidToken(): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'bKash পেমেন্ট গেটওয়ে কনফিগার বা সক্রিয় করা নেই।'];
        }

        $mode = $this->getMode();
        $row = DB::table('bkash_tokens')->where('mode', $mode)->first();

        // 1. Reuse existing valid id_token (keep 90s buffer before 3600s expiry)
        if ($row && !empty($row->id_token) && !empty($row->expires_at)) {
            $expiresAt = Carbon::parse($row->expires_at);
            if ($expiresAt->gt(now()->addSeconds(90))) {
                return ['success' => true, 'id_token' => $row->id_token, 'source' => 'cached_reuse'];
            }
        }

        // 2. If expired and refresh_token exists, call Refresh Token API instead of Grant Token
        if ($row && !empty($row->refresh_token)) {
            $refreshResult = $this->requestRefreshToken($mode, $row->refresh_token);
            if ($refreshResult['success']) {
                return $refreshResult;
            }
        }

        // 3. Fallback to Grant Token API with strict rate limit: MAX 2 calls per rolling hour
        $windowStart = ($row && $row->grant_window_start) ? Carbon::parse($row->grant_window_start) : null;
        $callsCount = $row ? (int) $row->grant_calls_count : 0;

        if ($windowStart && $windowStart->gt(now()->subHour())) {
            if ($callsCount >= 2) {
                return [
                    'success' => false,
                    'message' => 'bKash Grant Token hourly limit (2/hour) reached. Please wait until the current window resets or verify credentials.',
                ];
            }
        } else {
            // Reset rolling 1-hour window
            $windowStart = now();
            $callsCount = 0;
        }

        return $this->requestGrantToken($mode, $windowStart, $callsCount);
    }

    protected function requestGrantToken(string $mode, Carbon $windowStart, int $currentCalls): array
    {
        $url = $this->getBaseUrl() . '/tokenized/checkout/token/grant';

        try {
            $resp = Http::timeout(15)->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
                'username'     => setting('bkash_username'),
                'password'     => setting('bkash_password'),
            ])->post($url, [
                'app_key'    => setting('bkash_app_key'),
                'app_secret' => setting('bkash_app_secret'),
            ]);

            $data = $resp->json() ?: [];
            $idToken = $data['id_token'] ?? null;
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

    protected function requestRefreshToken(string $mode, string $refreshToken): array
    {
        $url = $this->getBaseUrl() . '/tokenized/checkout/token/refresh';

        try {
            $resp = Http::timeout(15)->withHeaders([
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
            $idToken = $data['id_token'] ?? null;
            $newRefresh = $data['refresh_token'] ?? $refreshToken;
            $expiresIn = max(300, (int) ($data['expires_in'] ?? 3600));

            if (empty($idToken)) {
                return ['success' => false, 'message' => $data['statusMessage'] ?? 'Refresh token failed'];
            }

            DB::table('bkash_tokens')->where('mode', $mode)->update([
                'id_token'      => $idToken,
                'refresh_token' => $newRefresh,
                'expires_at'    => now()->addSeconds($expiresIn - 60),
                'updated_at'    => now(),
            ]);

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

        $url = $this->getBaseUrl() . '/tokenized/checkout/create';

        try {
            $resp = Http::timeout(20)->withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => $tokenRes['id_token'],
                'X-APP-Key'     => setting('bkash_app_key'),
            ])->post($url, [
                'mode'                  => '0011',
                'payerReference'        => preg_replace('/[^0-9]/', '', (string) $order->phone) ?: '01700000000',
                'callbackURL'           => $callbackUrl,
                'amount'                => number_format((float) $order->total_amount, 2, '.', ''),
                'currency'              => 'BDT',
                'intent'                => 'sale',
                'merchantInvoiceNumber' => $order->order_number,
            ]);

            $data = $resp->json() ?: [];
            if (!empty($data['bkashURL']) && !empty($data['paymentID'])) {
                $order->update(['bkash_payment_id' => $data['paymentID']]);
                return [
                    'success'    => true,
                    'payment_id' => $data['paymentID'],
                    'bkash_url'  => $data['bkashURL'],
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

    public function executePayment(string $paymentId): array
    {
        $tokenRes = $this->getValidToken();
        if (!$tokenRes['success']) {
            return $tokenRes;
        }

        $url = $this->getBaseUrl() . '/tokenized/checkout/execute';

        try {
            $resp = Http::timeout(20)->withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => $tokenRes['id_token'],
                'X-APP-Key'     => setting('bkash_app_key'),
            ])->post($url, [
                'paymentID' => $paymentId,
            ]);

            $data = $resp->json() ?: [];
            $status = $data['transactionStatus'] ?? '';
            $trxId = $data['trxID'] ?? null;

            if ($status === 'Completed' && !empty($trxId)) {
                return [
                    'success' => true,
                    'trx_id'  => $trxId,
                    'amount'  => (float) ($data['amount'] ?? 0),
                    'data'    => $data,
                ];
            }

            return [
                'success' => false,
                'message' => $data['statusMessage'] ?? 'bKash পেমেন্ট সম্পন্ন হয়নি।',
                'data'    => $data,
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'bKash Execute এরর: ' . $e->getMessage()];
        }
    }

    public function getTokenHealthStatus(): array
    {
        $mode = $this->getMode();
        $row = DB::table('bkash_tokens')->where('mode', $mode)->first();
        $isValid = $row && !empty($row->id_token) && !empty($row->expires_at) && Carbon::parse($row->expires_at)->gt(now());
        $windowActive = $row && !empty($row->grant_window_start) && Carbon::parse($row->grant_window_start)->gt(now()->subHour());

        return [
            'mode'           => $mode,
            'has_valid_token' => $isValid,
            'expires_at'     => ($row && $row->expires_at) ? Carbon::parse($row->expires_at)->format('d M, Y h:i A') : null,
            'grant_calls_hr' => $windowActive ? (int) $row->grant_calls_count : 0,
        ];
    }
}
