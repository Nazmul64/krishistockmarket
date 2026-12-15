<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\InvestmentShowcaseController;
use App\Models\BusinessApplication;
use App\Models\SectorInvestor;
use App\Models\SectorInvestorPayout;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class SectorInvestorController extends Controller
{
    public function index(Request $request, ?string $sectorSlug = null)
    {
        $sectors = InvestmentShowcaseController::getNineSectors();
        $activeSector = null;

        if ($sectorSlug) {
            $activeSector = collect($sectors)->firstWhere('slug', $sectorSlug);
            if (!$activeSector) {
                abort(404);
            }
        }

        $status = $request->get('status');
        $cycle = $request->get('payout_cycle');
        $search = $request->get('search');

        $query = SectorInvestor::withCount('payouts')->latest();

        if ($activeSector) {
            $query->where('sector_slug', $activeSector['slug']);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($cycle) {
            $query->where('payout_cycle', $cycle);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('investor_code', 'like', "%{$search}%")
                  ->orWhere('nid_number', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $investors = $query->paginate(20)->withQueryString();

        // Summary KPIs for current view (either selected sector or all 9 sectors)
        $summaryBase = SectorInvestor::query();
        if ($activeSector) {
            $summaryBase->where('sector_slug', $activeSector['slug']);
        }

        $summary = [
            'total_investors' => (clone $summaryBase)->count(),
            'active_investors' => (clone $summaryBase)->where('status', 'active')->count(),
            'total_invested' => (float) (clone $summaryBase)->sum('investment_amount'),
            'total_expected_profit' => (float) (clone $summaryBase)->sum('expected_total_profit'),
            'total_return_with_profit' => (float) (clone $summaryBase)->sum('total_return_with_profit'),
            'total_profit_paid' => (float) (clone $summaryBase)->sum('total_profit_paid'),
        ];
        $summary['remaining_profit'] = max(0, $summary['total_expected_profit'] - $summary['total_profit_paid']);

        // Per-sector investor counts & invested totals for the 9-sector cards/tabs
        $rawStats = SectorInvestor::selectRaw('sector_slug, COUNT(*) as total_count, COALESCE(SUM(investment_amount), 0) as total_amount, COALESCE(SUM(total_profit_paid), 0) as total_paid')
            ->groupBy('sector_slug')
            ->get()
            ->keyBy('sector_slug');

        $sectorStats = [];
        foreach ($sectors as $s) {
            $row = $rawStats->get($s['slug']);
            $sectorStats[$s['slug']] = [
                'count' => $row ? (int) $row->total_count : 0,
                'amount' => $row ? (float) $row->total_amount : 0.0,
                'paid' => $row ? (float) $row->total_paid : 0.0,
            ];
        }

        // Optional pre-fill if converting from a BusinessApplication
        $prefillApp = null;
        if ($request->filled('from_application')) {
            $prefillApp = BusinessApplication::find($request->get('from_application'));
        }

        return view('admin.sector_investors.index', compact(
            'sectors',
            'activeSector',
            'investors',
            'summary',
            'sectorStats',
            'status',
            'cycle',
            'search',
            'prefillApp'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sector_slug' => 'required|string|max:100',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'nid_number' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'investment_amount' => 'required|numeric|min:1',
            'profit_rate' => 'required|numeric|min:0|max:500',
            'payout_cycle' => 'required|in:monthly,quarterly,yearly,maturity',
            'duration_years' => 'required|integer|min:1|max:50',
            'expected_periodic_profit' => 'nullable|numeric|min:0',
            'expected_total_profit' => 'nullable|numeric|min:0',
            'total_return_with_profit' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'maturity_date' => 'nullable|date',
            'status' => 'nullable|in:active,completed,cancelled',
            'notes' => 'nullable|string|max:2000',
            'application_id' => 'nullable|integer|exists:business_applications,id',
        ]);

        $sectors = InvestmentShowcaseController::getNineSectors();
        $sector = collect($sectors)->firstWhere('slug', $request->sector_slug);
        if (!$sector) {
            return back()->withErrors(['sector_slug' => 'সঠিক বিনিয়োগ সেক্টর নির্বাচন করুন।'])->withInput();
        }

        $calc = $this->calculateProfitFigures(
            (float) $request->investment_amount,
            (float) $request->profit_rate,
            $request->payout_cycle,
            (int) $request->duration_years
        );

        $periodicProfit = $request->filled('expected_periodic_profit')
            ? (float) $request->expected_periodic_profit
            : $calc['periodic'];
        $totalProfit = $request->filled('expected_total_profit')
            ? (float) $request->expected_total_profit
            : $calc['total_profit'];
        $totalReturn = $request->filled('total_return_with_profit')
            ? (float) $request->total_return_with_profit
            : ((float) $request->investment_amount + $totalProfit);

        $startDate = Carbon::parse($request->start_date);
        $maturityDate = $request->filled('maturity_date')
            ? Carbon::parse($request->maturity_date)
            : $startDate->copy()->addYears((int) $request->duration_years);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $dir = public_path('upload/sector_investors');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $fileName = 'inv_' . $sector['no'] . '_' . time() . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move($dir, $fileName);
            $photoPath = 'upload/sector_investors/' . $fileName;
        }

        $nextSeq = (SectorInvestor::max('id') ?? 0) + 1;
        $investorCode = 'INV-' . $sector['no'] . '-' . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

        $investor = SectorInvestor::create([
            'sector_slug' => $sector['slug'],
            'sector_name' => $sector['name_bn'] . ' (' . $sector['name_en'] . ')',
            'application_id' => $request->application_id,
            'investor_code' => $investorCode,
            'name' => trim($request->name),
            'phone' => trim($request->phone),
            'email' => $request->email,
            'nid_number' => $request->nid_number,
            'address' => $request->address,
            'photo' => $photoPath,
            'investment_amount' => $request->investment_amount,
            'profit_rate' => $request->profit_rate,
            'payout_cycle' => $request->payout_cycle,
            'duration_years' => (int) $request->duration_years,
            'expected_periodic_profit' => $periodicProfit,
            'expected_total_profit' => $totalProfit,
            'total_return_with_profit' => $totalReturn,
            'total_profit_paid' => 0,
            'start_date' => $startDate->toDateString(),
            'maturity_date' => $maturityDate->toDateString(),
            'status' => $request->status ?: 'active',
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        // If created from an online BusinessApplication, mark that application approved
        if ($request->filled('application_id')) {
            BusinessApplication::where('id', $request->application_id)->update([
                'status' => 'approved',
                'admin_notes' => trim('Converted to Sector Investor: ' . $investor->investor_code),
            ]);
        }

        return redirect()
            ->route('admin.sector_investors.sector', $sector['slug'])
            ->with('success', "বিনিয়োগকারী \"{$investor->name}\" ({$investor->investor_code}) সফলভাবে {$sector['name_bn']} মডিউলে এন্ট্রি হয়েছে!");
    }

    public function update(Request $request, $id)
    {
        $investor = SectorInvestor::findOrFail($id);

        $request->validate([
            'sector_slug' => 'required|string|max:100',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'nid_number' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'investment_amount' => 'required|numeric|min:1',
            'profit_rate' => 'required|numeric|min:0|max:500',
            'payout_cycle' => 'required|in:monthly,quarterly,yearly,maturity',
            'duration_years' => 'required|integer|min:1|max:50',
            'expected_periodic_profit' => 'nullable|numeric|min:0',
            'expected_total_profit' => 'nullable|numeric|min:0',
            'total_return_with_profit' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'maturity_date' => 'nullable|date',
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string|max:2000',
        ]);

        $sectors = InvestmentShowcaseController::getNineSectors();
        $sector = collect($sectors)->firstWhere('slug', $request->sector_slug);
        if (!$sector) {
            return back()->withErrors(['sector_slug' => 'সঠিক বিনিয়োগ সেক্টর নির্বাচন করুন।']);
        }

        $calc = $this->calculateProfitFigures(
            (float) $request->investment_amount,
            (float) $request->profit_rate,
            $request->payout_cycle,
            (int) $request->duration_years
        );

        $periodicProfit = $request->filled('expected_periodic_profit')
            ? (float) $request->expected_periodic_profit
            : $calc['periodic'];
        $totalProfit = $request->filled('expected_total_profit')
            ? (float) $request->expected_total_profit
            : $calc['total_profit'];
        $totalReturn = $request->filled('total_return_with_profit')
            ? (float) $request->total_return_with_profit
            : ((float) $request->investment_amount + $totalProfit);

        $photoPath = $investor->photo;
        if ($request->hasFile('photo')) {
            $dir = public_path('upload/sector_investors');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $fileName = 'inv_' . $sector['no'] . '_' . time() . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move($dir, $fileName);
            $photoPath = 'upload/sector_investors/' . $fileName;
        }

        $startDate = Carbon::parse($request->start_date);
        $maturityDate = $request->filled('maturity_date')
            ? Carbon::parse($request->maturity_date)
            : $startDate->copy()->addYears((int) $request->duration_years);

        $investor->update([
            'sector_slug' => $sector['slug'],
            'sector_name' => $sector['name_bn'] . ' (' . $sector['name_en'] . ')',
            'name' => trim($request->name),
            'phone' => trim($request->phone),
            'email' => $request->email,
            'nid_number' => $request->nid_number,
            'address' => $request->address,
            'photo' => $photoPath,
            'investment_amount' => $request->investment_amount,
            'profit_rate' => $request->profit_rate,
            'payout_cycle' => $request->payout_cycle,
            'duration_years' => (int) $request->duration_years,
            'expected_periodic_profit' => $periodicProfit,
            'expected_total_profit' => $totalProfit,
            'total_return_with_profit' => $totalReturn,
            'start_date' => $startDate->toDateString(),
            'maturity_date' => $maturityDate->toDateString(),
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'বিনিয়োগকারীর তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        $investor = SectorInvestor::findOrFail($id);
        $investor->delete();

        return back()->with('success', 'বিনিয়োগকারীর এন্ট্রি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    public function payoutsJson($id)
    {
        $investor = SectorInvestor::with('payouts')->findOrFail($id);
        return response()->json([
            'investor' => $investor,
            'remaining_profit' => $investor->remaining_profit,
            'payout_cycle_label' => $investor->payout_cycle_label,
        ]);
    }

    public function storePayout(Request $request, $id)
    {
        $investor = SectorInvestor::findOrFail($id);

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payout_date' => 'required|date',
            'payout_period' => 'nullable|string|max:100',
            'payment_method' => 'required|string|max:50',
            'reference_no' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        SectorInvestorPayout::create([
            'sector_investor_id' => $investor->id,
            'amount' => $request->amount,
            'payout_date' => $request->payout_date,
            'payout_period' => $request->payout_period,
            'payment_method' => $request->payment_method,
            'reference_no' => $request->reference_no,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        $investor->recalculateTotalPaid();

        return back()->with('success', "৳" . number_format((float) $request->amount, 2) . " লভ্যাংশ প্রদান সফলভাবে সংরক্ষণ করা হয়েছে।");
    }

    public function destroyPayout($payoutId)
    {
        $payout = SectorInvestorPayout::findOrFail($payoutId);
        $investor = $payout->investor;
        $payout->delete();
        if ($investor) {
            $investor->recalculateTotalPaid();
        }

        return back()->with('success', 'লভ্যাংশ প্রদানের এন্ট্রি মুছে ফেলা হয়েছে এবং মোট হিসাব আপডেট হয়েছে।');
    }

    private function calculateProfitFigures(float $amount, float $annualRatePercent, string $cycle, int $years): array
    {
        $annualProfit = $amount * ($annualRatePercent / 100);
        $totalProfit = $annualProfit * $years;

        $periodic = match ($cycle) {
            'monthly' => $annualProfit / 12,
            'quarterly' => $annualProfit / 4,
            'yearly' => $annualProfit,
            'maturity' => $totalProfit,
            default => $annualProfit / 12,
        };

        return [
            'periodic' => round($periodic, 2),
            'total_profit' => round($totalProfit, 2),
        ];
    }
}
