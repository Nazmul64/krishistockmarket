<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\MonthlyBazaarOrder;
use App\Models\Shop\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserOrderHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Strictly private SuperShop (E-Commerce) Order History for the logged-in user ONLY.
     */
    public function shopOrders(Request $request)
    {
        $user = Auth::user();
        $status = $request->get('status');

        $query = ShopOrder::with('items')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (!empty($user->phone)) {
                    $q->orWhere(function ($sub) use ($user) {
                        $sub->whereNull('user_id')
                            ->where('phone', $user->phone);
                    });
                }
            })
            ->latest();

        if ($status) {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(15)->withQueryString();

        $summaryBase = ShopOrder::where(function ($q) use ($user) {
            $q->where('user_id', $user->id);
            if (!empty($user->phone)) {
                $q->orWhere(function ($sub) use ($user) {
                    $sub->whereNull('user_id')
                        ->where('customer_phone', $user->phone);
                });
            }
        });

        $summary = [
            'total_orders' => (clone $summaryBase)->count(),
            'total_spent' => (float) (clone $summaryBase)->sum('total_amount'),
            'delivered' => (clone $summaryBase)->where('order_status', 'delivered')->count(),
            'pending' => (clone $summaryBase)->whereIn('order_status', ['pending', 'processing', 'confirmed'])->count(),
        ];

        return view('users.shop_orders.index', compact('orders', 'summary', 'status'));
    }

    /**
     * Strictly private Month-by-Month Monthly Bazaar History for the logged-in user ONLY.
     */
    public function monthlyBazaarHistory(Request $request)
    {
        $user = Auth::user();
        $selectedMonth = $request->get('month'); // format: YYYY-MM

        $allOrders = MonthlyBazaarOrder::where('user_id', $user->id)
            ->with('item')
            ->latest()
            ->get();

        $groupedByMonth = $allOrders->groupBy(function ($order) {
            return $order->created_at ? $order->created_at->format('Y-m') : 'unknown';
        })->map(function ($group, $monthKey) {
            $first = $group->first();
            return [
                'month_key'    => $monthKey,
                'month_label'  => ($first && $first->created_at) ? $first->created_at->format('F Y') : 'অন্যান্য',
                'order_count'  => $group->count(),
                'total_amount' => (float) $group->sum('total_price'),
                'advance_paid' => (float) $group->sum('advance_amount'),
                'cash_paid'    => (float) $group->sum('collected_cash_by_agent'),
                'due_amount'   => (float) $group->sum('due_amount'),
                'orders'       => $group,
            ];
        });

        if ($selectedMonth && $groupedByMonth->has($selectedMonth)) {
            $displayMonths = collect([$selectedMonth => $groupedByMonth->get($selectedMonth)]);
        } else {
            $displayMonths = $groupedByMonth;
        }

        $summary = [
            'total_orders'  => $allOrders->count(),
            'total_months'  => $groupedByMonth->count(),
            'total_spent'   => (float) $allOrders->sum('total_price'),
            'total_advance' => (float) $allOrders->sum('advance_amount'),
            'total_cash'    => (float) $allOrders->sum('collected_cash_by_agent'),
        ];

        return view('users.monthly_bazaar.history', compact(
            'groupedByMonth',
            'displayMonths',
            'selectedMonth',
            'summary'
        ));
    }
}
