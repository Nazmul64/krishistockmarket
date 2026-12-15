<?php

namespace App\Http\Controllers;

use App\Models\Shop\ShopCategory;
use App\Models\Shop\ShopSubcategory;
use App\Models\Shop\ShopProduct;
use App\Models\Shop\ShopProductVariant;
use App\Models\Shop\ShopOrder;
use App\Models\Shop\ShopOrderItem;
use App\Models\Shop\ShopSlider;
use App\Models\Shop\ShopBanner;
use App\Models\Shop\ShopBrand;
use App\Models\Shop\ShopShippingZone;
use App\Models\Shop\ShopPaymentMethod;
use App\Models\Shop\ShopCoupon;
use App\Models\Shop\ShopComboOffer;
use App\Models\Shop\ShopSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EcommerceShopController extends Controller
{
    /**
     * Display the main shop storefront.
     */
    public function index(Request $request)
    {
        $categories = ShopCategory::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->orderBy('order_num', 'asc');
        }])->where('is_active', true)->orderBy('order_num', 'asc')->get();

        $sliders = ShopSlider::where('is_active', true)->orderBy('order_num', 'asc')->get();
        $banners = ShopBanner::where('is_active', true)->orderBy('order_num', 'asc')->get();
        $brands = ShopBrand::where('is_active', true)->orderBy('order_num', 'asc')->get();
        $settings = ShopSetting::all()->pluck('value', 'key');

        $searchQuery = trim($request->get('search', ''));
        $categorySlug = $request->get('category');
        $subcategorySlug = $request->get('subcategory');
        $brandSlug = $request->get('brand');
        $badgeFilter = $request->get('badge');

        $activeCategory = null;
        $activeSubcategory = null;
        $activeBrand = null;

        // Base query for filtered listing
        $query = ShopProduct::where('is_active', true);

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('name', 'like', "%{$searchQuery}%")
                  ->orWhere('name_bn', 'like', "%{$searchQuery}%")
                  ->orWhere('sku', 'like', "%{$searchQuery}%")
                  ->orWhere('brand', 'like', "%{$searchQuery}%")
                  ->orWhere('description', 'like', "%{$searchQuery}%");
            });
        }

        if ($categorySlug) {
            $activeCategory = ShopCategory::where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($subcategorySlug) {
            $activeSubcategory = ShopSubcategory::where('slug', $subcategorySlug)->first();
            if ($activeSubcategory) {
                $query->where('subcategory_id', $activeSubcategory->id);
            }
        }

        if ($brandSlug) {
            $activeBrand = ShopBrand::where('slug', $brandSlug)->first();
            if ($activeBrand) {
                $query->where('brand_id', $activeBrand->id);
            }
        }

        if ($badgeFilter) {
            if ($badgeFilter === 'winter-essentials') {
                $query->where(function ($q) {
                    $q->where('is_winter_essential', true)
                      ->orWhere('name', 'like', '%oil%')
                      ->orWhere('name', 'like', '%rice%')
                      ->orWhere('is_exclusive', true);
                });
            } elseif ($badgeFilter === 'monthly-bazar') {
                $query->where(function ($q) {
                    $q->where('is_monthly_bazar', true)
                      ->orWhere('is_featured', true);
                });
            } elseif ($badgeFilter === 'combo-offers') {
                $query->where(function ($q) {
                    $q->where('is_combo_offer', true)
                      ->orWhereNotNull('old_price');
                });
            } elseif ($badgeFilter === 'daily-offers') {
                $query->where(function ($q) {
                    $q->where('is_daily_offer', true)
                      ->orWhere('is_exclusive', true);
                });
            } elseif ($badgeFilter === 'popular') {
                $query->where(function ($q) {
                    $q->where('is_popular', true)
                      ->orWhere('is_featured', true);
                });
            } elseif ($badgeFilter === 'new-arrivals') {
                $query->where('is_new_arrival', true);
            } elseif ($badgeFilter === 'trending') {
                $query->where('is_trending', true);
            } elseif ($badgeFilter === 'best-selling') {
                $query->where('is_best_selling', true);
            }
        }

        $isFiltered = ($searchQuery !== '' || $categorySlug || $subcategorySlug || $brandSlug || $badgeFilter);

        // Exclusive deals for slider / section
        $exclusiveDeals = ShopProduct::where('is_active', true)
            ->where(function ($q) {
                $q->where('is_exclusive', true)
                  ->orWhere('is_combo_offer', true)
                  ->orWhere('is_daily_offer', true)
                  ->orWhereNotNull('old_price');
            })
            ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc')
            ->take(12)
            ->get();

        // Featured products
        $featuredProducts = ShopProduct::where('is_active', true)
            ->where(function ($q) {
                $q->where('is_featured', true)
                  ->orWhere('is_popular', true);
            })
            ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc')
            ->take(12)
            ->get();

        // Explore Our Products collections
        $newArrivalProducts = ShopProduct::where('is_active', true)
            ->where('is_new_arrival', true)
            ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc')
            ->take(12)
            ->get();

        $trendingProducts = ShopProduct::where('is_active', true)
            ->where('is_trending', true)
            ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
            ->orderBy('price', 'desc')
            ->take(12)
            ->get();

        $popularProducts = ShopProduct::where('is_active', true)
            ->where('is_popular', true)
            ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc')
            ->take(12)
            ->get();

        // Category-wise product rows (Food, Baby Food & Care, Beauty & Health, etc.)
        $categorySections = ShopCategory::where('is_active', true)
            ->with(['products' => function ($q) {
                $q->where('is_active', true)
                  ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
                  ->orderBy('id', 'asc')
                  ->take(12);
            }])
            ->orderBy('order_num', 'asc')
            ->get();

        // Paginated products (for browse / filter mode)
        $products = $query->orderBy('id', 'asc')->paginate(20)->withQueryString();

        // Monthly Bazar products showcase for storefront entrance (right below slider)
        $monthlyBazarProducts = ShopProduct::where('is_active', true)
            ->where(function ($q) {
                $q->where('is_monthly_bazar', true)
                  ->orWhere('is_featured', true);
            })
            ->orderByRaw("CASE WHEN image LIKE 'uploads/products/%' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc')
            ->take(16)
            ->get();

        // Specific Banner for badge / collection page (e.g. Monthly Bazar, Daily Offers)
        $pageBanner = null;
        if ($badgeFilter) {
            $posKey = str_replace('-', '_', $badgeFilter);
            $pageBanner = ShopBanner::where('position', $posKey)->where('is_active', true)->orderBy('order_num', 'asc')->first();
        }

        return view('frontend.shop.index', compact(
            'categories',
            'sliders',
            'banners',
            'brands',
            'settings',
            'monthlyBazarProducts',
            'exclusiveDeals',
            'featuredProducts',
            'newArrivalProducts',
            'trendingProducts',
            'popularProducts',
            'categorySections',
            'products',
            'isFiltered',
            'searchQuery',
            'activeCategory',
            'activeSubcategory',
            'activeBrand',
            'badgeFilter',
            'pageBanner'
        ));
    }

    /**
     * Show single product details.
     */
    public function show($slug)
    {
        $categories = ShopCategory::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->orderBy('order_num', 'asc');
        }])->where('is_active', true)->orderBy('order_num', 'asc')->get();

        $settings = ShopSetting::all()->pluck('value', 'key');

        $product = ShopProduct::with([
                'category',
                'subcategory',
                'images',
                'variants' => function ($q) {
                    $q->where('is_active', true);
                }
            ])
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int)$slug);
                }
            })
            ->where('is_active', true)
            ->firstOrFail();

        // Related products in the same category or subcategory
        $relatedProducts = ShopProduct::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                if ($product->category_id) {
                    $q->where('category_id', $product->category_id);
                }
            })
            ->take(8)
            ->get();

        if ($relatedProducts->count() < 4) {
            $moreProducts = ShopProduct::where('is_active', true)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->take(8 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->merge($moreProducts);
        }

        return view('frontend.shop.show', compact('categories', 'product', 'relatedProducts', 'settings'));
    }

    /**
     * Checkout page.
     */
    public function checkout()
    {
        $categories = ShopCategory::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->orderBy('order_num', 'asc');
        }])->where('is_active', true)->orderBy('order_num', 'asc')->get();

        $shippingZones = ShopShippingZone::where('is_active', true)->orderBy('order_num', 'asc')->get();
        // Payment methods: COD is always available; Online gateways (bKash, Nagad, Rocket) ONLY show if API key is configured in admin panel
        $paymentMethods = ShopPaymentMethod::where('is_active', true)
            ->where(function ($query) {
                $query->where('code', 'cod')
                      ->orWhere(function ($q) {
                          $q->whereNotNull('api_key')
                            ->where('api_key', '!=', '');
                      });
            })
            ->orderBy('order_num', 'asc')
            ->get();
        $settings = ShopSetting::all()->pluck('value', 'key');

        $user = Auth::user();

        return view('frontend.shop.checkout', compact('categories', 'user', 'shippingZones', 'paymentMethods', 'settings'));
    }

    /**
     * Apply coupon code endpoint.
     */
    public function applyCoupon(Request $request)
    {
        $code = strtoupper(trim($request->input('code', '')));
        $subtotal = (float)$request->input('subtotal', 0);

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'কুপন কোড প্রদান করুন'], 422);
        }

        $coupon = ShopCoupon::where('code', $code)->where('is_active', true)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'অবৈধ অথবা মেয়াদোত্তীর্ণ কুপন কোড!'], 404);
        }

        $today = date('Y-m-d');
        if ($coupon->start_date && $today < $coupon->start_date) {
            return response()->json(['success' => false, 'message' => 'এই কুপনের অফার এখনো শুরু হয়নি!'], 400);
        }
        if ($coupon->end_date && $today > $coupon->end_date) {
            return response()->json(['success' => false, 'message' => 'এই কুপনটির মেয়াদ শেষ হয়ে গেছে!'], 400);
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return response()->json(['success' => false, 'message' => 'এই কুপন ব্যবহারের সর্বোচ্চ সীমা শেষ হয়েছে!'], 400);
        }

        if ($coupon->min_order_amount && $subtotal < $coupon->min_order_amount) {
            return response()->json([
                'success' => false, 
                'message' => 'এই কুপন ব্যবহারের জন্য সর্বনিম্ন ৳' . number_format($coupon->min_order_amount, 0) . ' টাকার পণ্য অর্ডার করতে হবে!'
            ], 400);
        }

        // Calculate discount
        $discount = 0;
        if ($coupon->discount_type === 'percentage') {
            $discount = ($subtotal * $coupon->discount_amount) / 100;
            if ($coupon->max_discount && $discount > $coupon->max_discount) {
                $discount = (float)$coupon->max_discount;
            }
        } else {
            $discount = (float)$coupon->discount_amount;
        }

        $discount = min($discount, $subtotal);

        return response()->json([
            'success' => true,
            'code' => $coupon->code,
            'discount' => round($discount, 2),
            'discount_formatted' => '৳ ' . number_format($discount, 0),
            'message' => 'কুপন সফলভাবে প্রয়োগ হয়েছে! আপনি ৳' . number_format($discount, 0) . ' ছাড় পেয়েছেন।'
        ]);
    }

    /**
     * Record incomplete order (Draft/Abandoned checkout tracking)
     */
    public function recordIncompleteOrder(Request $request)
    {
        $phone = trim($request->input('phone', ''));
        $firstName = trim($request->input('first_name', ''));
        $lastName = trim($request->input('last_name', ''));
        $address = trim($request->input('address', ''));
        $city = trim($request->input('city', 'Dhaka'));
        $rawItems = $request->input('items', []);

        if (empty($phone) || strlen($phone) < 6) {
            return response()->json(['success' => false, 'message' => 'ফোন নম্বর প্রয়োজন'], 422);
        }

        if (is_string($rawItems)) {
            $itemsData = json_decode($rawItems, true) ?? [];
        } else {
            $itemsData = (array)$rawItems;
        }

        if (empty($itemsData)) {
            return response()->json(['success' => false, 'message' => 'ব্যাগ খালি'], 422);
        }

        $subtotal = 0;
        foreach ($itemsData as $item) {
            $qty = max(1, (int)($item['quantity'] ?? 1));
            $price = (float)($item['price'] ?? 0);
            $subtotal += ($price * $qty);
        }

        $shippingCharge = (float)$request->input('shipping_charge', 0);
        $totalAmount = $subtotal + $shippingCharge;

        $existingOrderId = $request->input('incomplete_order_id') ?: $request->session()->get('shop_incomplete_order_id');
        $order = null;

        if ($existingOrderId) {
            $order = ShopOrder::where('id', $existingOrderId)->where('order_status', 'incomplete')->first();
        }

        if (!$order) {
            $order = ShopOrder::where('phone', $phone)
                ->where('order_status', 'incomplete')
                ->where('created_at', '>=', now()->subHours(3))
                ->latest()
                ->first();
        }

        $historyEntry = [
            'status' => 'incomplete',
            'comment' => 'গ্রাহক চেকআউটে তথ্য পূরণ করেছেন কিন্তু অর্ডার কনফার্ম করেননি (অসম্পূর্ণ অর্ডার)।',
            'time' => now()->toDateTimeString()
        ];

        DB::beginTransaction();
        try {
            if ($order) {
                $order->update([
                    'first_name' => $firstName ?: $order->first_name,
                    'last_name' => $lastName ?: $order->last_name,
                    'phone' => $phone,
                    'address' => $address ?: $order->address,
                    'city' => $city ?: $order->city,
                    'subtotal' => $subtotal,
                    'shipping_charge' => $shippingCharge,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->input('payment_method', 'cod'),
                ]);

                ShopOrderItem::where('order_id', $order->id)->delete();
                foreach ($itemsData as $item) {
                    ShopOrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['id'] ?? null,
                        'product_name' => $item['name'] ?? 'Product',
                        'sku' => $item['sku'] ?? null,
                        'price' => (float)($item['price'] ?? 0),
                        'quantity' => max(1, (int)($item['quantity'] ?? 1)),
                        'total' => (float)($item['price'] ?? 0) * max(1, (int)($item['quantity'] ?? 1)),
                    ]);
                }
            } else {
                $orderNumber = 'INCOMP-' . date('ymd') . '-' . strtoupper(Str::random(4));
                $order = ShopOrder::create([
                    'order_number' => $orderNumber,
                    'user_id' => Auth::id() ?? null,
                    'first_name' => $firstName ?: 'Guest',
                    'last_name' => $lastName,
                    'phone' => $phone,
                    'ip_address' => $request->ip(),
                    'platform' => 'Website',
                    'address' => $address ?: 'অসম্পূর্ণ ঠিকানা',
                    'city' => $city,
                    'shipping_method' => $request->input('shipping_method', 'inside_dhaka'),
                    'shipping_charge' => $shippingCharge,
                    'subtotal' => $subtotal,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->input('payment_method', 'cod'),
                    'payment_status' => 'pending',
                    'order_status' => 'incomplete',
                    'status_history' => [$historyEntry],
                    'notes' => 'অসম্পূর্ণ অর্ডার (কাস্টমার বের হয়ে গেছেন)',
                ]);

                foreach ($itemsData as $item) {
                    ShopOrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['id'] ?? null,
                        'product_name' => $item['name'] ?? 'Product',
                        'sku' => $item['sku'] ?? null,
                        'price' => (float)($item['price'] ?? 0),
                        'quantity' => max(1, (int)($item['quantity'] ?? 1)),
                        'total' => (float)($item['price'] ?? 0) * max(1, (int)($item['quantity'] ?? 1)),
                    ]);
                }
            }

            DB::commit();
            $request->session()->put('shop_incomplete_order_id', $order->id);

            return response()->json([
                'success' => true,
                'incomplete_order_id' => $order->id,
                'order_number' => $order->order_number
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Place an order from checkout.
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'phone' => 'required|string|max:25',
            'address' => 'required|string',
            'city' => 'nullable|string|max:100',
            'items' => 'required',
        ]);

        $rawItems = $request->items;
        if (is_string($rawItems)) {
            $itemsData = json_decode($rawItems, true) ?? [];
        } else {
            $itemsData = (array)$rawItems;
        }

        if (empty($itemsData)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'আপনার ব্যাগে কোনো পণ্য নেই!'], 422);
            }
            return back()->with('error', 'আপনার ব্যাগে কোনো পণ্য নেই!');
        }

        // Calculate shipping charges dynamically from DB or fallback
        $shippingZoneId = $request->shipping_zone_id;
        $shippingMethod = $request->shipping_method ?: 'dhaka_free';
        $shippingCharge = 0;

        if ($shippingZoneId) {
            $zone = ShopShippingZone::find($shippingZoneId);
            if ($zone) {
                $shippingCharge = (float)$zone->charge;
                $shippingMethod = $zone->name;
            }
        } else {
            if ($shippingMethod === 'inside_dhaka') {
                $shippingCharge = 60;
            } elseif ($shippingMethod === 'outside_dhaka') {
                $shippingCharge = 120;
            } else {
                $shippingCharge = 0;
            }
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $orderItemsToCreate = [];

            foreach ($itemsData as $item) {
                $productId = $item['id'] ?? null;
                $quantity = max(1, (int)($item['quantity'] ?? 1));
                $price = (float)($item['price'] ?? 0);
                $productName = $item['name'] ?? 'Product';
                $sku = $item['sku'] ?? null;
                $variantDetails = $item['variant_details'] ?? null;

                // Verify with DB if product exists
                if ($productId) {
                    $dbProduct = ShopProduct::find($productId);
                    if ($dbProduct) {
                        $price = (float)$dbProduct->price;
                        $productName = $dbProduct->name;
                        $sku = $dbProduct->sku;

                        // Safely deduct stock
                        $dbProduct->stock_quantity = max(0, $dbProduct->stock_quantity - $quantity);
                        $dbProduct->save();

                        // Sync deduction with SuperShop branch inventory and audit movement
                        try {
                            $primaryBranch = \App\Models\SuperShop\Branch::where('status', 'active')->first();
                            if ($primaryBranch) {
                                $bInv = \App\Models\SuperShop\BranchInventory::where('branch_id', $primaryBranch->id)
                                    ->where('product_id', $productId)
                                    ->first();
                                if ($bInv) {
                                    $bInv->stock_quantity = max(0, $bInv->stock_quantity - $quantity);
                                    $bInv->save();
                                }
                                \App\Models\SuperShop\StockMovement::create([
                                    'branch_id' => $primaryBranch->id,
                                    'product_id' => $productId,
                                    'type' => 'ecommerce_sale',
                                    'quantity' => -$quantity,
                                    'balance_after' => $dbProduct->stock_quantity,
                                    'reference_no' => 'WEB-ORDER',
                                    'user_id' => Auth::id() ?: null,
                                    'notes' => 'ই-কমার্স ওয়েবসাইট অর্ডার',
                                ]);
                            }
                        } catch (\Throwable $stockEx) {
                            // Non-blocking
                        }
                    }
                }

                $lineTotal = $price * $quantity;
                $subtotal += $lineTotal;

                $orderItemsToCreate[] = [
                    'product_id' => $productId,
                    'product_name' => $productName,
                    'sku' => $sku,
                    'variant_details' => $variantDetails,
                    'selected_size' => $item['selected_size'] ?? ($variantDetails['size'] ?? null),
                    'selected_color' => $item['selected_color'] ?? ($variantDetails['color'] ?? null),
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $lineTotal,
                ];
            }

            // Coupon discount calculation
            $discountAmount = 0;
            $couponCode = null;
            if ($request->filled('coupon_code')) {
                $coupon = ShopCoupon::where('code', strtoupper(trim($request->coupon_code)))
                    ->where('is_active', true)
                    ->first();
                if ($coupon) {
                    if ($coupon->discount_type === 'percentage') {
                        $discountAmount = ($subtotal * $coupon->discount_amount) / 100;
                        if ($coupon->max_discount && $discountAmount > $coupon->max_discount) {
                            $discountAmount = (float)$coupon->max_discount;
                        }
                    } else {
                        $discountAmount = (float)$coupon->discount_amount;
                    }
                    $discountAmount = min($discountAmount, $subtotal);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }

            $payMethod = $request->payment_method ?: 'cod';

            // bKash Online Instant Discount Calculation (Admin-configured %)
            $bkashDiscountAmount = 0;
            if ($payMethod === 'bkash_online') {
                $bkashSvc = app(\App\Services\BkashPaymentService::class);
                $bkashPct = $bkashSvc->getDiscountPercent();
                if ($bkashPct > 0) {
                    $bkashDiscountAmount = round((max(0, $subtotal - $discountAmount) * $bkashPct) / 100, 2);
                    $discountAmount += $bkashDiscountAmount;
                }
            }

            $totalAmount = max(0, ($subtotal - $discountAmount)) + $shippingCharge;
            $orderNumber = 'ASMI-' . date('ymd') . '-' . strtoupper(Str::random(4));

            $payLabel = ($payMethod === 'cod')
                ? 'ক্যাশ অন ডেলিভারি (Cash on Delivery)'
                : ($payMethod === 'bkash_online' ? 'bKash Online Payment (Gateway)' : ('অনলাইন পেমেন্ট: ' . strtoupper($payMethod)));

            $initialHistory = [
                [
                    'status' => 'pending',
                    'comment' => "গ্রাহক দ্বারা নতুন অর্ডার সফলভাবে তৈরি করা হয়েছে। [পদ্ধতি: {$payLabel}]",
                    'time' => now()->toDateTimeString()
                ]
            ];

            // Check if converting an incomplete order
            $existingIncId = $request->input('incomplete_order_id') ?: $request->session()->get('shop_incomplete_order_id');
            $existingIncomplete = null;
            if ($existingIncId) {
                $existingIncomplete = ShopOrder::where('id', $existingIncId)->where('order_status', 'incomplete')->first();
            }

            if ($existingIncomplete) {
                $order = $existingIncomplete;
                $order->update([
                    'order_number' => $orderNumber,
                    'user_id' => Auth::id() ?? $order->user_id,
                    'shipping_zone_id' => $shippingZoneId,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'ip_address' => $request->ip(),
                    'platform' => $request->filled('platform') ? $request->platform : ($request->session()->get('ecommerce_platform', 'Website')),
                    'address' => $request->address,
                    'city' => $request->district ?: ($request->city ?? 'Dhaka'),
                    'district' => $request->district ?: ($request->city ?? 'Dhaka'),
                    'thana' => $request->thana,
                    'shipping_method' => $shippingMethod,
                    'shipping_charge' => $shippingCharge,
                    'discount_amount' => $discountAmount,
                    'bkash_discount_amount' => $bkashDiscountAmount,
                    'coupon_code' => $couponCode,
                    'subtotal' => $subtotal,
                    'total_amount' => $totalAmount,
                    'payment_method' => $payMethod,
                    'payment_status' => ($payMethod === 'cod' || $payMethod === 'bkash_online') ? 'pending' : 'paid',
                    'payment_transaction_id' => $request->payment_transaction_id,
                    'order_status' => 'pending',
                    'status_history' => $initialHistory,
                    'notes' => $request->notes,
                ]);

                ShopOrderItem::where('order_id', $order->id)->delete();
                foreach ($orderItemsToCreate as $oi) {
                    $oi['order_id'] = $order->id;
                    ShopOrderItem::create($oi);
                }
            } else {
                $order = ShopOrder::create([
                    'order_number' => $orderNumber,
                    'user_id' => Auth::id() ?? null,
                    'shipping_zone_id' => $shippingZoneId,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'ip_address' => $request->ip(),
                    'platform' => $request->filled('platform') ? $request->platform : ($request->session()->get('ecommerce_platform', 'Website')),
                    'address' => $request->address,
                    'city' => $request->district ?: ($request->city ?? 'Dhaka'),
                    'district' => $request->district ?: ($request->city ?? 'Dhaka'),
                    'thana' => $request->thana,
                    'shipping_method' => $shippingMethod,
                    'shipping_charge' => $shippingCharge,
                    'discount_amount' => $discountAmount,
                    'bkash_discount_amount' => $bkashDiscountAmount,
                    'coupon_code' => $couponCode,
                    'subtotal' => $subtotal,
                    'total_amount' => $totalAmount,
                    'payment_method' => $payMethod,
                    'payment_status' => ($payMethod === 'cod' || $payMethod === 'bkash_online') ? 'pending' : 'paid',
                    'payment_transaction_id' => $request->payment_transaction_id,
                    'order_status' => 'pending',
                    'status_history' => $initialHistory,
                    'notes' => $request->notes,
                ]);

                foreach ($orderItemsToCreate as $oi) {
                    $oi['order_id'] = $order->id;
                    ShopOrderItem::create($oi);
                }
            }

            $request->session()->forget('shop_incomplete_order_id');
            DB::commit();

            \App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::markConvertedByPhone($order->phone, $order->id);

            // Redirect straight to bKash Tokenized Checkout Gateway if bKash Online selected
            if ($payMethod === 'bkash_online') {
                $bkashSvc = app(\App\Services\BkashPaymentService::class);
                $bkashRes = $bkashSvc->createPayment($order, route('shop.bkash.callback'));
                if ($bkashRes['success'] && !empty($bkashRes['bkash_url'])) {
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success'      => true,
                            'order_number' => $order->order_number,
                            'redirect_url' => $bkashRes['bkash_url'],
                        ]);
                    }
                    return redirect()->away($bkashRes['bkash_url']);
                }

                return redirect()->route('shop.checkout')
                    ->with('error', $bkashRes['message'] ?? 'bKash পেমেন্ট গেটওয়ে চালু করা যায়নি।');
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'অর্ডার সফলভাবে সম্পন্ন হয়েছে!',
                    'order_number' => $order->order_number,
                    'redirect_url' => route('shop.order_success', $order->order_number)
                ]);
            }

            return redirect()->route('shop.order_success', $order->order_number)->with('success', 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে!');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'অর্ডার সম্পন্ন করতে সমস্যা হয়েছে: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'অর্ডার সম্পন্ন করতে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
        }
    }

    /**
     * Order success page.
     */
    public function orderSuccess($orderNumber)
    {
        $categories = ShopCategory::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->orderBy('order_num', 'asc');
        }])->where('is_active', true)->orderBy('order_num', 'asc')->get();

        $settings = ShopSetting::all()->pluck('value', 'key');
        $order = ShopOrder::with('items.product')->where('order_number', $orderNumber)->firstOrFail();

        return view('frontend.shop.order_success', compact('categories', 'order', 'settings'));
    }

    /**
     * API search autocomplete for quick search bar.
     */
    public function apiSearch(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $products = ShopProduct::where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('name_bn', 'like', "%{$q}%")
                      ->orWhere('brand', 'like', "%{$q}%");
            })
            ->select('id', 'name', 'name_bn', 'slug', 'price', 'image', 'delivery_time')
            ->take(8)
            ->get();

        return response()->json([
            'results' => $products->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'name_bn' => $item->name_bn,
                    'slug' => $item->slug,
                    'price' => number_format($item->price, 0) . '৳',
                    'raw_price' => $item->price,
                    'image' => $item->image,
                    'url' => route('products.show', $item->slug),
                    'delivery_time' => $item->delivery_time,
                ];
            })
        ]);
    }

    /**
     * Customer order tracking page
     */
    public function trackOrder(Request $request)
    {
        $categories = ShopCategory::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->orderBy('order_num', 'asc');
        }])->where('is_active', true)->orderBy('order_num', 'asc')->get();

        $settings = ShopSetting::all()->pluck('value', 'key');
        $order = null;
        $orderList = collect();
        $orderId = trim($request->get('order_id', ''));
        $phone = trim($request->get('phone', ''));
        $searched = ($orderId !== '' || $phone !== '');

        if ($searched) {
            $query = ShopOrder::with('items.product')->where('order_status', '!=', 'incomplete');

            $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
            $last10 = (strlen($cleanPhone) >= 10) ? substr($cleanPhone, -10) : $cleanPhone;
            $cleanId = ltrim(trim($orderId), '#');

            if ($orderId && $phone) {
                $query->where(function($q) use ($cleanId) {
                    $q->where('order_number', $cleanId)
                      ->orWhere('order_number', 'like', "%{$cleanId}%")
                      ->orWhere('id', $cleanId);
                });

                if (!empty($last10)) {
                    $query->where(function($q) use ($phone, $cleanPhone, $last10) {
                        $q->where('phone', 'like', "%{$phone}%");
                        if ($cleanPhone) $q->orWhere('phone', 'like', "%{$cleanPhone}%");
                        if ($last10) $q->orWhere('phone', 'like', "%{$last10}%");
                    });
                }
            } elseif ($orderId) {
                $query->where(function($q) use ($cleanId) {
                    $q->where('order_number', $cleanId)
                      ->orWhere('order_number', 'like', "%{$cleanId}%")
                      ->orWhere('id', $cleanId);
                });
            } elseif ($phone) {
                $query->where(function($q) use ($phone, $cleanPhone, $last10) {
                    $q->where('phone', 'like', "%{$phone}%");
                    if ($cleanPhone) $q->orWhere('phone', 'like', "%{$cleanPhone}%");
                    if ($last10) $q->orWhere('phone', 'like', "%{$last10}%");
                });
            }

            $orderList = $query->latest()->get();

            // Fallback: If searched both but no match, try finding by order_id or phone separately
            if ($orderList->isEmpty() && $orderId && $phone) {
                $fallbackQuery = ShopOrder::with('items.product')->where('order_status', '!=', 'incomplete');
                $fallbackQuery->where(function($q) use ($cleanId, $last10) {
                    $q->where('order_number', $cleanId)
                      ->orWhere('order_number', 'like', "%{$cleanId}%")
                      ->orWhere('id', $cleanId);
                    if (!empty($last10)) {
                        $q->orWhere('phone', 'like', "%{$last10}%");
                    }
                });
                $orderList = $fallbackQuery->latest()->get();
            }

            $order = $orderList->first();
        }

        return view('frontend.shop.track_order', compact('categories', 'settings', 'order', 'orderList', 'orderId', 'phone', 'searched'));
    }

    /**
     * Customer order tracking form POST
     */
    public function trackOrderPost(Request $request)
    {
        $orderId = trim($request->input('order_id', ''));
        $phone = trim($request->input('phone', ''));

        if (!$orderId && !$phone) {
            return redirect()->back()->with('error', 'অনুগ্রহ করে আপনার অর্ডার আইডি অথবা ফোন নম্বর দিন।');
        }

        return redirect()->route('shop.track_order', array_filter([
            'order_id' => $orderId,
            'phone' => $phone,
        ]));
    }
}
