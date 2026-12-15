<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Shop\ShopIncompleteOrder;
use App\Models\Shop\ShopOrder;
use App\Models\Shop\ShopOrderItem;
use App\Models\Shop\ShopProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EcommerceInsightsController extends Controller
{
    /**
     * Public capture endpoint for Website & Flutter App checkout
     * Called as soon as a customer enters their phone number on the checkout page.
     */
    public function captureIncomplete(Request $request)
    {
        $rawPhone = trim((string) $request->input('phone', ''));
        $digits = preg_replace('/\D+/', '', $rawPhone);

        if (strlen($digits) < 7) {
            return response()->json(['success' => false, 'message' => 'Phone too short'], 200);
        }

        $itemsInput = $request->input('items', []);
        if (is_string($itemsInput)) {
            $decoded = json_decode($itemsInput, true);
            $itemsInput = is_array($decoded) ? $decoded : [];
        }

        $normalizedItems = [];
        $calcSubtotal = 0;

        foreach ((array) $itemsInput as $item) {
            $pid = $item['product_id'] ?? $item['id'] ?? null;
            $qty = max(1, (int) ($item['quantity'] ?? $item['qty'] ?? 1));
            $price = (float) ($item['price'] ?? 0);
            $name = $item['name'] ?? $item['product_name'] ?? '';
            $image = $item['image'] ?? $item['thumbnail'] ?? '';

            if ($pid && (empty($name) || empty($image) || $price <= 0)) {
                $prod = ShopProduct::find($pid);
                if ($prod) {
                    $name = $name ?: $prod->name;
                    $image = $image ?: ($prod->thumbnail ? asset($prod->thumbnail) : '');
                    $price = $price > 0 ? $price : (float) ($prod->discount_price > 0 ? $prod->discount_price : $prod->regular_price);
                }
            }

            if ($name || $pid) {
                $normalizedItems[] = [
                    'product_id' => $pid,
                    'name' => $name ?: ('Product #' . $pid),
                    'image' => $image,
                    'price' => $price,
                    'qty' => $qty,
                    'size' => $item['selected_size'] ?? $item['size'] ?? null,
                    'color' => $item['selected_color'] ?? $item['color'] ?? null,
                ];
                $calcSubtotal += ($price * $qty);
            }
        }

        $subtotal = $request->filled('subtotal') ? (float) $request->input('subtotal') : $calcSubtotal;
        $sessionKey = $request->input('session_key') ?: (session()->getId() ?: md5($rawPhone . $request->ip()));
        $name = trim((string) $request->input('name', trim($request->input('first_name', '') . ' ' . $request->input('last_name', ''))));
        $source = $request->input('source', $request->expectsJson() && $request->is('api/*') ? 'app' : 'website');

        // Upsert recent incomplete order for same phone within last 24 hours
        $record = ShopIncompleteOrder::where('phone', $rawPhone)
            ->where('status', 'incomplete')
            ->where('updated_at', '>=', now()->subHours(24))
            ->latest()
            ->first();

        $payload = [
            'session_key' => $sessionKey,
            'user_id' => Auth::id() ?? $request->input('user_id'),
            'name' => $name ?: ($record->name ?? null),
            'phone' => $rawPhone,
            'email' => $request->input('email') ?: ($record->email ?? null),
            'district' => $request->input('district') ?: ($request->input('city') ?: ($record->district ?? null)),
            'thana' => $request->input('thana') ?: ($record->thana ?? null),
            'address' => $request->input('address') ?: ($record->address ?? null),
            'items' => !empty($normalizedItems) ? $normalizedItems : ($record->items ?? []),
            'subtotal' => $subtotal > 0 ? $subtotal : ($record->subtotal ?? 0),
            'source' => $source,
            'status' => 'incomplete',
            'ip_address' => $request->ip(),
        ];

        if ($record) {
            $record->update($payload);
        } else {
            $record = ShopIncompleteOrder::create($payload);
        }

        return response()->json([
            'success' => true,
            'id' => $record->id,
        ]);
    }

    /**
     * Mark incomplete order(s) for a phone as converted when real order is placed
     */
    public static function markConvertedByPhone(?string $phone, int $orderId): void
    {
        if (!$phone) {
            return;
        }
        ShopIncompleteOrder::where('phone', trim($phone))
            ->whereIn('status', ['incomplete', 'contacted'])
            ->where('updated_at', '>=', now()->subDays(3))
            ->update([
                'status' => 'converted',
                'converted_order_id' => $orderId,
            ]);
    }

    /**
     * Admin: Incomplete Orders List
     */
    public function incompleteOrders(Request $request)
    {
        $status = $request->get('status', 'incomplete');
        $search = trim((string) $request->get('search', ''));

        $query = ShopIncompleteOrder::with('convertedOrder')->latest('updated_at');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('thana', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $records = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => ShopIncompleteOrder::count(),
            'incomplete' => ShopIncompleteOrder::where('status', 'incomplete')->count(),
            'contacted' => ShopIncompleteOrder::where('status', 'contacted')->count(),
            'converted' => ShopIncompleteOrder::where('status', 'converted')->count(),
            'cancelled' => ShopIncompleteOrder::where('status', 'cancelled')->count(),
        ];

        return view('admin.ecommerce.incomplete_orders.index', compact('records', 'counts', 'status', 'search'));
    }

    public function incompleteUpdateStatus(Request $request, $id)
    {
        $record = ShopIncompleteOrder::findOrFail($id);
        $record->update([
            'status' => $request->input('status', $record->status),
            'admin_note' => $request->input('admin_note', $record->admin_note),
        ]);

        return back()->with('success', 'ইনকমপ্লিট অর্ডারের স্ট্যাটাস আপডেট করা হয়েছে!');
    }

    public function incompleteConvertToOrder($id)
    {
        $record = ShopIncompleteOrder::findOrFail($id);

        if ($record->status === 'converted' && $record->converted_order_id) {
            return redirect()->route('admin.ecommerce.orders.show', $record->converted_order_id)
                ->with('success', 'এই ইনকমপ্লিট অর্ডারটি আগেই মূল অর্ডারে কনভার্ট করা হয়েছে।');
        }

        DB::beginTransaction();
        try {
            $parts = explode(' ', trim($record->name ?: 'Customer'), 2);
            $firstName = $parts[0] ?? 'Customer';
            $lastName = $parts[1] ?? '';

            $order = ShopOrder::create([
                'order_number' => 'ASMI-' . date('ymd') . '-' . strtoupper(Str::random(4)),
                'user_id' => $record->user_id,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => $record->phone,
                'email' => $record->email,
                'address' => $record->address ?: 'ফোন কলের মাধ্যমে ঠিকানা নিশ্চিত করুন',
                'city' => $record->district ?: 'Dhaka',
                'district' => $record->district,
                'thana' => $record->thana,
                'shipping_method' => 'Standard Delivery',
                'shipping_charge' => 0,
                'subtotal' => $record->subtotal,
                'discount_amount' => 0,
                'total_amount' => $record->subtotal,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'notes' => 'Converted from Incomplete Order #' . $record->id . ($record->admin_note ? ' | ' . $record->admin_note : ''),
                'status_history' => [[
                    'status' => 'pending',
                    'comment' => 'অ্যাডমিন দ্বারা ইনকমপ্লিট অর্ডার থেকে কনফার্মড অর্ডারে কনভার্ট করা হয়েছে',
                    'changed_at' => now()->toDateTimeString(),
                    'changed_by' => Auth::user() ? Auth::user()->name : 'Admin',
                ]],
            ]);

            foreach ((array) $record->items as $item) {
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $price = (float) ($item['price'] ?? 0);
                ShopOrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => !empty($item['product_id']) ? $item['product_id'] : null,
                    'product_name' => $item['name'] ?? 'Product',
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $price * $qty,
                    'selected_size' => $item['size'] ?? null,
                    'selected_color' => $item['color'] ?? null,
                ]);
            }

            $record->update([
                'status' => 'converted',
                'converted_order_id' => $order->id,
            ]);

            DB::commit();
            return redirect()->route('admin.ecommerce.orders.show', $order->id)
                ->with('success', "ইনকমপ্লিট অর্ডার সফলভাবে মূল অর্ডার ({$order->order_number})-এ কনভার্ট হয়েছে!");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'কনভার্ট করতে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    public function incompleteDestroy($id)
    {
        ShopIncompleteOrder::findOrFail($id)->delete();
        return back()->with('success', 'ইনকমপ্লিট অর্ডারটি মুছে ফেলা হয়েছে।');
    }

    /**
     * Admin: Order Location Analytics (District & Thana Summary for Ads Boosting)
     */
    public function areaAnalytics(Request $request)
    {
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');
        $selectedDistrict = trim((string) $request->get('district', ''));

        $query = ShopOrder::where('order_status', '!=', 'cancelled');
        if ($fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $orders = $query->get(['id', 'district', 'thana', 'city', 'address', 'total_amount', 'payment_status', 'created_at']);

        $bdDistricts = self::bangladeshDistricts();
        $districtStats = [];
        $thanaStats = [];
        $totalOrders = $orders->count();
        $totalRevenue = 0;

        foreach ($orders as $ord) {
            $totalRevenue += (float) $ord->total_amount;

            // Resolve District (prefer explicit district, then city, then match from address)
            $district = trim((string) ($ord->district ?: $ord->city ?: ''));
            if ($district === '') {
                $district = self::detectDistrictFromAddress((string) $ord->address, $bdDistricts);
            }
            if ($district === '') {
                $district = 'অনির্ধারিত (Unspecified)';
            }

            // Resolve Thana (prefer explicit thana, then parse from address)
            $thana = trim((string) ($ord->thana ?: ''));
            if ($thana === '' && !empty($ord->address)) {
                $thana = self::extractAreaFromAddress((string) $ord->address);
            }
            if ($thana === '') {
                $thana = 'অনির্ধারিত থানা/এলাকা';
            }

            if (!isset($districtStats[$district])) {
                $districtStats[$district] = [
                    'name' => $district,
                    'orders' => 0,
                    'revenue' => 0.0,
                ];
            }
            $districtStats[$district]['orders']++;
            $districtStats[$district]['revenue'] += (float) $ord->total_amount;

            if ($selectedDistrict === '' || strcasecmp($selectedDistrict, $district) === 0) {
                $thanaKey = $thana . '||' . $district;
                if (!isset($thanaStats[$thanaKey])) {
                    $thanaStats[$thanaKey] = [
                        'thana' => $thana,
                        'district' => $district,
                        'orders' => 0,
                        'revenue' => 0.0,
                    ];
                }
                $thanaStats[$thanaKey]['orders']++;
                $thanaStats[$thanaKey]['revenue'] += (float) $ord->total_amount;
            }
        }

        usort($districtStats, fn ($a, $b) => $b['orders'] <=> $a['orders']);
        usort($thanaStats, fn ($a, $b) => $b['orders'] <=> $a['orders']);

        $topDistricts = array_slice($districtStats, 0, 5);
        $topThanas = array_slice($thanaStats, 0, 5);

        return view('admin.ecommerce.area_analytics.index', compact(
            'districtStats',
            'thanaStats',
            'topDistricts',
            'topThanas',
            'totalOrders',
            'totalRevenue',
            'fromDate',
            'toDate',
            'selectedDistrict'
        ));
    }

    public static function bangladeshDistricts(): array
    {
        return [
            'Dhaka', 'Chattogram', 'Gazipur', 'Narayanganj', 'Cumilla', 'Sylhet', 'Rajshahi', 'Khulna',
            'Rangpur', 'Barishal', 'Mymensingh', 'Bogura', 'Jessore', 'Cox\'s Bazar', 'Tangail', 'Narsingdi',
            'Feni', 'Noakhali', 'Brahmanbaria', 'Dinajpur', 'Pabna', 'Sirajganj', 'Faridpur', 'Kushtia',
            'Jamalpur', 'Kishoreganj', 'Netrokona', 'Sherpur', 'Manikganj', 'Munshiganj', 'Madaripur',
            'Gopalganj', 'Shariatpur', 'Rajbari', 'Chandpur', 'Lakshmipur', 'Bandarban', 'Khagrachhari',
            'Rangamati', 'Habiganj', 'Moulvibazar', 'Sunamganj', 'Naogaon', 'Natore', 'Chapainawabganj',
            'Joypurhat', 'Bagerhat', 'Chuadanga', 'Jhenaidah', 'Magura', 'Meherpur', 'Narail', 'Satkhira',
            'Gaibandha', 'Kurigram', 'Lalmonirhat', 'Nilphamari', 'Panchagarh', 'Thakurgaon', 'Barguna',
            'Bhola', 'Jhalokati', 'Patuakhali', 'Pirojpur',
        ];
    }

    private static function detectDistrictFromAddress(string $address, array $districts): string
    {
        $lower = mb_strtolower($address);
        foreach ($districts as $d) {
            if (str_contains($lower, mb_strtolower($d))) {
                return $d;
            }
        }
        return '';
    }

    private static function extractAreaFromAddress(string $address): string
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', $address))));
        if (count($parts) >= 2) {
            return Str::limit($parts[count($parts) - 1], 45, '');
        }
        return Str::limit(trim($address), 45, '');
    }
}
