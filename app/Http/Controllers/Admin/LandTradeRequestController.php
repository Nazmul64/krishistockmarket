<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandTradeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class LandTradeRequestController extends Controller
{
    /**
     * Admin Panel: List Buyer & Seller Land Trade Requests
     */
    public function index(Request $request)
    {
        $role = $request->get('role', 'all'); // all, buyer, seller
        $status = $request->get('status');
        $source = $request->get('source_platform');
        $search = $request->get('search');

        $query = LandTradeRequest::latest();

        if (in_array($role, ['buyer', 'seller'], true)) {
            $query->where('role_type', $role);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($source) {
            $query->where('source_platform', $source);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('request_code', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('land_location', 'like', "%{$search}%")
                  ->orWhere('dag_number', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => LandTradeRequest::count(),
            'buyer' => LandTradeRequest::where('role_type', 'buyer')->count(),
            'seller' => LandTradeRequest::where('role_type', 'seller')->count(),
            'pending' => LandTradeRequest::where('status', 'pending')->count(),
        ];

        return view('admin.land_trade_requests.index', compact(
            'requests',
            'role',
            'status',
            'source',
            'search',
            'counts'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,contacted,verified,completed,rejected',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $item = LandTradeRequest::findOrFail($id);
        $item->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'জমি ক্রয়-বিক্রয় আবেদনের স্ট্যাটাস সফলভাবে আপডেট হয়েছে।');
    }

    public function destroy($id)
    {
        LandTradeRequest::findOrFail($id)->delete();
        return back()->with('success', 'আবেদনটি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * Public Web POST: Submit Buyer or Seller Land Request
     */
    public function webSubmit(Request $request)
    {
        $request->validate([
            'role_type' => 'required|in:buyer,seller',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'land_type' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'upazila' => 'nullable|string|max:100',
            'mouza' => 'nullable|string|max:150',
            'land_location' => 'nullable|string|max:500',
            'land_area' => 'nullable|string|max:100',
            'dag_number' => 'nullable|string|max:100',
            'khatian_number' => 'nullable|string|max:100',
            'expected_price' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'land_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $record = $this->createRecord($request, 'website');

        $msg = $record->role_type === 'seller'
            ? "আপনার জমি বিক্রয়ের আবেদনটি সফলভাবে জমা হয়েছে! (কোড: {$record->request_code})। আমাদের টিম শীঘ্রই যোগাযোগ করবে।"
            : "আপনার জমি ক্রয়ের আবেদনটি সফলভাবে জমা হয়েছে! (কোড: {$record->request_code})। আমাদের টিম শীঘ্রই যোগাযোগ করবে।";

        return back()->with('success', $msg);
    }

    /**
     * REST API POST: /api/land-trade-requests (Mobile App & Web)
     */
    public function apiSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role_type' => 'required|in:buyer,seller',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'land_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $record = $this->createRecord($request, $request->input('source_platform', 'app'));

        $msg = $record->role_type === 'seller'
            ? "আপনার জমি বিক্রয়ের আবেদন সফলভাবে জমা হয়েছে! কোড: {$record->request_code}"
            : "আপনার জমি ক্রয়ের আবেদন সফলভাবে জমা হয়েছে! কোড: {$record->request_code}";

        return response()->json([
            'success' => true,
            'message' => $msg,
            'request_code' => $record->request_code,
            'data' => $record,
        ], 201);
    }

    private function createRecord(Request $request, string $platform): LandTradeRequest
    {
        $imagePath = null;
        if ($request->hasFile('land_image')) {
            $dir = public_path('upload/land_trade_requests');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $fileName = 'land_' . time() . '_' . uniqid() . '.' . $request->file('land_image')->getClientOriginalExtension();
            $request->file('land_image')->move($dir, $fileName);
            $imagePath = 'upload/land_trade_requests/' . $fileName;
        }

        $nextSeq = (LandTradeRequest::max('id') ?? 0) + 1;
        $prefix = $request->role_type === 'seller' ? 'LSELL-' : 'LBUY-';
        $code = $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

        return LandTradeRequest::create([
            'request_code' => $code,
            'role_type' => $request->role_type,
            'name' => trim($request->name),
            'phone' => trim($request->phone),
            'email' => $request->email,
            'address' => $request->address,
            'land_type' => $request->land_type,
            'district' => $request->district,
            'upazila' => $request->upazila,
            'mouza' => $request->mouza,
            'land_location' => $request->land_location,
            'land_area' => $request->land_area,
            'dag_number' => $request->dag_number,
            'khatian_number' => $request->khatian_number,
            'expected_price' => $request->expected_price,
            'description' => $request->description,
            'land_image' => $imagePath,
            'source_platform' => $platform,
            'status' => 'pending',
        ]);
    }
}
