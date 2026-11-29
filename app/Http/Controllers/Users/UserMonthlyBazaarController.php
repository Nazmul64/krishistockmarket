<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\AgentPoint;
use App\Models\MonthlyBazaarItem;
use App\Models\MonthlyBazaarOrder;
use App\Models\SitePaymentSystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

class UserMonthlyBazaarController extends Controller
{
    public function index()
    {
        $items = MonthlyBazaarItem::where('status', 'active')
            ->where(function($q) {
                $q->where('is_unlimited', 1)->orWhere('quantity', '>', 0);
            })->get();
        $payment_systems = SitePaymentSystem::all();
        $agent_points = AgentPoint::where('status', 'active')->get();
        return view('users.monthly_bazaar.index', compact('items', 'payment_systems', 'agent_points'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:monthly_bazaar_items,id',
            'quantity' => 'required|integer|min:1',
            'request_area' => 'required|string|max:255',
            'agent_point' => 'required|string|max:255',
            'payment_method' => 'required|string',
            'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'request_area.required' => 'রিকোয়েস্টের এলাকা উল্লেখ করা বাধ্যতামূলক!',
            'agent_point.required' => 'সংগ্রহের এজেন্ট পয়েন্ট নির্বাচন করা বাধ্যতামূলক!',
        ]);

        $item = MonthlyBazaarItem::findOrFail($request->item_id);

        if (!$item->is_unlimited && ($item->quantity - $item->sold_quantity) < $request->quantity) {
            return redirect()->back()->with('error', 'অর্ডারটির স্টক পর্যাপ্ত নেই!');
        }

        $screenshotName = null;
        if ($request->hasFile('screenshot')) {
            $uploadDir = base_path('public/upload/payment');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $screenshotName = time() . Str::random(5) . '.' . $request->file('screenshot')->getClientOriginalExtension();
            Image::make($request->file('screenshot'))->save($uploadDir . '/' . $screenshotName);
        }

        $total_price = $item->price * $request->quantity;
        $minAdvance = round($total_price * 0.10, 2);
        $advancePaid = $request->filled('advance_amount') ? floatval($request->advance_amount) : $minAdvance;
        if ($advancePaid < $minAdvance) {
            $advancePaid = $minAdvance;
        }
        $dueAmount = max(0, $total_price - $advancePaid);

        $status = 'pending';
        $distStatus = 'pending';
        $user = Auth::user();

        $isWalletPayment = Str::contains($request->payment_method, ['Wallet Balance', 'Customer Wallet Balance', 'ওয়ালেট', 'Wallet']);

        if ($isWalletPayment) {
            if ($user->balance < $advancePaid) {
                return redirect()->back()->with('error', 'আপনার ওয়ালেটে ন্যূনতম ১০% অগ্রিম পরিশোধ করার মতো পর্যাপ্ত ব্যালেন্স নেই! বর্তমান ব্যালেন্স: ৳' . number_format($user->balance, 2) . '। ১০% অগ্রিম: ৳' . number_format($advancePaid, 2));
            }

            // Debit advance amount from wallet
            RecordWalletLedger(
                $user->id,
                'Monthly Market Advance (10%)',
                0,
                $advancePaid,
                'Customer Wallet Balance',
                'WLT-' . strtoupper(Str::random(6)),
                'Approved'
            );

            $status = 'pending';
            $distStatus = 'pending';
        }

        // Resolve Agent Point
        $point = AgentPoint::where('name', $request->agent_point)
            ->orWhere('id', $request->agent_point)
            ->first();

        $pointName = $point ? $point->name : $request->agent_point;
        $pointId = $point ? $point->id : null;

        $collectionNote = "আপনার মাসিক বাজার {$pointName} (এলাকা: {$request->request_area}) থেকে সংগ্রহ করতে হবে। অগ্রিম ১০% (৳" . number_format($advancePaid, 2) . ") জমা হয়েছে। বাকি ৯০% (৳" . number_format($dueAmount, 2) . ") পণ্য সংগ্রহের সময় পয়েন্টে ক্যাশ পরিশোধ করতে হবে।";

        $order = MonthlyBazaarOrder::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'package_title' => $item->title,
            'price' => $item->price,
            'quantity' => $request->quantity,
            'total_price' => $total_price,
            'advance_amount' => $advancePaid,
            'due_amount' => $dueAmount,
            'payment_method' => $request->payment_method,
            'pay_from_number' => $request->pay_from_number ?? $user->phone,
            'trx_number' => $request->trx_number ?? ($isWalletPayment ? 'WLT-ADV' : 'CASH-ADV'),
            'screenshot' => $screenshotName,
            'status' => $status,
            'agent_status' => 'pending',
            'request_area' => $request->request_area,
            'agent_point' => $pointName,
            'agent_point_id' => $pointId,
            'allocated_quantity' => 0,
            'distribution_status' => $distStatus,
            'collection_note' => $collectionNote,
        ]);

        $userCard = function_exists('GetUserCardNumber') ? GetUserCardNumber($user->id) : ($user->card_number ?? $user->username);

        // Notify Agent Point
        if ($point && $point->agent_user_id) {
            \App\Models\AppNotification::createNotification(
                "নতুন মাসিক বাজার অর্ডার (১০% অগ্রিম প্রাপ্ত)",
                "কার্ড নং [{$userCard}] (গ্রাহক: {$user->name}) প্যাকেজ '{$item->title}' অর্ডারে ১০% অগ্রিম (৳{$advancePaid}) পরিশোধ করেছেন। বাকি ৳{$dueAmount}। অনুগ্রহ করে অর্ডারটি যাচাই ও একসেপ্ট করুন।",
                'agent',
                $point->agent_user_id,
                route('agent.orders'),
                'bazaar_order_created',
                ['order_id' => $order->id]
            );
        }

        // Notify Admin
        \App\Models\AppNotification::createNotification(
            "নতুন মাসিক বাজার অর্ডার সাবমিট",
            "গ্রাহক {$user->name} ({$userCard}) ১০% অগ্রিম (৳{$advancePaid}) দিয়ে '{$pointName}' পয়েন্টে মাসিক বাজার অর্ডার করেছেন। বাকি ৳{$dueAmount}।",
            'admin',
            null,
            route('admin.monthly_bazaar.orders'),
            'bazaar_order_created',
            ['order_id' => $order->id]
        );

        return redirect()->route('user.monthly_bazaar.my_orders')->with('success', 'আপনার মাসিক বাজার রিকোয়েস্ট ১০% অগ্রিম সহ সফলভাবে জমা হয়েছে! এজেন্ট পয়েন্ট অনুমোদনের পর কার্ড দেখিয়ে বাকি ৯০% ক্যাশ পরিশোধ করে পণ্য সংগ্রহ করতে পারবেন।');
    }

    public function myOrders()
    {
        $orders = MonthlyBazaarOrder::where('user_id', Auth::id())->with('item')->latest()->get();
        return view('users.monthly_bazaar.my_orders', compact('orders'));
    }
}
