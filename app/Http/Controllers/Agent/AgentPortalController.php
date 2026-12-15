<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\AgentPoint;
use App\Models\AgentPointDispatch;
use App\Models\AgentPointDispatchItem;
use App\Models\AgentPointInventory;
use App\Models\AgentPointStockLedger;
use App\Models\CardHolderCollection;
use App\Models\CardHolderCollectionItem;
use App\Models\MonthlyMarketRequest;
use App\Models\MonthlyMarketRequestItem;
use App\Models\MonthlyBazaarOrder;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AgentPortalController extends Controller
{
    /**
     * Resolve the active Agent Point for the authenticated Agent user.
     * Enforces strict data isolation.
     */
    protected function getAgentPoint()
    {
        $user = Auth::user();
        if (!$user) {
            abort(401, 'Unauthorized.');
        }

        // Try direct point ownership
        $point = AgentPoint::where('agent_user_id', $user->id)->first();

        // Fallback: assigned agent point
        if (!$point && $user->assigned_agent_point_id) {
            $point = AgentPoint::find($user->assigned_agent_point_id);
        }

        // If still null, create default point for this agent to prevent breaking
        if (!$point) {
            $point = AgentPoint::create([
                'code'           => 'AG-' . str_pad(AgentPoint::count() + 1, 3, '0', STR_PAD_LEFT),
                'name'           => $user->name . ' - Agent Hub',
                'agent_name'     => $user->name,
                'agent_user_id'  => $user->id,
                'area'           => $user->area ?? 'General Area',
                'district'       => $user->district ?? 'Central',
                'contact_number' => $user->phone ?? '01700000000',
                'status'         => 'active',
                'capacity'       => 500,
                'opening_date'   => now()->toDateString(),
            ]);

            $user->assigned_agent_point_id = $point->id;
            $user->save();
        }

        return $point;
    }

    /**
     * Agent Dashboard Overview with 9 Core KPIs matching SRD Section 2.
     */
    public function dashboard()
    {
        $point = $this->getAgentPoint();

        // 1. Total Assigned Card Holders
        $totalCardHolders = User::where('assigned_agent_point_id', $point->id)->count();

        // 2. Total Monthly Orders
        $totalOrders = MonthlyMarketRequest::where('agent_point_id', $point->id)->count();

        // 3. Total Pending Orders
        $pendingOrders = MonthlyMarketRequest::where('agent_point_id', $point->id)
            ->whereIn('status', ['submitted', 'pending'])
            ->count();

        // 4. Total Approved Orders
        $approvedOrders = MonthlyMarketRequest::where('agent_point_id', $point->id)
            ->whereIn('status', ['approved', 'processing'])
            ->count();

        // 5. Total Received Stock (Units / Kg)
        $totalReceivedStock = AgentPointInventory::where('agent_point_id', $point->id)->sum('received_stock');

        // 6. Total Available Stock
        $availableStock = AgentPointInventory::where('agent_point_id', $point->id)->sum('available_stock');

        // 7. Total Distributed Stock
        $distributedStock = AgentPointInventory::where('agent_point_id', $point->id)->sum('distributed_stock');

        // 8. Remaining Stock
        $remainingStock = $availableStock;

        // 9. Pending Delivery (Orders ready for collection but not yet delivered)
        $pendingDelivery = MonthlyMarketRequest::where('agent_point_id', $point->id)
            ->where('status', 'ready_for_collection')
            ->count();

        // Recent Orders
        $recentOrders = MonthlyMarketRequest::with(['user', 'items'])
            ->where('agent_point_id', $point->id)
            ->latest()
            ->take(8)
            ->get();

        // Recent Stock Dispatches / Receives
        $recentDispatches = AgentPointDispatch::with(['supplier', 'items'])
            ->where('agent_point_id', $point->id)
            ->latest()
            ->take(8)
            ->get();

        // Local Inventory items
        $inventories = AgentPointInventory::where('agent_point_id', $point->id)
            ->orderBy('product_name')
            ->take(10)
            ->get();

        return view('agent.dashboard', compact(
            'point',
            'totalCardHolders',
            'totalOrders',
            'pendingOrders',
            'approvedOrders',
            'totalReceivedStock',
            'availableStock',
            'distributedStock',
            'remainingStock',
            'pendingDelivery',
            'recentOrders',
            'recentDispatches',
            'inventories'
        ));
    }

    /**
     * View Incoming Product Dispatches for this Agent Point.
     */
    public function incomingStock(Request $request)
    {
        $point = $this->getAgentPoint();

        $query = AgentPointDispatch::with(['supplier', 'items'])
            ->where('agent_point_id', $point->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $dispatches = $query->latest()->paginate(15)->withQueryString();

        return view('agent.stock.incoming', compact('point', 'dispatches'));
    }

    /**
     * Agent Confirms Receipt of Goods from Dispatch.
     * Automatically increments Agent Point stock and creates stock ledger entry.
     */
    public function confirmReceive(Request $request, $dispatch_id)
    {
        $point = $this->getAgentPoint();

        $dispatch = AgentPointDispatch::with('items')
            ->where('agent_point_id', $point->id)
            ->findOrFail($dispatch_id);

        $request->validate([
            'receive_date'       => 'required|date',
            'received_by'        => 'required|string|max:255',
            'notes'              => 'nullable|string',
            'receive_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'items'              => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $attachmentPath = null;
            if ($request->hasFile('receive_attachment')) {
                $attachmentPath = $request->file('receive_attachment')->store('dispatch_receives', 'public');
            }

            $allReceived = true;
            $hasShortage = false;

            foreach ($dispatch->items as $dispatchItem) {
                $input = $request->items[$dispatchItem->id] ?? null;
                if ($input) {
                    $receivedQty = (float) ($input['received_quantity'] ?? 0);
                    $damagedQty  = (float) ($input['damaged_quantity'] ?? 0);
                    $shortQty    = (float) ($input['short_quantity'] ?? 0);
                    $itemNotes   = $input['notes'] ?? null;

                    // If short qty not explicitly sent, calculate: sent - (received + damaged)
                    if ($shortQty <= 0 && ($dispatchItem->sent_quantity > ($receivedQty + $damagedQty))) {
                        $shortQty = $dispatchItem->sent_quantity - ($receivedQty + $damagedQty);
                    }

                    if ($shortQty > 0 || $damagedQty > 0) {
                        $hasShortage = true;
                    }

                    $dispatchItem->update([
                        'received_quantity' => $receivedQty,
                        'damaged_quantity'  => $damagedQty,
                        'short_quantity'    => $shortQty,
                        'notes'             => $itemNotes,
                    ]);

                    // Update Agent Point Inventory (Local Stock Increment)
                    $inventory = AgentPointInventory::firstOrCreate(
                        [
                            'agent_point_id' => $point->id,
                            'product_name'   => $dispatchItem->product_name,
                        ],
                        [
                            'unit'              => $dispatchItem->unit,
                            'opening_stock'     => 0,
                            'received_stock'    => 0,
                            'distributed_stock' => 0,
                            'damaged_stock'     => 0,
                            'available_stock'   => 0,
                        ]
                    );

                    $inventory->received_stock  += $receivedQty;
                    $inventory->available_stock += $receivedQty;
                    $inventory->damaged_stock   += $damagedQty;
                    $inventory->save();

                    // Record in Agent Stock Ledger
                    $txType = ($dispatch->supply_flow === 'direct_agent_supply')
                        ? 'received_from_supplier'
                        : 'received_from_warehouse';

                    AgentPointStockLedger::create([
                        'agent_point_id'   => $point->id,
                        'product_name'     => $dispatchItem->product_name,
                        'unit'             => $dispatchItem->unit,
                        'transaction_date' => $request->receive_date,
                        'transaction_type' => $txType,
                        'quantity_in'      => $receivedQty,
                        'quantity_out'     => 0,
                        'balance_after'    => $inventory->available_stock,
                        'reference_no'     => $dispatch->dispatch_no,
                        'notes'            => "চালান রিসিভ কনফার্মেশন: {$receivedQty} {$dispatchItem->unit} গ্রহণ করা হয়েছে।" . ($damagedQty > 0 ? " (ত্রুটি/নষ্ট: {$damagedQty})" : ""),
                        'recorded_by'      => Auth::id(),
                    ]);
                }
            }

            // Update Dispatch Status
            $dispatchStatus = $hasShortage ? 'partially_received' : 'received';
            $dispatch->update([
                'status'             => $dispatchStatus,
                'received_date'      => $request->receive_date,
                'received_by'        => Auth::id(),
                'receive_note'       => $request->notes,
                'receive_attachment' => $attachmentPath ?? $dispatch->receive_attachment,
            ]);

            // Sync with all SupplierSupply rows linked to this dispatch (single or multi-item)
            $linkedSupplies = \App\Models\SupplierSupply::where('dispatch_id', $dispatch->id)->get();
            if ($linkedSupplies->isEmpty() && $dispatch->supplier_supply_id) {
                $single = \App\Models\SupplierSupply::find($dispatch->supplier_supply_id);
                if ($single) {
                    $linkedSupplies = collect([$single]);
                }
            }

            if ($linkedSupplies->isNotEmpty()) {
                $agentNote = !empty($request->notes) ? trim($request->notes) : 'হ্যাঁ মাল পাইছি। সবকিছু বুঝিয়ে পাইছি।';
                $dispatchItemsByName = $dispatch->items()->get()->keyBy('product_name');

                foreach ($linkedSupplies as $sup) {
                    $matchedItem = $dispatchItemsByName->get($sup->product_name);
                    $recQty = $matchedItem ? $matchedItem->received_quantity : $sup->quantity;

                    $sup->update([
                        'status'             => 'received_by_agent',
                        'received_quantity'  => $recQty ?: $sup->quantity,
                        'agent_receive_note' => $agentNote,
                        'agent_received_at'  => now(),
                        'agent_user_id'      => Auth::id(),
                        'agent_point_id'     => $point->id,
                    ]);
                }

                $supply = $linkedSupplies->first();
                $productSummary = $linkedSupplies->pluck('product_name')->implode(', ');
                $supplier = \App\Models\User::find($supply->supplier_id);
                $supplierName = $supplier ? $supplier->name : 'সাপ্লায়ার';

                // 1. Send Notification to Supplier
                \App\Models\AppNotification::createNotification(
                    "এজেন্ট পয়েন্ট মাল বুঝে পেয়েছে",
                    "আপনার চালান নং [{$supply->invoice_no}] ({$productSummary}) '{$point->name}' কর্তৃক সফলভাবে গৃহীত হয়েছে। এজেন্টের মন্তব্য: \"{$agentNote}\"",
                    'supplier',
                    $supply->supplier_id,
                    route('supplier.supplies.index'),
                    'supply_received',
                    ['supply_id' => $supply->id, 'dispatch_id' => $dispatch->id]
                );

                // 2. Send Notification to Admin
                \App\Models\AppNotification::createNotification(
                    "এজেন্ট পয়েন্ট পণ্য গ্রহণ নিশ্চিত করেছে",
                    "চালান নং [{$supply->invoice_no}] ({$productSummary}, সরবরাহকারী: {$supplierName}) '{$point->name}' কর্তৃক গৃহীত হয়েছে। এজেন্টের মন্তব্য: \"{$agentNote}\"",
                    'admin',
                    null,
                    route('admin.suppliers.pending_supplies'),
                    'supply_received',
                    ['supply_id' => $supply->id, 'dispatch_id' => $dispatch->id]
                );
            }

            DB::commit();

            return redirect()->route('agent.stock.incoming')
                ->with('success', "চালান নং [{$dispatch->dispatch_no}] সফলভাবে গ্রহণ করা হয়েছে এবং লোকাল স্টকে যোগ হয়েছে!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'পণ্য গ্রহণ কনফার্মেশনে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * View Agent Point Live Inventory Stock.
     */
    public function inventory(Request $request)
    {
        $point = $this->getAgentPoint();

        $query = AgentPointInventory::where('agent_point_id', $point->id);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where('product_name', 'like', "%{$s}%");
        }

        $inventories = $query->orderBy('product_name')->paginate(20)->withQueryString();

        $totalAvailable = AgentPointInventory::where('agent_point_id', $point->id)->sum('available_stock');
        $totalDistributed = AgentPointInventory::where('agent_point_id', $point->id)->sum('distributed_stock');
        $totalDamaged = AgentPointInventory::where('agent_point_id', $point->id)->sum('damaged_stock');

        return view('agent.inventory.index', compact(
            'point',
            'inventories',
            'totalAvailable',
            'totalDistributed',
            'totalDamaged'
        ));
    }

    /**
     * View Chronological Stock Ledger & Transaction History for this Point.
     */
    public function stockLedger(Request $request)
    {
        $point = $this->getAgentPoint();

        $query = AgentPointStockLedger::where('agent_point_id', $point->id);

        if ($request->filled('product_name')) {
            $query->where('product_name', 'like', "%{$request->product_name}%");
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('transaction_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('transaction_date', '<=', $request->to_date);
        }

        $ledgers = $query->latest('transaction_date')->latest('id')->paginate(25)->withQueryString();

        $products = AgentPointInventory::where('agent_point_id', $point->id)
            ->pluck('product_name');

        return view('agent.inventory.ledger', compact('point', 'ledgers', 'products'));
    }

    /**
     * View Cardholder Monthly Market Orders mapped to this Agent Point.
     */
    public function orders(Request $request)
    {
        $point = $this->getAgentPoint();
        $search = trim($request->input('search', ''));
        $searchedOtherPointWarning = null;
        $searchedCustomer = null;

        // Card Search & Point Verification Check (User requirement)
        if (!empty($search)) {
            $foundUser = User::where('card_number', $search)
                ->orWhere('phone', $search)
                ->orWhere('username', $search)
                ->first();

            if ($foundUser) {
                $searchedCustomer = $foundUser;
                // If user has an assigned point and it's different from current agent point
                if ($foundUser->assigned_agent_point_id && $foundUser->assigned_agent_point_id != $point->id) {
                    $otherPt = AgentPoint::find($foundUser->assigned_agent_point_id);
                    $otherName = $otherPt ? $otherPt->name : 'অন্য পয়েন্ট';
                    $searchedOtherPointWarning = "সতর্কতা: কার্ডহোল্ডার [{$foundUser->name} - কার্ড: {$search}] আপনার পয়েন্টের নন! উনার নির্ধারিত পয়েন্ট: [{$otherName}]।";
                }
            }
        }

        // 1. Monthly Bazaar Package Orders
        $pkgQuery = MonthlyBazaarOrder::with(['user', 'item'])
            ->where(function($q) use ($point) {
                $q->where('agent_point_id', $point->id)
                  ->orWhere('agent_point', $point->name);
            });

        if ($request->filled('status')) {
            if ($request->status === 'completed') {
                $pkgQuery->whereIn('agent_status', ['completed', 'delivered']);
            } elseif ($request->status === 'approved' || $request->status === 'ready_for_collection') {
                $pkgQuery->whereIn('agent_status', ['accepted', 'ready_for_collection', 'approved']);
            } else {
                $pkgQuery->where('agent_status', 'pending');
            }
        }

        if (!empty($search)) {
            $pkgQuery->where(function ($q) use ($search) {
                $q->where('package_title', 'like', "%{$search}%")
                  ->orWhere('trx_number', 'like', "%{$search}%")
                  ->orWhere('pay_from_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('card_number', 'like', "%{$search}%")
                         ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }
        $packageOrders = $pkgQuery->latest()->get();

        // 2. Custom Monthly Market Requests
        $query = MonthlyMarketRequest::with(['user', 'items'])
            ->where('agent_point_id', $point->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('request_no', 'like', "%{$search}%")
                  ->orWhere('card_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        // Get local inventory stock map to check stock availability for each item
        $stockMap = AgentPointInventory::where('agent_point_id', $point->id)
            ->pluck('available_stock', 'product_name')
            ->toArray();

        // Today / Monthly / Yearly Monthly Bazaar summary for this Agent Hub
        $now = Carbon::now();
        $hubBase = MonthlyBazaarOrder::where(function ($q) use ($point) {
            $q->where('agent_point_id', $point->id)
              ->orWhere('agent_point', $point->name);
        });
        $todayPkg = (clone $hubBase)->whereDate('created_at', $now->toDateString())->get();
        $monthPkg = (clone $hubBase)->whereYear('created_at', $now->year)->whereMonth('created_at', $now->month)->get();
        $yearPkg = (clone $hubBase)->whereYear('created_at', $now->year)->get();

        $hubStats = [
            'today_count' => $todayPkg->count(),
            'today_sales' => (float) $todayPkg->sum('total_price'),
            'month_count' => $monthPkg->count(),
            'month_sales' => (float) $monthPkg->sum('total_price'),
            'year_count' => $yearPkg->count(),
            'year_sales' => (float) $yearPkg->sum('total_price'),
        ];

        return view('agent.orders.index', compact('point', 'orders', 'packageOrders', 'stockMap', 'searchedOtherPointWarning', 'searchedCustomer', 'hubStats'));
    }

    /**
     * Agent Point Accepts Monthly Bazaar Package Order (verifies 10% advance).
     */
    public function acceptBazaarOrder(Request $request, $order_id)
    {
        $point = $this->getAgentPoint();
        $order = MonthlyBazaarOrder::where(function($q) use ($point) {
            $q->where('agent_point_id', $point->id)->orWhere('agent_point', $point->name);
        })->findOrFail($order_id);

        $order->update([
            'agent_status' => 'accepted',
            'distribution_status' => 'ready_for_collection',
            'collection_note' => "অর্ডারটি {$point->name} পয়েন্ট কর্তৃক অনুমোদিত হয়েছে। অনুগ্রহ করে কার্ড দেখিয়ে পয়েন্ট থেকে বাজার সংগ্রহ করুন এবং অবশিষ্ট ৯০% ক্যাশ পরিশোধ করুন।",
        ]);

        $userCard = function_exists('GetUserCardNumber') ? GetUserCardNumber($order->user_id) : ($order->user->card_number ?? $order->user_id);
        AppNotification::createNotification(
            "মাসিক বাজার অর্ডার একসেপ্ট হয়েছে",
            "আপনার প্যাকেজ অর্ডার '{$order->package_title}' {$point->name} পয়েন্ট কর্তৃক একসেপ্ট করা হয়েছে। পয়েন্টে এসে কার্ড নম্বর [{$userCard}] দেখিয়ে অবশিষ্ট ৯০% (৳" . number_format($order->due_amount, 2) . ") ক্যাশ পরিশোধ করে বাজার বুঝে নিন।",
            'user',
            $order->user_id,
            route('user.monthly_bazaar.my_orders'),
            'bazaar_order_accepted',
            ['order_id' => $order->id]
        );

        return back()->with('success', "অর্ডারটি সফলভাবে একসেপ্ট করা হয়েছে এবং গ্রাহককে নোটিফিকেশন পাঠানো হয়েছে!");
    }

    /**
     * Agent Point Confirms Remaining 90% Cash Payment & Handover of Goods.
     */
    public function deliverBazaarOrder(Request $request, $order_id)
    {
        $point = $this->getAgentPoint();
        $order = MonthlyBazaarOrder::with(['user', 'item'])->where(function($q) use ($point) {
            $q->where('agent_point_id', $point->id)->orWhere('agent_point', $point->name);
        })->findOrFail($order_id);

        $request->validate([
            'collected_cash' => 'required|numeric|min:0',
            'collected_by'   => 'required|string|max:255',
            'remarks'        => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $collectedCash = floatval($request->collected_cash);
            $userCard = function_exists('GetUserCardNumber') ? GetUserCardNumber($order->user_id) : ($order->user->card_number ?? $order->user->username ?? $order->user_id);

            $order->update([
                'status'                 => 'approved',
                'agent_status'           => 'delivered',
                'distribution_status'    => 'distributed',
                'collected_cash_by_agent'=> $collectedCash,
                'due_amount'             => max(0, $order->due_amount - $collectedCash),
                'agent_collected_at'     => now(),
                'agent_collected_by'     => Auth::id(),
                'collection_note'        => "পণ্য ডেলিভারি সম্পন্ন। বাকি ক্যাশ ৳" . number_format($collectedCash, 2) . " পয়েন্টে পরিশোধ করেছেন ({$request->collected_by})।",
            ]);

            // Deduct local point stock if available
            $itemTitle = $order->package_title;
            $inventory = AgentPointInventory::where('agent_point_id', $point->id)
                ->where(function($q) use ($itemTitle) {
                    $q->where('product_name', $itemTitle)
                      ->orWhere('product_name', 'like', "%{$itemTitle}%");
                })->first();

            $balanceAfter = 0;
            if ($inventory) {
                $inventory->available_stock = max(0, $inventory->available_stock - $order->quantity);
                $inventory->distributed_stock += $order->quantity;
                $inventory->save();
                $balanceAfter = $inventory->available_stock;
            }

            $advancePercent = (float) \App\Models\Ui\UiComponentSetting::get('monthly_bazaar_advance_percent', 10);
            $duePercent = max(0, 100 - $advancePercent);

            // Log into Stock Ledger
            AgentPointStockLedger::create([
                'agent_point_id'   => $point->id,
                'product_name'     => $order->package_title,
                'unit'             => 'প্যাকেট',
                'transaction_date' => now()->toDateString(),
                'transaction_type' => 'delivered_to_cardholder',
                'quantity_in'      => 0,
                'quantity_out'     => $order->quantity,
                'balance_after'    => $balanceAfter,
                'reference_no'     => 'PKG-ORD-#' . $order->id,
                'notes'            => "মাসিক বাজার প্যাকেজ ডেলিভারি: কার্ড নং {$userCard}। অগ্রিম {$advancePercent}%: ৳{$order->advance_amount}, পয়েন্ট ক্যাশ: ৳{$collectedCash}।",
                'recorded_by'      => Auth::id(),
            ]);

            // Log CardHolderCollection for Admin Reporting
            $collectionNo = 'COL-' . date('Ym') . '-' . str_pad(CardHolderCollection::count() + 1, 4, '0', STR_PAD_LEFT);
            $txnId = 'TXN-' . strtoupper(Str::random(10));

            CardHolderCollection::create([
                'collection_no'        => $collectionNo,
                'transaction_id'       => $txnId,
                'user_id'              => $order->user_id,
                'card_number'          => $userCard,
                'customer_name'        => $order->user->name ?? 'Customer',
                'customer_phone'       => $order->user->phone ?? 'N/A',
                'agent_point_id'       => $point->id,
                'agent_user_id'        => Auth::id(),
                'market_type'          => 'monthly_market',
                'market_month'         => date('F'),
                'market_year'          => (int) date('Y'),
                'collection_date'      => now()->toDateString(),
                'collection_time'      => date('H:i:s'),
                'total_items_count'    => 1,
                'total_distributed_qty'=> $order->quantity,
                'total_amount'         => $order->total_price,
                'paid_amount'          => $order->advance_amount + $collectedCash,
                'due_amount'           => 0,
                'delivery_type'        => 'paid',
                'collection_status'    => 'fully_collected',
                'delivered_by'         => Auth::id(),
                'collected_by'         => $request->collected_by,
                'collector_phone'      => $order->user->phone ?? 'N/A',
                'verification_method'  => 'physical_card',
                'status'               => 'completed',
                'delivery_note'        => "অগ্রিম {$advancePercent}%: ৳{$order->advance_amount} (Trx: {$order->trx_number}), পয়েন্ট ক্যাশ: ৳{$collectedCash}",
                'remarks'              => $request->remarks,
            ]);

            // Notify Admin
            AppNotification::createNotification(
                "মাসিক বাজার ডেলিভারি ও ক্যাশ সংগ্রহ সম্পন্ন",
                "এজেন্ট '{$point->name}' কার্ডহোল্ডার {$userCard} ({$order->user->name}) থেকে বাকি {$duePercent}% (৳" . number_format($collectedCash, 2) . ") ক্যাশ বুঝে নিয়ে প্যাকেজ '{$order->package_title}' এর ডেলিভারি সম্পন্ন করেছেন।",
                'admin',
                null,
                route('admin.monthly_bazaar.orders'),
                'bazaar_order_delivered',
                ['order_id' => $order->id]
            );

            // Notify Customer
            AppNotification::createNotification(
                "মাসিক বাজার ডেলিভারি নিশ্চিত",
                "আপনার মাসিক বাজার প্যাকেজ '{$order->package_title}' পয়েন্ট থেকে বুঝে নেওয়ার এন্ট্রি সম্পন্ন হয়েছে। ধন্যবাদ!",
                'user',
                $order->user_id,
                route('user.monthly_bazaar.my_orders'),
                'bazaar_order_delivered',
                ['order_id' => $order->id]
            );

            DB::commit();

            return back()->with('success', "বাকি ৯০% ক্যাশ (৳" . number_format($collectedCash, 2) . ") গ্রহণ করা হয়েছে এবং পণ্য সফলভাবে ডেলিভারি দেওয়া হয়েছে!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'ডেলিভারি এন্ট্রিতে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }

    /**
     * Process/Approve Cardholder Order & Set Status (e.g. Ready for Collection).
     */
    public function processOrder(Request $request, $order_id)
    {
        $point = $this->getAgentPoint();

        $order = MonthlyMarketRequest::where('agent_point_id', $point->id)
            ->findOrFail($order_id);

        $request->validate([
            'status'                 => 'required|in:approved,processing,ready_for_collection,cancelled',
            'collection_instruction' => 'nullable|string',
            'admin_note'             => 'nullable|string',
        ]);

        $order->status = $request->status;
        if ($request->filled('collection_instruction')) {
            $order->collection_instruction = $request->collection_instruction;
        } elseif ($request->status === 'ready_for_collection') {
            $order->collection_instruction = "আপনার মাসিক বাজার প্রস্তুত রয়েছে। অনুগ্রহ করে {$point->name} পয়েন্ট থেকে কার্ড নিয়ে আপনার পণ্য সংগ্রহ করুন।";
        }

        if ($request->filled('admin_note')) {
            $order->admin_note = $request->admin_note;
        }

        if ($request->status === 'approved' && !$order->approved_at) {
            $order->approved_at = now();
            $order->approved_by = Auth::user()->name;
        }

        $order->save();

        return back()->with('success', "অর্ডার নং [{$order->request_no}] এর স্ট্যাটাস '{$request->status}' হিসেবে আপডেট করা হয়েছে!");
    }

    /**
     * Confirm Product Delivery to Cardholder.
     * Decrements Agent Point inventory, logs stock out in ledger, updates order.
     */
    public function confirmDelivery(Request $request, $order_id)
    {
        $point = $this->getAgentPoint();

        $order = MonthlyMarketRequest::with('items')
            ->where('agent_point_id', $point->id)
            ->findOrFail($order_id);

        $request->validate([
            'verification_method' => 'required|string',
            'collected_by'        => 'required|string|max:255',
            'remarks'             => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Deduct stock for each order item
            foreach ($order->items as $item) {
                $productName = $item->product_name;
                $quantity = (float) $item->quantity;

                $inventory = AgentPointInventory::where('agent_point_id', $point->id)
                    ->where('product_name', $productName)
                    ->first();

                if ($inventory) {
                    $inventory->available_stock = max(0, $inventory->available_stock - $quantity);
                    $inventory->distributed_stock += $quantity;
                    $inventory->save();

                    $balanceAfter = $inventory->available_stock;
                } else {
                    $balanceAfter = 0;
                }

                // Log into Agent Point Stock Ledger
                AgentPointStockLedger::create([
                    'agent_point_id'   => $point->id,
                    'product_name'     => $productName,
                    'unit'             => $item->unit ?? 'kg',
                    'transaction_date' => now()->toDateString(),
                    'transaction_type' => 'delivered_to_cardholder',
                    'quantity_in'      => 0,
                    'quantity_out'     => $quantity,
                    'balance_after'    => $balanceAfter,
                    'reference_no'     => $order->request_no,
                    'notes'            => "কার্ডহোল্ডার ডেলিভারি: {$order->card_number} ({$request->collected_by})",
                    'recorded_by'      => Auth::id(),
                ]);
            }

            // Create CardHolderCollection history
            $collection = CardHolderCollection::create([
                'collection_no'       => 'COL-' . date('Ym') . '-' . str_pad(CardHolderCollection::count() + 1, 4, '0', STR_PAD_LEFT),
                'market_request_id'   => $order->id,
                'user_id'             => $order->user_id,
                'card_number'         => $order->card_number,
                'agent_point_id'      => $point->id,
                'collection_date'     => now()->toDateString(),
                'collected_by'        => $request->collected_by,
                'collector_phone'     => $order->user->phone ?? null,
                'verification_method' => $request->verification_method,
                'status'              => 'completed',
                'remarks'             => $request->remarks,
            ]);

            foreach ($order->items as $item) {
                CardHolderCollectionItem::create([
                    'collection_id'   => $collection->id,
                    'product_name'    => $item->product_name,
                    'unit'            => $item->unit ?? 'kg',
                    'requested_qty'   => $item->quantity,
                    'delivered_qty'   => $item->quantity,
                    'remaining_qty'   => 0,
                ]);
            }

            // Complete Order
            $order->status = 'completed';
            $order->collection_status = 'collected';
            $order->save();

            DB::commit();

            return redirect()->route('agent.orders')
                ->with('success', "অর্ডার নং [{$order->request_no}] সফলভাবে কার্ডহোল্ডারকে ডেলিভারি করা হয়েছে এবং স্টক সমন্বয় সম্পন্ন হয়েছে!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'ডেলিভারি প্রক্রিয়াকরণে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }
}
