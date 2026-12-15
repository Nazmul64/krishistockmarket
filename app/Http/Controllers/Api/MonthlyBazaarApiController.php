<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgentPoint;
use App\Models\MonthlyBazaarItem;
use App\Models\MonthlyBazaarOrder;
use App\Models\Ui\UiComponentSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MonthlyBazaarApiController extends Controller
{
    protected function resolveUser(Request $request): ?User
    {
        $user = auth('sanctum')->user();
        if ($user) {
            return $user;
        }
        $userId = $request->header('X-User-Id') ?? $request->input('user_id');
        return $userId ? User::find($userId) : null;
    }

    /**
     * GET /api/monthly-bazaar
     * Returns standalone Monthly Bazaar items (separate from SuperShop), Admin advance %, bKash number, and Agent Hubs.
     */
    public function index()
    {
        $advancePercent = (float) UiComponentSetting::get('monthly_bazaar_advance_percent', 10);
        $bkashNumber = (string) UiComponentSetting::get('monthly_bazaar_bkash_number', setting('phone1') ?: '01805020340');

        $items = MonthlyBazaarItem::where('status', 'active')
            ->latest()
            ->get()
            ->map(function ($item) use ($advancePercent) {
                $price = (float) $item->price;
                $advance = round(($price * $advancePercent) / 100, 2);
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'package_name' => $item->package_name,
                    'description' => $item->description ?? '',
                    'price' => $price,
                    'advance_percent' => $advancePercent,
                    'advance_amount' => $advance,
                    'due_amount' => max(0, round($price - $advance, 2)),
                    'quantity' => (int) ($item->quantity ?? 0),
                    'is_unlimited' => (bool) ($item->is_unlimited ?? false),
                    'image' => $item->image ? asset('upload/monthly_bazaar/' . $item->image) : null,
                ];
            })
            ->values();

        $agentHubs = AgentPoint::where('status', 'active')
            ->orderBy('area')
            ->orderBy('name')
            ->get()
            ->map(fn($ap) => [
                'id' => $ap->id,
                'code' => $ap->code,
                'name' => $ap->name,
                'agent_name' => $ap->agent_name,
                'area' => $ap->area ?: ($ap->thana_upazila ?: $ap->district ?: ''),
                'district' => $ap->district ?? '',
                'address' => $ap->address ?? '',
                'contact_number' => $ap->contact_number ?? '',
            ])
            ->values();

        return response()->json([
            'success' => true,
            'settings' => [
                'advance_percent' => $advancePercent,
                'bkash_number' => $bkashNumber,
            ],
            'items' => $items,
            'agent_hubs' => $agentHubs,
        ]);
    }

    /**
     * POST /api/monthly-bazaar/order
     * Submits a standalone Monthly Bazaar order with bKash advance payment & routes it to the selected Agent Hub.
     */
    public function storeOrder(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'মান্থলি বাজার অর্ডার করতে অনুগ্রহ করে লগইন করুন।',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'item_id' => 'required|exists:monthly_bazaar_items,id',
            'quantity' => 'required|integer|min:1|max:50',
            'agent_point_id' => 'required|exists:agent_points,id',
            'request_area' => 'required|string|max:255',
            'pay_from_number' => 'required|string|max:30',
            'trx_number' => 'required|string|max:100',
            'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'collection_note' => 'nullable|string|max:500',
        ], [
            'item_id.required' => 'অনুগ্রহ করে একটি মান্থলি বাজার প্যাকেজ নির্বাচন করুন।',
            'agent_point_id.required' => 'আপনার নিকটস্থ এজেন্ট হাব নির্বাচন করুন।',
            'request_area.required' => 'আপনার এলাকার নাম লিখুন।',
            'pay_from_number.required' => 'যে বিকাশ নম্বর থেকে পেমেন্ট করেছেন সেটি লিখুন।',
            'trx_number.required' => 'বিকাশ ট্রানজেকশন আইডি (TrxID) লিখুন।',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = MonthlyBazaarItem::findOrFail($request->item_id);
        $agentPoint = AgentPoint::findOrFail($request->agent_point_id);
        $qty = (int) $request->quantity;

        if (!$item->is_unlimited && $item->quantity < $qty) {
            return response()->json([
                'success' => false,
                'message' => 'দুঃখিত, এই প্যাকেজের পর্যাপ্ত স্টক নেই।',
            ], 422);
        }

        $advancePercent = (float) UiComponentSetting::get('monthly_bazaar_advance_percent', 10);
        $unitPrice = (float) $item->price;
        $totalPrice = round($unitPrice * $qty, 2);
        $advanceAmount = round(($totalPrice * $advancePercent) / 100, 2);
        $dueAmount = max(0, round($totalPrice - $advanceAmount, 2));

        $screenshotName = null;
        if ($request->hasFile('screenshot')) {
            $uploadDir = public_path('upload/monthly_bazaar/screenshots');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0777, true, true);
            }
            $file = $request->file('screenshot');
            $screenshotName = 'mb_ss_' . time() . '_' . Str::random(6) . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($uploadDir, $screenshotName);
        }

        $order = MonthlyBazaarOrder::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'package_title' => $item->title,
            'price' => $unitPrice,
            'quantity' => $qty,
            'total_price' => $totalPrice,
            'advance_amount' => $advanceAmount,
            'due_amount' => $dueAmount,
            'collected_cash_by_agent' => 0,
            'payment_method' => 'bKash',
            'pay_from_number' => trim($request->pay_from_number),
            'trx_number' => trim($request->trx_number),
            'screenshot' => $screenshotName,
            'request_area' => trim($request->request_area),
            'agent_point' => $agentPoint->name,
            'agent_point_id' => $agentPoint->id,
            'allocated_quantity' => 0,
            'distribution_status' => 'pending',
            'collection_note' => $request->collection_note,
            'status' => 'pending',
            'agent_status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => "মান্থলি বাজার অর্ডার (#{$order->id}) সফলভাবে {$agentPoint->name}-এ পাঠানো হয়েছে! অ্যাডভান্স ৳{$advanceAmount} (বাকি ৳{$dueAmount} পণ্য গ্রহণের সময় পরিশোধযোগ্য)।",
            'order' => $this->formatOrder($order),
        ], 201);
    }

    /**
     * GET /api/monthly-bazaar/my-orders
     */
    public function myOrders(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'অনুগ্রহ করে লগইন করুন।',
            ], 401);
        }

        $orders = MonthlyBazaarOrder::with(['item', 'agentPoint'])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn($o) => $this->formatOrder($o))
            ->values();

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    private function formatOrder(MonthlyBazaarOrder $order): array
    {
        return [
            'id' => $order->id,
            'package_title' => $order->package_title,
            'price' => (float) $order->price,
            'quantity' => (int) $order->quantity,
            'total_price' => (float) $order->total_price,
            'advance_amount' => (float) $order->advance_amount,
            'due_amount' => (float) $order->due_amount,
            'payment_method' => $order->payment_method ?? 'bKash',
            'pay_from_number' => $order->pay_from_number ?? '',
            'trx_number' => $order->trx_number ?? '',
            'screenshot' => $order->screenshot ? asset('upload/monthly_bazaar/screenshots/' . $order->screenshot) : null,
            'request_area' => $order->request_area ?? '',
            'agent_point' => $order->agent_point ?? ($order->agentPoint?->name ?? ''),
            'status' => $order->status ?? 'pending',
            'agent_status' => $order->agent_status ?? 'pending',
            'distribution_status' => $order->distribution_status ?? 'pending',
            'created_at' => $order->created_at?->format('d M, Y h:i A'),
        ];
    }
}
