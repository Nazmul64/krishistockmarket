<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Admin\SiteSetting;
use App\Models\Shop\ShopOrder;
use App\Services\BkashPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BkashGatewayController extends Controller
{
    public function adminIndex(BkashPaymentService $bkash)
    {
        $tokenHealth = $bkash->getTokenHealthStatus();
        return view('admin.ecommerce.bkash_gateway.index', compact('tokenHealth'));
    }

    public function adminUpdate(Request $request)
    {
        $request->validate([
            'bkash_mode'             => 'required|in:sandbox,live',
            'bkash_base_url'         => 'required|url',
            'bkash_app_key'          => 'nullable|string|max:255',
            'bkash_app_secret'       => 'nullable|string|max:255',
            'bkash_username'         => 'nullable|string|max:120',
            'bkash_password'         => 'nullable|string|max:255',
            'bkash_title'            => 'nullable|string|max:120',
            'bkash_discount_percent' => 'nullable|numeric|min:0|max:50',
            'bkash_logo'             => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        $enabled = in_array((string) $request->input('bkash_enabled', '0'), ['1', 'on', 'true'], true) ? '1' : '0';
        SiteSetting::updateOrCreate(['name' => 'bkash_enabled'], ['value' => $enabled]);
        SiteSetting::updateOrCreate(['name' => 'bkash_mode'], ['value' => $request->bkash_mode]);
        SiteSetting::updateOrCreate(['name' => 'bkash_base_url'], ['value' => rtrim(trim($request->bkash_base_url), '/')]);
        SiteSetting::updateOrCreate(['name' => 'bkash_title'], ['value' => trim((string) ($request->bkash_title ?: 'bKash'))]);
        SiteSetting::updateOrCreate(['name' => 'bkash_discount_percent'], ['value' => (string) ((float) $request->input('bkash_discount_percent', 0))]);

        foreach (['bkash_app_key', 'bkash_app_secret', 'bkash_username', 'bkash_password'] as $cred) {
            if ($request->filled($cred)) {
                SiteSetting::updateOrCreate(['name' => $cred], ['value' => trim((string) $request->input($cred))]);
            }
        }

        if ($request->hasFile('bkash_logo')) {
            $dir = public_path('upload/gateways');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $fileName = 'bkash_logo_' . time() . '.' . $request->file('bkash_logo')->getClientOriginalExtension();
            $request->file('bkash_logo')->move($dir, $fileName);
            SiteSetting::updateOrCreate(['name' => 'bkash_logo'], ['value' => 'upload/gateways/' . $fileName]);
        }

        return back()->with('success', 'bKash পেমেন্ট গেটওয়ে সেটিংস সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Public Callback URL from bKash Tokenized Checkout
     */
    public function callback(Request $request, BkashPaymentService $bkash)
    {
        $paymentId = $request->query('paymentID');
        $status = strtolower((string) $request->query('status', ''));

        $order = $paymentId ? ShopOrder::where('bkash_payment_id', $paymentId)->first() : null;

        if ($status !== 'success' || empty($paymentId) || !$order) {
            if ($order && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'failed']);
            }
            return redirect()->route('shop.checkout')
                ->with('error', $status === 'cancel' ? 'আপনি bKash পেমেন্ট বাতিল করেছেন।' : 'bKash পেমেন্ট ব্যর্থ হয়েছে। আবার চেষ্টা করুন।');
        }

        // Prevent duplicate execution if already paid
        if ($order->payment_status === 'paid' && !empty($order->bkash_trx_id)) {
            return redirect()->route('shop.order.success', $order->order_number)
                ->with('success', 'আপনার bKash পেমেন্ট ইতিমধ্যে সম্পন্ন হয়েছে!');
        }

        $exec = $bkash->executePayment($paymentId);
        if (!$exec['success']) {
            $order->update(['payment_status' => 'failed']);
            return redirect()->route('shop.checkout')
                ->with('error', $exec['message'] ?? 'bKash পেমেন্ট ভেরিফাই করা যায়নি।');
        }

        $trxId = $exec['trx_id'];
        $paidAmount = (float) ($exec['amount'] ?: $order->total_amount);
        $payerAccount = $exec['payer_account'] ?? null;

        $history = is_array($order->status_history) ? $order->status_history : (json_decode((string) $order->status_history, true) ?: []);
        $history[] = [
            'status'    => 'paid',
            'note'      => "bKash Online Full Paid (TrxID: {$trxId}, Amount: ৳{$paidAmount}" . ($payerAccount ? ", Wallet: {$payerAccount}" : '') . ")",
            'timestamp' => now()->toDateTimeString(),
        ];

        $order->update([
            'payment_method'         => 'bkash_online',
            'payment_status'         => 'paid',
            'payment_transaction_id' => $trxId,
            'bkash_trx_id'           => $trxId,
            'bkash_payer_account'    => $payerAccount,
            'bkash_paid_amount'      => $paidAmount,
            'order_status'           => 'processing',
            'status_history'         => json_encode($history),
        ]);

        return redirect()->route('shop.order.success', $order->order_number)
            ->with('success', "bKash অনলাইন পেমেন্ট সফলভাবে সম্পন্ন হয়েছে! TrxID: {$trxId}");
    }
}
