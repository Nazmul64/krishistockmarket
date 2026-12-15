<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\MemberWelfareRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class MemberWelfareController extends Controller
{
    /**
     * Public Showcase + Member Support Application Page (Website)
     */
    public function publicIndex()
    {
        $user = Auth::user();
        $cardNumber = ($user && function_exists('GetUserCardNumber'))
            ? GetUserCardNumber($user->id)
            : ($user->card_number ?? null);

        $myRequests = $user
            ? MemberWelfareRequest::where('user_id', $user->id)->latest()->get()
            : collect([]);

        return view('frontend.member_welfare_support', compact('user', 'cardNumber', 'myRequests'));
    }

    /**
     * Customer Portal: Strictly Private Member Welfare Support History & New Application
     */
    public function userIndex()
    {
        $user = Auth::user();
        $cardNumber = function_exists('GetUserCardNumber')
            ? GetUserCardNumber($user->id)
            : ($user->card_number ?? 'N/A');

        $requests = MemberWelfareRequest::where('user_id', $user->id)->latest()->get();

        $summary = [
            'total' => $requests->count(),
            'requested' => (float) $requests->sum('requested_amount'),
            'approved' => (float) $requests->sum('approved_amount'),
            'disbursed' => $requests->where('status', 'disbursed')->count(),
        ];

        return view('users.welfare_support.index', compact('user', 'cardNumber', 'requests', 'summary'));
    }

    /**
     * Website POST: Submit Welfare Support Application (Authenticated Members Only)
     */
    public function webSubmit(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'সহায়তার আবেদন করতে অনুগ্রহ করে আপনার সদস্য একাউন্টে লগইন করুন।');
        }

        $request->validate([
            'category' => 'required|in:healthcare,education,social_marriage',
            'beneficiary_name' => 'required|string|max:255',
            'beneficiary_relation' => 'required|string|max:100',
            'institution_name' => 'nullable|string|max:255',
            'sub_purpose' => 'nullable|string|max:255',
            'event_or_admission_date' => 'nullable|date',
            'requested_amount' => 'required|numeric|min:500',
            'member_phone' => 'nullable|string|max:50',
            'member_address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:2000',
            'document_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $record = $this->createWelfareRecord($request, $user, 'website');

        return back()->with('success', "আপনার {$record->category_label} আবেদন সফলভাবে জমা হয়েছে! (ট্র্যাকিং কোড: {$record->request_code})। কোম্পানি যাচাই করে শীঘ্রই যোগাযোগ করবে।");
    }

    /**
     * Admin Panel: List & Manage All Member Welfare Support Applications
     */
    public function adminIndex(Request $request)
    {
        $category = $request->get('category', 'all');
        $status = $request->get('status');
        $source = $request->get('source_platform');
        $search = $request->get('search');

        $query = MemberWelfareRequest::with('user')->latest();

        if (in_array($category, ['healthcare', 'education', 'social_marriage'], true)) {
            $query->where('category', $category);
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($source) {
            $query->where('source_platform', $source);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('member_name', 'like', "%{$search}%")
                  ->orWhere('member_phone', 'like', "%{$search}%")
                  ->orWhere('card_number', 'like', "%{$search}%")
                  ->orWhere('request_code', 'like', "%{$search}%")
                  ->orWhere('beneficiary_name', 'like', "%{$search}%")
                  ->orWhere('institution_name', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => MemberWelfareRequest::count(),
            'healthcare' => MemberWelfareRequest::where('category', 'healthcare')->count(),
            'education' => MemberWelfareRequest::where('category', 'education')->count(),
            'social_marriage' => MemberWelfareRequest::where('category', 'social_marriage')->count(),
            'pending' => MemberWelfareRequest::where('status', 'pending')->count(),
            'total_requested' => (float) MemberWelfareRequest::sum('requested_amount'),
            'total_approved' => (float) MemberWelfareRequest::sum('approved_amount'),
        ];

        return view('admin.welfare_requests.index', compact(
            'requests',
            'category',
            'status',
            'source',
            'search',
            'counts'
        ));
    }

    public function adminUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,approved,disbursed,rejected',
            'approved_amount' => 'nullable|numeric|min:0',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $item = MemberWelfareRequest::findOrFail($id);
        $item->update([
            'status' => $request->status,
            'approved_amount' => $request->filled('approved_amount') ? $request->approved_amount : $item->approved_amount,
            'admin_notes' => $request->admin_notes,
        ]);

        // Notify Member
        AppNotification::createNotification(
            "সদস্য সহায়তা আবেদনের আপডেট",
            "আপনার {$item->category_label} আবেদন ({$item->request_code}) এর স্ট্যাটাস '{$item->status}' করা হয়েছে। অনুমোদিত সহায়তা: ৳" . number_format((float) $item->approved_amount, 0),
            'user',
            $item->user_id,
            route('user.welfare.index'),
            'welfare_status_updated',
            ['welfare_id' => $item->id]
        );

        return back()->with('success', 'সদস্য সহায়তা আবেদনের স্ট্যাটাস ও অনুমোদিত অর্থ আপডেট হয়েছে।');
    }

    public function adminDestroy($id)
    {
        MemberWelfareRequest::findOrFail($id)->delete();
        return back()->with('success', 'আবেদনটি মুছে ফেলা হয়েছে।');
    }

    /**
     * Mobile App REST API: GET /api/customer/welfare-requests (Strictly Authenticated Member)
     */
    public function apiMyRequests(Request $request)
    {
        $user = auth('sanctum')->user() ?: Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'সদস্য সহায়তার আবেদন দেখতে অনুগ্রহ করে লগইন করুন।',
            ], 401);
        }

        $cardNumber = function_exists('GetUserCardNumber')
            ? GetUserCardNumber($user->id)
            : ($user->card_number ?? 'N/A');

        $list = MemberWelfareRequest::where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(function ($r) {
                return [
                    'id' => $r->id,
                    'request_code' => $r->request_code,
                    'category' => $r->category,
                    'category_label' => $r->category_label,
                    'card_number' => $r->card_number,
                    'beneficiary_name' => $r->beneficiary_name,
                    'beneficiary_relation' => $r->beneficiary_relation,
                    'institution_name' => $r->institution_name,
                    'sub_purpose' => $r->sub_purpose,
                    'requested_amount' => (float) $r->requested_amount,
                    'approved_amount' => (float) $r->approved_amount,
                    'description' => $r->description,
                    'status' => $r->status,
                    'admin_notes' => $r->admin_notes,
                    'created_at' => $r->created_at ? $r->created_at->format('d M, Y') : '-',
                ];
            })->values();

        return response()->json([
            'success' => true,
            'card_number' => $cardNumber,
            'member_name' => $user->name,
            'member_phone' => $user->phone ?? '',
            'requests' => $list,
        ]);
    }

    /**
     * Mobile App REST API: POST /api/customer/welfare-requests (Strictly Authenticated Member)
     */
    public function apiSubmit(Request $request)
    {
        $user = auth('sanctum')->user() ?: Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'সদস্য সহায়তার আবেদন করতে আপনার সদস্য কার্ড একাউন্টে লগইন করুন।',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'category' => 'required|in:healthcare,education,social_marriage',
            'beneficiary_name' => 'required|string|max:255',
            'beneficiary_relation' => 'required|string|max:100',
            'requested_amount' => 'required|numeric|min:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $record = $this->createWelfareRecord($request, $user, $request->input('source_platform', 'app'));

        return response()->json([
            'success' => true,
            'message' => "আপনার {$record->category_label} আবেদন সফলভাবে জমা হয়েছে! কোড: {$record->request_code}",
            'request_code' => $record->request_code,
            'data' => $record,
        ], 201);
    }

    private function createWelfareRecord(Request $request, $user, string $platform): MemberWelfareRequest
    {
        $docPath = null;
        if ($request->hasFile('document_file')) {
            $dir = public_path('upload/welfare_documents');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $fileName = 'wlf_' . time() . '_' . uniqid() . '.' . $request->file('document_file')->getClientOriginalExtension();
            $request->file('document_file')->move($dir, $fileName);
            $docPath = 'upload/welfare_documents/' . $fileName;
        }

        $cardNumber = function_exists('GetUserCardNumber')
            ? GetUserCardNumber($user->id)
            : ($user->card_number ?? $request->input('card_number') ?? 'N/A');

        $nextSeq = (MemberWelfareRequest::max('id') ?? 0) + 1;
        $catPrefix = match ($request->category) {
            'healthcare' => 'WLF-MED-',
            'education' => 'WLF-EDU-',
            'social_marriage' => 'WLF-MAR-',
            default => 'WLF-',
        };
        $code = $catPrefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

        $record = MemberWelfareRequest::create([
            'request_code' => $code,
            'user_id' => $user->id,
            'card_number' => $cardNumber,
            'member_name' => $user->name,
            'member_phone' => $request->input('member_phone') ?: ($user->phone ?? 'N/A'),
            'member_address' => $request->input('member_address') ?: ($user->address ?? null),
            'category' => $request->category,
            'beneficiary_name' => trim($request->beneficiary_name),
            'beneficiary_relation' => trim($request->beneficiary_relation),
            'institution_name' => $request->institution_name,
            'sub_purpose' => $request->sub_purpose,
            'event_or_admission_date' => $request->event_or_admission_date,
            'requested_amount' => $request->requested_amount,
            'approved_amount' => 0,
            'description' => $request->description,
            'document_file' => $docPath,
            'source_platform' => $platform,
            'status' => 'pending',
        ]);

        // Notify Admin
        AppNotification::createNotification(
            "নতুন সদস্য কল্যাণ সহায়তা আবেদন",
            "সদস্য {$user->name} (কার্ড: {$cardNumber}) {$record->category_label}-এর জন্য ৳" . number_format((float) $record->requested_amount, 0) . " সহায়তার আবেদন করেছেন।",
            'admin',
            null,
            route('admin.welfare.index'),
            'welfare_request_created',
            ['welfare_id' => $record->id]
        );

        return $record;
    }
}
