<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentPoint;
use App\Models\AgentPointDispatch;
use App\Models\BusinessApplication;
use App\Models\CardHolderCollection;
use App\Models\LandTradeRequest;
use App\Models\MonthlyBazaarOrder;
use App\Models\PropertyInquiry;
use App\Models\SectorInvestor;
use App\Models\Shop\ShopOrder;
use App\Models\SupplierSupply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminAgentMasterReportController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = (int) $request->get('month', 0); // 0 = all months
        $selectedYear = (int) $request->get('year', date('Y'));
        $selectedPointId = $request->get('agent_point_id');

        $allPoints = AgentPoint::orderBy('name')->get();
        $pointsQuery = AgentPoint::query()->orderBy('name');
        if ($selectedPointId) {
            $pointsQuery->where('id', $selectedPointId);
        }
        $points = $pointsQuery->get();

        $applyDateFilter = function ($query, string $column = 'created_at') use ($selectedMonth, $selectedYear) {
            if ($selectedYear > 0) {
                $query->whereYear($column, $selectedYear);
            }
            if ($selectedMonth > 0) {
                $query->whereMonth($column, $selectedMonth);
            }
            return $query;
        };

        $pointRows = [];
        $totals = [
            'bazaar_orders' => 0,
            'bazaar_total' => 0,
            'bazaar_advance' => 0,
            'bazaar_cash' => 0,
            'supplies_count' => 0,
            'dispatches_count' => 0,
            'collections_count' => 0,
            'collections_amount' => 0,
        ];

        foreach ($points as $pt) {
            $bazaarQ = $applyDateFilter(
                MonthlyBazaarOrder::where(function ($q) use ($pt) {
                    $q->where('agent_point_id', $pt->id)->orWhere('agent_point', $pt->name);
                })
            );
            $bazaarCount = (clone $bazaarQ)->count();
            $bazaarTotal = (float) (clone $bazaarQ)->sum('total_price');
            $bazaarAdvance = Schema::hasColumn('monthly_bazaar_orders', 'advance_amount')
                ? (float) (clone $bazaarQ)->sum('advance_amount')
                : 0;
            $bazaarCash = Schema::hasColumn('monthly_bazaar_orders', 'collected_cash_by_agent')
                ? (float) (clone $bazaarQ)->sum('collected_cash_by_agent')
                : 0;

            $colQ = $applyDateFilter(CardHolderCollection::where('agent_point_id', $pt->id), 'collection_date');
            $colCount = (clone $colQ)->count();
            $colAmount = (float) (clone $colQ)->sum('paid_amount');

            $dispQ = $applyDateFilter(AgentPointDispatch::where('agent_point_id', $pt->id), 'dispatch_date');
            $dispCount = (clone $dispQ)->count();

            $supCount = Schema::hasColumn('supplier_supplies', 'agent_point_id')
                ? $applyDateFilter(SupplierSupply::where('agent_point_id', $pt->id))->count()
                : 0;

            // Area/district matched land trade requests for visibility per point region
            $areaKeyword = $pt->district ?: $pt->area;
            $landBuyers = 0;
            $landSellers = 0;
            if ($areaKeyword && Schema::hasTable('land_trade_requests')) {
                $landBase = $applyDateFilter(
                    LandTradeRequest::where(function ($q) use ($areaKeyword) {
                        $q->where('district', 'like', "%{$areaKeyword}%")
                          ->orWhere('upazila', 'like', "%{$areaKeyword}%")
                          ->orWhere('land_location', 'like', "%{$areaKeyword}%");
                    })
                );
                $landBuyers = (clone $landBase)->where('role_type', 'buyer')->count();
                $landSellers = (clone $landBase)->where('role_type', 'seller')->count();
            }

            $pointRows[] = [
                'point' => $pt,
                'bazaar_orders' => $bazaarCount,
                'bazaar_total' => $bazaarTotal,
                'bazaar_advance' => $bazaarAdvance,
                'bazaar_cash' => $bazaarCash,
                'collections_count' => $colCount,
                'collections_amount' => $colAmount,
                'dispatches_count' => $dispCount,
                'supplies_count' => $supCount,
                'land_buyers' => $landBuyers,
                'land_sellers' => $landSellers,
            ];

            $totals['bazaar_orders'] += $bazaarCount;
            $totals['bazaar_total'] += $bazaarTotal;
            $totals['bazaar_advance'] += $bazaarAdvance;
            $totals['bazaar_cash'] += $bazaarCash;
            $totals['collections_count'] += $colCount;
            $totals['collections_amount'] += $colAmount;
            $totals['dispatches_count'] += $dispCount;
            $totals['supplies_count'] += $supCount;
        }

        // Global Company Ecosystem KPIs (Investments, Land Trade, SuperShop)
        $globalStats = [
            'sector_investors_count' => Schema::hasTable('sector_investors') ? $applyDateFilter(SectorInvestor::query())->count() : 0,
            'sector_invested_amount' => Schema::hasTable('sector_investors') ? (float) $applyDateFilter(SectorInvestor::query())->sum('investment_amount') : 0,
            'sector_profit_paid' => Schema::hasTable('sector_investors') ? (float) $applyDateFilter(SectorInvestor::query())->sum('total_profit_paid') : 0,
            'investor_applications' => $applyDateFilter(BusinessApplication::where('type', 'investor'))->count(),
            'land_buyers_total' => Schema::hasTable('land_trade_requests') ? $applyDateFilter(LandTradeRequest::where('role_type', 'buyer'))->count() : 0,
            'land_sellers_total' => Schema::hasTable('land_trade_requests') ? $applyDateFilter(LandTradeRequest::where('role_type', 'seller'))->count() : 0,
            'property_inquiries_total' => Schema::hasTable('property_inquiries') ? $applyDateFilter(PropertyInquiry::query())->count() : 0,
            'shop_orders_count' => Schema::hasTable('shop_orders') ? $applyDateFilter(ShopOrder::query())->count() : 0,
            'shop_orders_total' => Schema::hasTable('shop_orders') ? (float) $applyDateFilter(ShopOrder::query())->sum('total_amount') : 0,
        ];

        return view('admin.agent_points.master_report', compact(
            'allPoints',
            'pointRows',
            'totals',
            'globalStats',
            'selectedMonth',
            'selectedYear',
            'selectedPointId'
        ));
    }
}
