<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Admin\SiteSetting;
use App\Models\Shop\ShopColor;
use App\Models\Shop\ShopOrder;
use App\Models\Shop\ShopProduct;
use App\Models\Shop\ShopReview;
use App\Models\Shop\ShopSetting;
use App\Models\Shop\ShopSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class EcommerceProModuleController extends Controller
{
    /* =====================================================================
     * 1. TRACKING & DATALAYER SETTINGS (GTM, GA4, Facebook Pixel, TikTok)
     * ===================================================================== */
    public function trackingSettings()
    {
        return view('admin.ecommerce.tracking.index');
    }

    public function updateTrackingSettings(Request $request)
    {
        $toggles = [
            'tracking_master_enabled',
            'tracking_gtm_enabled',
            'tracking_ga4_enabled',
            'tracking_fb_pixel_enabled',
            'tracking_tiktok_enabled',
            'dl_home_view_item_list',
            'dl_home_select_item',
            'dl_home_add_to_cart',
            'dl_cat_view_item_list',
            'dl_cat_select_item',
            'dl_cat_add_to_cart',
            'dl_detail_view_item',
            'dl_detail_add_to_cart',
            'dl_detail_begin_checkout',
            'dl_cart_view_cart',
            'dl_cart_begin_checkout',
            'dl_cart_purchase',
            'dl_landing_order',
        ];

        foreach ($toggles as $key) {
            SiteSetting::updateOrCreate(
                ['name' => $key],
                ['value' => $request->has($key) ? '1' : '0']
            );
        }

        $fields = [
            'tracking_gtm_id',
            'tracking_ga4_id',
            'tracking_fb_pixel_id',
            'tracking_tiktok_id',
        ];

        foreach ($fields as $f) {
            SiteSetting::updateOrCreate(
                ['name' => $f],
                ['value' => trim((string) $request->input($f, ''))]
            );
        }

        return back()->with('success', 'Tracking & DataLayer Settings সফলভাবে সংরক্ষণ করা হয়েছে!');
    }

    /* =====================================================================
     * 2. PRODUCT SIZES & COLORS MASTER CRUD
     * ===================================================================== */
    public function sizes()
    {
        $sizes = ShopSize::orderBy('order_num')->orderBy('id')->get();
        return view('admin.ecommerce.sizes.index', compact('sizes'));
    }

    public function storeSize(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:60',
            'code'      => 'nullable|string|max:30',
            'order_num' => 'nullable|integer',
        ]);

        ShopSize::create([
            'name'      => trim($request->name),
            'code'      => trim((string) ($request->code ?: $request->name)),
            'order_num' => (int) $request->input('order_num', 0),
            'is_active' => true,
        ]);

        return back()->with('success', 'নতুন প্রোডাক্ট সাইজ যুক্ত করা হয়েছে!');
    }

    public function destroySize($id)
    {
        ShopSize::findOrFail($id)->delete();
        return back()->with('success', 'প্রোডাক্ট সাইজ মুছে ফেলা হয়েছে।');
    }

    public function colors()
    {
        $colors = ShopColor::orderBy('order_num')->orderBy('id')->get();
        return view('admin.ecommerce.colors.index', compact('colors'));
    }

    public function storeColor(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:60',
            'hex_code'  => 'required|string|max:20',
            'order_num' => 'nullable|integer',
        ]);

        ShopColor::create([
            'name'      => trim($request->name),
            'hex_code'  => trim($request->hex_code),
            'order_num' => (int) $request->input('order_num', 0),
            'is_active' => true,
        ]);

        return back()->with('success', 'নতুন প্রোডাক্ট কালার যুক্ত করা হয়েছে!');
    }

    public function destroyColor($id)
    {
        ShopColor::findOrFail($id)->delete();
        return back()->with('success', 'প্রোডাক্ট কালার মুছে ফেলা হয়েছে।');
    }

    /* =====================================================================
     * 3. PRODUCT REVIEWS (Customer Submit + Admin Approve / Edit / Modify)
     * ===================================================================== */
    public function reviews(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = ShopReview::with('product')->latest();

        if ($status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($status === 'approved') {
            $query->where('is_approved', true);
        }

        $reviews = $query->paginate(20)->withQueryString();
        $pendingCount = ShopReview::where('is_approved', false)->count();
        $approvedCount = ShopReview::where('is_approved', true)->count();

        return view('admin.ecommerce.reviews.index', compact('reviews', 'status', 'pendingCount', 'approvedCount'));
    }

    public function toggleApproveReview($id)
    {
        $review = ShopReview::findOrFail($id);
        $review->update(['is_approved' => !$review->is_approved]);

        return back()->with('success', $review->is_approved ? 'রিভিউ অ্যাপ্রুভ করা হয়েছে!' : 'রিভিউ আন-অ্যাপ্রুভ করা হয়েছে।');
    }

    public function updateReview(Request $request, $id)
    {
        $review = ShopReview::findOrFail($id);
        $request->validate([
            'customer_name' => 'required|string|max:120',
            'rating'        => 'required|integer|min:1|max:5',
            'review'        => 'required|string|max:2000',
            'admin_reply'   => 'nullable|string|max:1000',
        ]);

        $review->update([
            'customer_name' => $request->customer_name,
            'rating'        => (int) $request->rating,
            'review'        => $request->review,
            'admin_reply'   => $request->admin_reply,
            'is_approved'   => $request->has('is_approved') ? true : $review->is_approved,
        ]);

        return back()->with('success', 'রিভিউ সফলভাবে মডিফাই ও আপডেট করা হয়েছে!');
    }

    public function destroyReview($id)
    {
        ShopReview::findOrFail($id)->delete();
        return back()->with('success', 'রিভিউ মুছে ফেলা হয়েছে।');
    }

    public function submitPublicReview(Request $request, $productId)
    {
        $product = ShopProduct::findOrFail($productId);

        $request->validate([
            'customer_name'  => 'required|string|max:120',
            'customer_phone' => 'nullable|string|max:30',
            'rating'         => 'required|integer|min:1|max:5',
            'review'         => 'required|string|max:1500',
        ]);

        ShopReview::create([
            'product_id'     => $product->id,
            'user_id'        => Auth::id(),
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'rating'         => (int) $request->rating,
            'review'         => $request->review,
            'is_approved'    => false, // Admin must approve
        ]);

        return back()->with('success', 'আপনার মূল্যবান রিভিউ জমা হয়েছে! অ্যাডমিন অ্যাপ্রুভ করার পর এটি প্রোডাক্ট পেজে প্রদর্শিত হবে।');
    }

    /* =====================================================================
     * 4. FRAUD CHECKER (Courier Delivery Ratio + Repeat Order Protection)
     * ===================================================================== */
    public function fraudChecker()
    {
        return view('admin.ecommerce.fraud_checker.index');
    }

    public function updateFraudSettings(Request $request)
    {
        $toggles = [
            'fraud_checker_enabled',
            'fraud_auto_check_orders',
            'fraud_block_repeat_orders',
            'fraud_checkout_otp_enabled',
            'fraud_courier_ratio_check',
        ];
        foreach ($toggles as $t) {
            SiteSetting::updateOrCreate(['name' => $t], ['value' => $request->has($t) ? '1' : '0']);
        }

        $fields = [
            'fraud_good_from'        => '80',
            'fraud_high_risk_below'  => '50',
            'fraud_large_order_bdt'  => '5000',
            'fraud_reuse_hours'      => '24',
            'fraud_cooldown_hours'   => '24',
            'fraud_api_provider'     => 'bdcourier',
            'fraud_bdcourier_url'    => 'https://bdcourier.com/api/courier-check',
            'fraud_bdcourier_key'    => '',
            'fraud_smsoft_url'       => 'https://smsoft.net/fraud/api/v1/check',
            'fraud_smsoft_key'       => '',
        ];
        foreach ($fields as $k => $default) {
            if ($request->has($k)) {
                SiteSetting::updateOrCreate(['name' => $k], ['value' => trim((string) $request->input($k, $default))]);
            }
        }

        return back()->with('success', 'Fraud Checker সেটিংস সফলভাবে আপডেট করা হয়েছে!');
    }

    public function checkMobileFraud(Request $request)
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $request->input('phone', ''));
        if (strlen($phone) < 10) {
            return response()->json(['success' => false, 'message' => 'সঠিক মোবাইল নম্বর দিন (যেমন: 01XXXXXXXXX)।'], 422);
        }

        $localTotal = ShopOrder::where('phone', 'like', '%' . substr($phone, -10))->count();
        $localDelivered = ShopOrder::where('phone', 'like', '%' . substr($phone, -10))->where('order_status', 'delivered')->count();
        $localCancelled = ShopOrder::where('phone', 'like', '%' . substr($phone, -10))->where('order_status', 'cancelled')->count();

        $provider = setting('fraud_api_provider', 'bdcourier');
        $apiKey = $provider === 'smsoft' ? setting('fraud_smsoft_key') : setting('fraud_bdcourier_key');
        $apiUrl = $provider === 'smsoft'
            ? (setting('fraud_smsoft_url') ?: 'https://smsoft.net/fraud/api/v1/check')
            : (setting('fraud_bdcourier_url') ?: 'https://bdcourier.com/api/courier-check');

        $externalData = null;
        $totalParcels = $localTotal;
        $deliveredParcels = $localDelivered;
        $cancelledParcels = $localCancelled;
        $couriersBreakdown = [];

        if (!empty($apiKey)) {
            try {
                $resp = Http::timeout(8)
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $apiKey,
                        'Accept'        => 'application/json',
                    ])
                    ->post($apiUrl, ['phone' => $phone]);

                if ($resp->successful()) {
                    $externalData = $resp->json();
                    $summary = $externalData['courierData']['summary'] ?? ($externalData['summary'] ?? null);
                    if (is_array($summary)) {
                        $totalParcels = (int) ($summary['total_parcel'] ?? $summary['total'] ?? $localTotal);
                        $deliveredParcels = (int) ($summary['success_parcel'] ?? $summary['delivered'] ?? $localDelivered);
                        $cancelledParcels = (int) ($summary['cancelled_parcel'] ?? $summary['cancelled'] ?? $localCancelled);
                    }
                    if (isset($externalData['courierData']) && is_array($externalData['courierData'])) {
                        foreach ($externalData['courierData'] as $cname => $cdata) {
                            if ($cname === 'summary' || !is_array($cdata)) continue;
                            $couriersBreakdown[] = [
                                'name'      => ucfirst($cname),
                                'total'     => (int) ($cdata['total_parcel'] ?? 0),
                                'delivered' => (int) ($cdata['success_parcel'] ?? 0),
                                'cancelled' => (int) ($cdata['cancelled_parcel'] ?? 0),
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Fallback gracefully to local order history
            }
        }

        $ratio = $totalParcels > 0 ? (int) round(($deliveredParcels / $totalParcels) * 100) : 100;
        $goodFrom = (int) (setting('fraud_good_from') ?: 80);
        $highRiskBelow = (int) (setting('fraud_high_risk_below') ?: 50);

        $riskLabel = $totalParcels === 0
            ? 'New Customer'
            : ($ratio >= $goodFrom ? 'Good' : ($ratio < $highRiskBelow ? 'High Risk' : 'Moderate'));

        if ($request->filled('order_id')) {
            ShopOrder::where('id', $request->order_id)->update([
                'fraud_score'  => $ratio,
                'fraud_status' => $riskLabel,
            ]);
        }

        return response()->json([
            'success'          => true,
            'phone'            => $phone,
            'success_ratio'    => $ratio,
            'risk_label'       => $riskLabel,
            'total_parcels'    => $totalParcels,
            'delivered'        => $deliveredParcels,
            'cancelled'        => $cancelledParcels,
            'local_total'      => $localTotal,
            'local_delivered'  => $localDelivered,
            'local_cancelled'  => $localCancelled,
            'couriers'         => $couriersBreakdown,
            'source'           => $externalData ? $provider : 'local_history',
        ]);
    }

    /* =====================================================================
     * 5. STEADFAST & PATHAO COURIER AUTO-SYNC STATUS
     * ===================================================================== */
    public function syncOrderCourierStatus($id)
    {
        $order = ShopOrder::findOrFail($id);
        $result = $this->performCourierSync($order);

        if (request()->expectsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function syncAllCouriers()
    {
        $orders = ShopOrder::whereNotNull('courier_name')
            ->whereIn('order_status', ['pending', 'processing', 'shipped'])
            ->latest()
            ->take(50)
            ->get();

        $synced = 0;
        foreach ($orders as $order) {
            $res = $this->performCourierSync($order);
            if ($res['success']) {
                $synced++;
            }
        }

        return back()->with('success', "মোট {$synced} টি কুরিয়ার অর্ডারের স্ট্যাটাস সফলভাবে সিঙ্ক করা হয়েছে!");
    }

    protected function performCourierSync(ShopOrder $order): array
    {
        $courier = strtolower((string) $order->courier_name);
        $settings = ShopSetting::pluck('value', 'key')->toArray();

        if (str_contains($courier, 'steadfast')) {
            $apiKey = $settings['steadfast_api_key'] ?? '';
            $secretKey = $settings['steadfast_secret_key'] ?? '';
            $baseUrl = rtrim($settings['steadfast_url'] ?? 'https://portal.packzy.com/api/v1', '/');

            if (empty($apiKey) || empty($secretKey)) {
                return ['success' => false, 'message' => 'Steadfast API Key / Secret Key সেট করা নেই।'];
            }

            try {
                $endpoint = !empty($order->courier_consignment_id)
                    ? "{$baseUrl}/status_by_cid/{$order->courier_consignment_id}"
                    : "{$baseUrl}/status_by_invoice/{$order->order_number}";

                $resp = Http::timeout(10)->withHeaders([
                    'Api-Key'    => $apiKey,
                    'Secret-Key' => $secretKey,
                    'Accept'     => 'application/json',
                ])->get($endpoint);

                if (!$resp->successful()) {
                    return ['success' => false, 'message' => 'Steadfast API থেকে স্ট্যাটাস পাওয়া যায়নি (' . $resp->status() . ')।'];
                }

                $data = $resp->json();
                $deliveryStatus = strtolower((string) ($data['delivery_status'] ?? ''));

                return $this->applySyncedStatus($order, $deliveryStatus, 'Steadfast');
            } catch (\Throwable $e) {
                return ['success' => false, 'message' => 'Steadfast সিঙ্ক এরর: ' . $e->getMessage()];
            }
        }

        if (str_contains($courier, 'pathao')) {
            $baseUrl = rtrim($settings['pathao_url'] ?? 'https://api-hermes.pathao.com', '/');
            $clientId = $settings['pathao_client_id'] ?? '';
            $clientSecret = $settings['pathao_client_secret'] ?? '';
            $username = $settings['pathao_username'] ?? '';
            $password = $settings['pathao_password'] ?? '';
            $cid = $order->courier_consignment_id ?: $order->tracking_code;

            if (empty($clientId) || empty($clientSecret) || empty($cid)) {
                return ['success' => false, 'message' => 'Pathao Credentials বা Consignment ID পাওয়া যায়নি।'];
            }

            try {
                $tokenResp = Http::timeout(10)->post("{$baseUrl}/aladdin/api/v1/issue-token", [
                    'client_id'     => $clientId,
                    'client_secret' => $clientSecret,
                    'username'      => $username,
                    'password'      => $password,
                    'grant_type'    => 'password',
                ]);
                $accessToken = $tokenResp->json('access_token');
                if (empty($accessToken)) {
                    return ['success' => false, 'message' => 'Pathao Access Token পাওয়া যায়নি।'];
                }

                $infoResp = Http::timeout(10)->withToken($accessToken)
                    ->get("{$baseUrl}/aladdin/api/v1/orders/{$cid}/info");

                $deliveryStatus = strtolower((string) ($infoResp->json('data.order_status') ?? ''));
                return $this->applySyncedStatus($order, $deliveryStatus, 'Pathao');
            } catch (\Throwable $e) {
                return ['success' => false, 'message' => 'Pathao সিঙ্ক এরর: ' . $e->getMessage()];
            }
        }

        return ['success' => false, 'message' => 'এই অর্ডারটি এখনো Steadfast বা Pathao কুরিয়ারে পাঠানো হয়নি।'];
    }

    protected function applySyncedStatus(ShopOrder $order, string $deliveryStatus, string $provider): array
    {
        if ($deliveryStatus === '') {
            return ['success' => false, 'message' => "{$provider} থেকে কোনো ডেলিভারি স্ট্যাটাস পাওয়া যায়নি।"];
        }

        $newOrderStatus = $order->order_status;
        $newPaymentStatus = $order->payment_status;

        if (in_array($deliveryStatus, ['delivered', 'partial_delivered'], true)) {
            $newOrderStatus = 'delivered';
            if (strtolower((string) $order->payment_method) === 'cod') {
                $newPaymentStatus = 'paid';
            }
        } elseif (in_array($deliveryStatus, ['cancelled', 'returned', 'return'], true)) {
            $newOrderStatus = 'cancelled';
        } elseif (in_array($deliveryStatus, ['in_review', 'pending', 'pickup_requested', 'picked'], true)) {
            $newOrderStatus = 'processing';
        } elseif (in_array($deliveryStatus, ['in_transit', 'at_sorting_hub', 'assigned_for_delivery', 'out_for_delivery'], true)) {
            $newOrderStatus = 'shipped';
        }

        $order->update([
            'courier_status'    => $deliveryStatus,
            'courier_synced_at' => now(),
            'order_status'      => $newOrderStatus,
            'payment_status'    => $newPaymentStatus,
        ]);

        return [
            'success'        => true,
            'courier_status' => $deliveryStatus,
            'order_status'   => $newOrderStatus,
            'message'        => "{$provider} স্ট্যাটাস আপডেট হয়েছে: {$deliveryStatus} (Order: {$newOrderStatus})",
        ];
    }
}
