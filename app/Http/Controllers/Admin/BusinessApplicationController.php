<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\InvestmentShowcaseController;
use App\Models\BusinessApplication;
use Illuminate\Http\Request;

class BusinessApplicationController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $sector = $request->get('sector');
        $sourcePlatform = $request->get('source_platform');
        $status = $request->get('status');
        $search = $request->get('search');

        $sectors = InvestmentShowcaseController::getNineSectors();

        $query = BusinessApplication::latest();

        if ($sector) {
            $query->where('sector_slug', $sector);
            if ($type === 'all') {
                $type = 'investor';
            }
        } elseif ($type && $type !== 'all') {
            $query->where('type', $type);
        }

        if ($sourcePlatform) {
            $query->where('source_platform', $sourcePlatform);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('sector_name', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => BusinessApplication::count(),
            'investor' => BusinessApplication::where('type', 'investor')->count(),
            'nine_sectors' => BusinessApplication::whereNotNull('sector_slug')->count(),
            'wholesale' => BusinessApplication::where('type', 'wholesale')->count(),
            'franchise' => BusinessApplication::where('type', 'franchise')->count(),
            'umrah_haj' => BusinessApplication::where('type', 'umrah_haj')->count(),
            'pending' => BusinessApplication::where('status', 'pending')->count(),
        ];

        $rawSectorCounts = BusinessApplication::whereNotNull('sector_slug')
            ->selectRaw('sector_slug, COUNT(*) as total')
            ->groupBy('sector_slug')
            ->pluck('total', 'sector_slug')
            ->toArray();

        $sectorCounts = [];
        foreach ($sectors as $s) {
            $sectorCounts[$s['slug']] = (int) ($rawSectorCounts[$s['slug']] ?? 0);
        }

        return view('admin.business_applications.index', compact(
            'applications',
            'type',
            'sector',
            'sourcePlatform',
            'status',
            'search',
            'counts',
            'sectors',
            'sectorCounts'
        ));
    }

    public function show($id)
    {
        $application = BusinessApplication::findOrFail($id);
        return response()->json($application);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,contacted,approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $application = BusinessApplication::findOrFail($id);
        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'আবেদনের স্ট্যাটাস সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        $application = BusinessApplication::findOrFail($id);
        $application->delete();

        return back()->with('success', 'আবেদনটি সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
