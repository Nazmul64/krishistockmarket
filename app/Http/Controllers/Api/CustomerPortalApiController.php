<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BoardMember;
use App\Models\BuyStock;
use App\Models\CardBenefit;
use App\Models\CardNumber;
use App\Models\CommunityPost;
use App\Models\CorporateActivity;
use App\Models\CorporateProfile;
use App\Models\Deposit;
use App\Models\EmployeeInfo;
use App\Models\Grievance;
use App\Models\InvestmentSector;
use App\Models\MonthlyBazaarItem;
use App\Models\MonthlyBazaarOrder;
use App\Models\Notice;
use App\Models\Partnership;
use App\Models\PropertyInquiry;
use App\Models\SellStock;
use App\Models\ShareholderProfile;
use App\Models\SitePaymentSystem;
use App\Models\Stock;
use App\Models\User;
use App\Models\UserInvestment;
use App\Models\UserProfite;
use App\Models\WalletTransaction;
use App\Models\Withdraw;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CustomerPortalApiController extends Controller
{
    /**
     * Resolve authenticated user from Sanctum Bearer token or fallback user_id in request.
     */
    protected function resolveUser(Request $request)
    {
        try {
            // 1. Check Sanctum token authentication
            $user = auth('sanctum')->user();
            if ($user) {
                return $user;
            }

            // 2. Check header or parameter user_id (for seamless mobile transitions)
            $userId = $request->header('X-User-Id') ?? $request->input('user_id');
            if ($userId) {
                return User::find($userId);
            }
        } catch (\Throwable $e) {
            \Log::error('ResolveUser error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * 1. Customer / Member Authentication (API Login)
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'ইউজারনেম ও পাসওয়ার্ড সঠিকভাবে প্রদান করুন।',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $input = trim($request->input('username'));

            // Match by username, email, phone, or customer_id
            $user = User::where('username', $input)
                ->orWhere('email', $input)
                ->orWhere('phone', $input)
                ->orWhere('customer_id', $input)
                ->first();

            if (!$user || !Hash::check($request->input('password'), $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'প্রদত্ত তথ্য বা পাসওয়ার্ড সঠিক নয়। অনুগ্রহ করে পুনরায় চেষ্টা করুন।',
                ], 401);
            }

            if (method_exists($user, 'isActive') && !$user->isActive()) {
                return response()->json([
                    'success' => false,
                    'message' => 'আপনার একাউন্টটি সাময়িকভাবে নিষ্ক্রিয় বা স্থগিত রয়েছে। এডমিনের সাথে যোগাযোগ করুন।',
                ], 403);
            }

            // Update login metadata
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Generate Sanctum token
            $token = $user->createToken('ekrishi_mobile_app')->plainTextToken;

            // Card number
            $cardNumber = function_exists('GetUserCardNumber') ? GetUserCardNumber($user->id) : 'N/A';

            return response()->json([
                'success' => true,
                'message' => 'সফলভাবে লগইন হয়েছে!',
                'token'   => $token,
                'user'    => [
                    'id'                   => $user->id,
                    'name'                 => $user->name,
                    'username'             => $user->username,
                    'email'                => $user->email,
                    'phone'                => $user->phone ?? '',
                    'customer_id'          => $user->customer_id ?? 'CUS-' . $user->id,
                    'role'                 => $user->role ?? 'customer',
                    'balance'              => (float) ($user->balance ?? 0),
                    'locked_balance'       => (float) ($user->locked_balance ?? 0),
                    'membership_card_type' => $user->membership_card_type ?: 'SME',
                    'card_number'          => $cardNumber,
                    'avatar'               => $user->avatar ? url($user->avatar) : null,
                    'created_at'           => $user->created_at ? $user->created_at->format('d M, Y') : null,
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'লগইনে সমস্যা হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 1b. Customer Registration (API Register - exact parity with Website RegisterController)
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'card_number'  => 'required|string|digits:12',
            'name'         => 'required|string|max:255',
            'phone_number' => 'required|string|max:30|unique:users,phone|unique:users,username',
            'password'     => 'required|string|min:8|confirmed',
        ], [
            'card_number.required'  => '১২ ডিজিটের মেম্বারশিপ কার্ড নম্বর প্রদান করুন।',
            'card_number.digits'    => 'কার্ড নম্বর অবশ্যই ১২ ডিজিটের হতে হবে।',
            'name.required'         => 'আপনার পূর্ণ নাম প্রদান করুন।',
            'phone_number.required' => 'মোবাইল নম্বর প্রদান করুন।',
            'phone_number.unique'   => 'এই মোবাইল নম্বরটি ইতিমধ্যে নিবন্ধিত আছে।',
            'password.required'     => 'পাসওয়ার্ড প্রদান করুন।',
            'password.min'          => 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed'    => 'পাসওয়ার্ড নিশ্চিতকরণ মেলেনি।',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $cardNumber = CardNumber::where('number', trim($request->card_number))
                ->where('is_used', false)
                ->first();

            if (!$cardNumber) {
                return response()->json([
                    'success' => false,
                    'message' => 'প্রদত্ত ১২ ডিজিটের কার্ড নম্বরটি সঠিক নয় অথবা ইতিমধ্যে ব্যবহৃত হয়েছে।',
                ], 422);
            }

            $phone = trim($request->phone_number);
            $name = trim($request->name);
            $initialBonus = (float) ($cardNumber->amount ?? 300.00);
            $cardType = $cardNumber->card_type ?? ($initialBonus >= 1000 ? 'golden' : 'standard');

            $user = DB::transaction(function () use ($name, $phone, $request, $initialBonus, $cardType, $cardNumber) {
                $created = User::create([
                    'username'             => $phone,
                    'name'                 => $name,
                    'email'                => $phone . '@ikrishiporibar.com',
                    'phone'                => $phone,
                    'role'                 => 'user',
                    'balance'              => 0.00,
                    'locked_balance'       => $initialBonus,
                    'membership_card_type' => $cardType,
                    'password'             => Hash::make($request->password),
                    'email_verified_at'    => Carbon::now(),
                ]);

                $cardNumber->update([
                    'is_used' => true,
                    'used_by' => $created->id,
                    'used_at' => Carbon::now(),
                ]);

                if (function_exists('RecordWalletLedger')) {
                    RecordWalletLedger($created->id, 'Registration Balance', $initialBonus, 0, 'Registration Bonus (Frozen Membership Fee)', $cardNumber->number);
                }

                return $created;
            });

            $token = $user->createToken('ekrishi_mobile_app')->plainTextToken;
            $cardName = ($cardType === 'golden') ? 'Golden Card (৳1,000)' : 'Standard Card (৳300)';

            return response()->json([
                'success' => true,
                'message' => "রেজিস্ট্রেশন সফল হয়েছে! {$cardName} ব্যালেন্স ৳{$initialBonus} আপনার একাউন্টে যুক্ত হয়েছে।",
                'token'   => $token,
                'user'    => [
                    'id'                   => $user->id,
                    'name'                 => $user->name,
                    'username'             => $user->username,
                    'email'                => $user->email,
                    'phone'                => $user->phone ?? '',
                    'customer_id'          => $user->customer_id ?? 'CUS-' . $user->id,
                    'role'                 => $user->role ?? 'user',
                    'balance'              => (float) ($user->balance ?? 0),
                    'locked_balance'       => (float) ($user->locked_balance ?? 0),
                    'membership_card_type' => $user->membership_card_type ?: 'standard',
                    'card_number'          => $cardNumber->number,
                    'avatar'               => null,
                    'created_at'           => $user->created_at ? $user->created_at->format('d M, Y') : null,
                ],
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'রেজিস্ট্রেশনে সমস্যা হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 2. Customer API Logout
     */
    public function logout(Request $request)
    {
        try {
            $user = auth('sanctum')->user();
            if ($user && method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            }
        } catch (\Throwable $e) {
            // Ignore token deletion error on logout
        }

        return response()->json([
            'success' => true,
            'message' => 'আপনি সফলভাবে লগআউট হয়েছেন।',
        ]);
    }

    /**
     * 2.1 Customer / Member Forgot Password (Request OTP via Email)
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'অনুগ্রহ করে আপনার রেজিস্টার্ড ইমেইল, ইউজারনেম বা ফোন নম্বর প্রদান করুন।',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $input = trim($request->input('username'));

            $user = User::where('email', $input)
                ->orWhere('username', $input)
                ->orWhere('phone', $input)
                ->orWhere('customer_id', $input)
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'প্রদত্ত তথ্য দিয়ে কোনো অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।',
                ], 404);
            }

            if (empty($user->email)) {
                return response()->json([
                    'success' => false,
                    'message' => 'এই অ্যাকাউন্টে কোনো ইমেইল ঠিকানা যুক্ত নেই। হেল্পলাইনে যোগাযোগ করুন।',
                ], 422);
            }

            // Generate 6-digit OTP
            $otp = (string) random_int(100000, 999999);
            $cacheKey = 'ekrishi_pwd_otp_' . strtolower(trim($user->email));

            Cache::put($cacheKey, [
                'otp'     => $otp,
                'user_id' => $user->id,
                'email'   => $user->email,
            ], now()->addMinutes(15));

            // Record into password_resets table for redundancy
            try {
                DB::table('password_resets')->updateOrInsert(
                    ['email' => $user->email],
                    [
                        'token'      => Hash::make($otp),
                        'created_at' => now(),
                    ]
                );
            } catch (\Throwable $dbEx) {
                Log::warning('Password reset DB insert error: ' . $dbEx->getMessage());
            }

            // Send Email via configured SMTP
            $emailSent = false;
            $mailError = null;
            try {
                Mail::raw(
                    "প্রিয় {$user->name},\n\n" .
                    "আপনার ই-কৃষি সেবা অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য ৬ ডিজিটের ওটিপি কোড হলো:\n\n" .
                    "      ★ {$otp} ★\n\n" .
                    "কোডটির মেয়াদ আগামী ১৫ মিনিট। নিরাপত্তার স্বার্থে কোডটি কারো সাথে শেয়ার করবেন না।\n\n" .
                    "যদি আপনি পাসওয়ার্ড রিসেট করার অনুরোধ না করে থাকেন, তবে এই মেইলটি উপেক্ষা করুন।\n\n" .
                    "ধন্যবাদান্তে,\n" .
                    "ই-কৃষি সেবা লিমিটেড\n" .
                    "ওয়েবসাইট: https://ekrishisheba.com",
                    function ($message) use ($user) {
                        $message->to($user->email, $user->name)
                                ->subject('ই-কৃষি সেবা - পাসওয়ার্ড রিসেট ওটিপি কোড');
                    }
                );
                $emailSent = true;
            } catch (\Throwable $mailEx) {
                Log::error('Password reset mail send failed: ' . $mailEx->getMessage());
                $mailError = $mailEx->getMessage();
            }

            // Obfuscate email for user display: e.g. "adm***@gmail.com"
            $emailParts = explode('@', $user->email);
            $obfuscated = substr($emailParts[0], 0, min(3, strlen($emailParts[0]))) . '***@' . ($emailParts[1] ?? '');

            return response()->json([
                'success'   => true,
                'message'   => "পাসওয়ার্ড রিসেট ওটিপি আপনার ইমেইল ({$obfuscated})-এ পাঠানো হয়েছে।",
                'email'     => $user->email,
                'mail_sent' => $emailSent,
                'debug_otp' => config('app.debug') ? $otp : null,
            ]);
        } catch (\Throwable $e) {
            Log::error('forgotPassword error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'অনুরোধটি প্রক্রিয়াকরণে সমস্যা হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 2.2 Customer / Member Reset Password with OTP
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string',
            'otp'      => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'অনুগ্রহ করে সকল তথ্য এবং কমপক্ষে ৬ অক্ষরের নতুন পাসওয়ার্ড প্রদান করুন।',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $email = strtolower(trim($request->input('email')));
            $inputOtp = trim($request->input('otp'));
            $newPassword = $request->input('password');

            $cacheKey = 'ekrishi_pwd_otp_' . $email;
            $cachedData = Cache::get($cacheKey);

            $isValid = false;
            $userId = null;

            if ($cachedData && isset($cachedData['otp']) && $cachedData['otp'] === $inputOtp) {
                $isValid = true;
                $userId = $cachedData['user_id'] ?? null;
            } else {
                // Redundant check in password_resets table
                $record = DB::table('password_resets')->where('email', $email)->first();
                if ($record && Hash::check($inputOtp, $record->token)) {
                    $isValid = true;
                }
            }

            if (!$isValid) {
                return response()->json([
                    'success' => false,
                    'message' => 'প্রদত্ত ওটিপি কোডটি সঠিক নয় অথবা এর মেয়াদ শেষ হয়ে গেছে।',
                ], 400);
            }

            // Find user
            $user = $userId ? User::find($userId) : User::where('email', $email)->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'ইউজার খুঁজে পাওয়া যায়নি।',
                ], 404);
            }

            // Update password
            $user->password = Hash::make($newPassword);
            $user->save();

            // Clear cache and reset tokens
            Cache::forget($cacheKey);
            DB::table('password_resets')->where('email', $email)->delete();

            return response()->json([
                'success' => true,
                'message' => 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে! এখন নতুন পাসওয়ার্ড দিয়ে লগইন করুন।',
            ]);
        } catch (\Throwable $e) {
            Log::error('resetPassword error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'পাসওয়ার্ড পরিবর্তনের সময় ত্রুটি হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 3. Full Customer Dashboard Data
     */
    public function dashboard(Request $request)
    {
        $user = $this->resolveUser($request);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'অনুমোদিত নয়। অনুগ্রহ করে পুনরায় লগইন করুন।',
            ], 401);
        }

        try {
            // 1. Calculate financials
            $all_sell = (float) SellStock::where('user_id', $user->id)->where('status', 'aproved')->sum('selled_price');
            $all_buy = (float) BuyStock::where('user_id', $user->id)->where('status', 'aproved')->sum('buyed_price');
            $user_profit = (float) UserProfite::where('user_id', $user->id)->sum('profit');

            $active_stocks_count = BuyStock::where('user_id', $user->id)->where('status', 'aproved')->count();
            $bazaar_orders_count = MonthlyBazaarOrder::where('user_id', $user->id)->count();

            // 2. Recent activities
            $recent_bazaar_orders = MonthlyBazaarOrder::where('user_id', $user->id)
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($order) {
                    return [
                        'id'                  => $order->id,
                        'package_title'       => $order->package_title,
                        'quantity'            => $order->quantity,
                        'price'               => (float) $order->price,
                        'total_price'         => (float) $order->total_price,
                        'payment_method'      => $order->payment_method,
                        'status'              => $order->status,
                        'request_area'        => $order->request_area,
                        'agent_point'         => $order->agent_point,
                        'created_at'          => $order->created_at ? $order->created_at->format('d M, Y') : '-',
                    ];
                });

            $recent_buystocks = BuyStock::where('user_id', $user->id)
                ->with('stock')
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($bs) {
                    return [
                        'id'          => $bs->id,
                        'stock_id'    => $bs->stock_id,
                        'stock_name'  => $bs->stock->name ?? ('স্টক #' . $bs->stock_id),
                        'quantity'    => $bs->buy_quantiy,
                        'price'       => (float) $bs->buyed_price,
                        'trx_number'  => $bs->trx_number,
                        'status'      => $bs->status,
                        'created_at'  => $bs->created_at ? $bs->created_at->format('d M, Y') : '-',
                    ];
                });

            $recent_deposits = Deposit::where('user_id', $user->id)
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($dep) {
                    return [
                        'id'              => $dep->id,
                        'amount'          => (float) ($dep->deposit_amount ?? $dep->amount ?? 0),
                        'payment_method'  => $dep->payment_method ?? $dep->method ?? 'Bank/MFS',
                        'from_number'     => $dep->pay_from_number ?? $dep->from_number ?? '-',
                        'trx_number'      => $dep->trx_number ?? $dep->transaction_id ?? '-',
                        'status'          => $dep->status ?? 'pending',
                        'screenshot'      => $dep->screenshot ? url('upload/payment/' . $dep->screenshot) : null,
                        'created_at'      => $dep->created_at ? $dep->created_at->format('d M, Y') : '-',
                    ];
                });

            $userPhone = $user->phone;
            $recent_property_inquiries = PropertyInquiry::where(function ($q) use ($user, $userPhone) {
                $q->where('user_id', $user->id);
                if (!empty($userPhone)) {
                    $q->orWhere('customer_phone', $userPhone);
                }
            })->with('property')
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($inq) {
                    return [
                        'id'             => $inq->id,
                        'property_id'    => $inq->property_id,
                        'property_name'  => $inq->property ? $inq->property->property_name : 'সাধারণ অনুসন্ধান',
                        'inquiry_code'   => $inq->inquiry_code,
                        'inquiry_type'   => $inq->inquiry_type,
                        'preferred_date' => $inq->preferred_date ? date('d M, Y', strtotime($inq->preferred_date)) : '-',
                        'status'         => $inq->status,
                        'created_at'     => $inq->created_at ? $inq->created_at->format('d M, Y') : '-',
                    ];
                });

            $property_inquiries_count = PropertyInquiry::where(function ($q) use ($user, $userPhone) {
                $q->where('user_id', $user->id);
                if (!empty($userPhone)) {
                    $q->orWhere('customer_phone', $userPhone);
                }
            })->count();

            // Card info
            $cardNumber = function_exists('GetUserCardNumber') ? GetUserCardNumber($user->id) : 'N/A';
            $locked_balance = (float) ($user->locked_balance ?? 0.00);
            $available_balance = max(0, (float) $user->balance - $locked_balance);

            return response()->json([
                'success' => true,
                'user'    => [
                    'id'                   => $user->id,
                    'name'                 => $user->name,
                    'username'             => $user->username,
                    'email'                => $user->email,
                    'phone'                => $user->phone ?? '',
                    'customer_id'          => $user->customer_id ?? 'CUS-' . $user->id,
                    'role'                 => $user->role ?? 'customer',
                    'balance'              => (float) ($user->balance ?? 0),
                    'available_balance'    => $available_balance,
                    'locked_balance'       => $locked_balance,
                    'membership_card_type' => $user->membership_card_type ?: 'SME',
                    'card_number'          => $cardNumber,
                    'avatar'               => $user->avatar ? url($user->avatar) : null,
                    'created_at'           => $user->created_at ? $user->created_at->format('d M, Y') : 'Active',
                ],
                'stats'   => [
                    'wallet_balance'           => (float) ($user->balance ?? 0),
                    'all_buy'                  => $all_buy,
                    'all_sell'                 => $all_sell,
                    'user_profit'              => $user_profit,
                    'active_stocks_count'      => $active_stocks_count,
                    'bazaar_orders_count'      => $bazaar_orders_count,
                    'property_inquiries_count' => $property_inquiries_count,
                ],
                'recent_bazaar_orders'      => $recent_bazaar_orders,
                'recent_buystocks'          => $recent_buystocks,
                'recent_deposits'           => $recent_deposits,
                'recent_property_inquiries' => $recent_property_inquiries,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'ড্যাশবোর্ড তথ্য লোড হতে ত্রুটি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 4. Payment Methods for Deposit
     */
    public function depositMethods()
    {
        try {
            $methods = SitePaymentSystem::all()->map(function ($sys) {
                $logoUrl = null;
                if (!empty($sys->logo)) {
                    $logoUrl = Str::startsWith($sys->logo, ['http://', 'https://']) ? $sys->logo : url($sys->logo);
                }

                return [
                    'id'           => $sys->id,
                    'name'         => $sys->pay_s_name,
                    'number'       => $sys->pay_s_number,
                    'type'         => $sys->pay_s_type ?? 'Personal/Agent',
                    'logo'         => $logoUrl,
                    'instructions' => "উক্ত {$sys->pay_s_name} নাম্বারে ক্যাশ-আউট বা সেন্ট মানি করুন এবং ট্রানজেকশন আইডি ও প্রেরক নাম্বার জমা দিন।",
                ];
            });

            if ($methods->isNotEmpty()) {
                return response()->json([
                    'success' => true,
                    'methods' => $methods,
                ]);
            }
        } catch (\Throwable $e) {
            // Fallback default methods below
        }

        // High quality fallback payment methods
        $fallback = [
            [
                'id'           => 1,
                'name'         => 'bKash (বিকাশ মার্চেন্ট / এজেন্ট)',
                'number'       => '01712-345678',
                'type'         => 'Merchant / Agent',
                'logo'         => null,
                'instructions' => 'বিকাশ এজেন্ট বা মার্চেন্ট নাম্বারে পেমেন্ট / ক্যাশ-ইন করে ট্রানজেকশন আইডি ও প্রেরক নাম্বার প্রদান করুন।',
            ],
            [
                'id'           => 2,
                'name'         => 'Nagad (নগদ পার্সোনাল)',
                'number'       => '01812-345678',
                'type'         => 'Personal',
                'logo'         => null,
                'instructions' => 'নগদ পার্সোনাল নাম্বারে সেন্ড মানি করুন এবং ট্রানজেকশন আইডি প্রদান করুন।',
            ],
            [
                'id'           => 3,
                'name'         => 'Rocket (রকেট পার্সোনাল)',
                'number'       => '01912-345678-9',
                'type'         => 'Personal',
                'logo'         => null,
                'instructions' => 'রকেট একাউন্টে সেন্ড মানি করে ট্রানজেকশন আইডি প্রদান করুন।',
            ],
            [
                'id'           => 4,
                'name'         => 'Bank Transfer (ইসলামী ব্যাংক বাংলাদেশ)',
                'number'       => 'A/C: 2050XXXXXXXXXXXXX (Branch: Principal)',
                'type'         => 'Corporate Account',
                'logo'         => null,
                'instructions' => 'ব্যাংক একাউন্টে ফান্ড ট্রান্সফার করে ডিপোজিট স্লিপের ছবি বা রেফারেন্স নম্বর দিন।',
            ],
        ];

        return response()->json([
            'success' => true,
            'methods' => $fallback,
        ]);
    }

    /**
     * 5. Submit Deposit Request
     */
    public function submitDeposit(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'লগইন করুন।'], 401);
        }

        $validator = Validator::make($request->all(), [
            'deposit_amount'  => 'required|numeric|min:10',
            'payment_method'  => 'required|string',
            'pay_from_number' => 'nullable|string',
            'trx_number'      => 'nullable|string',
            'screenshot'      => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'প্রয়োজনীয় ফিল্ডগুলো পূরণ করুন।',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $screenshotName = null;
            if ($request->hasFile('screenshot')) {
                $uploadDir = public_path('upload/payment');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $file = $request->file('screenshot');
                $screenshotName = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $screenshotName);
            } elseif ($request->filled('screenshot_base64')) {
                $uploadDir = public_path('upload/payment');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $screenshotName = time() . '_' . Str::random(6) . '.jpg';
                $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->screenshot_base64));
                file_put_contents($uploadDir . '/' . $screenshotName, $imageData);
            }

            $cardNumber = function_exists('GetUserCardNumber') ? GetUserCardNumber($user->id) : 'N/A';

            $deposit = Deposit::create([
                'user_id'         => $user->id,
                'card_number'     => $cardNumber,
                'deposit_amount'  => $request->deposit_amount,
                'payment_method'  => $request->payment_method,
                'pay_from_number' => $request->pay_from_number ?? '',
                'trx_number'      => $request->trx_number ?? ('TRX-' . strtoupper(Str::random(8))),
                'screenshot'      => $screenshotName,
                'status'          => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'আপনার ডিপোজিট রিকোয়েস্ট সফলভাবে জমা হয়েছে! এডমিন যাচাই করে দ্রুত এপ্রুভ করবেন।',
                'deposit' => $deposit,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'ডিপোজিট জমা দিতে সমস্যা হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 6. Submit Withdrawal Request
     */
    public function submitWithdraw(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'লগইন করুন।'], 401);
        }

        $validator = Validator::make($request->all(), [
            'withdraw_amount'   => 'required|numeric|min:50',
            'payment_system_id' => 'required',
            'account_number'    => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'উত্তোলনের পরিমাণ ও পেমেন্ট মেথড সঠিকভাবে নির্বাচন করুন।',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $withdrawAmount = (float) $request->withdraw_amount;
            $locked_balance = (float) ($user->locked_balance ?? 0.00);
            $available_balance = max(0, (float) $user->balance - $locked_balance);

            if ($withdrawAmount > $available_balance) {
                return response()->json([
                    'success' => false,
                    'message' => "পর্যাপ্ত ব্যালেন্স নেই। আপনার বর্তমান উত্তোলনযোগ্য ব্যালেন্স: ৳" . number_format($available_balance, 2),
                ], 400);
            }

            $hasPending = Withdraw::where('user_id', $user->id)->where('status', 'pending')->exists();
            if ($hasPending) {
                return response()->json([
                    'success' => false,
                    'message' => 'আপনার পূর্বের একটি উত্তোলন রিকোয়েস্ট পেন্ডিং রয়েছে। অনুগ্রহ করে অপেক্ষা করুন।',
                ], 400);
            }

            Withdraw::create([
                'user_id'    => $user->id,
                'amount'     => $withdrawAmount,
                'method_id'  => $request->payment_system_id,
                'status'     => 'pending',
                'created_at' => Carbon::now(),
            ]);

            // Deduct balance
            $user->update([
                'balance' => $user->balance - $withdrawAmount,
            ]);

            return response()->json([
                'success'     => true,
                'message'     => 'আপনার টাকা উত্তোলনের আবেদন সফলভাবে গ্রহণ করা হয়েছে!',
                'new_balance' => (float) $user->balance,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'উত্তোলনে সমস্যা হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 7. Full Wallet Ledger
     */
    public function walletLedger(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'লগইন করুন।'], 401);
        }

        try {
            $transactions = WalletTransaction::where('user_id', $user->id)
                ->latest()
                ->get()
                ->map(function ($tx) {
                    return [
                        'id'               => $tx->id,
                        'transaction_id'   => $tx->transaction_id,
                        'transaction_type' => $tx->transaction_type,
                        'credit_amount'    => (float) $tx->credit_amount,
                        'debit_amount'     => (float) $tx->debit_amount,
                        'previous_balance' => (float) $tx->previous_balance,
                        'new_balance'      => (float) $tx->new_balance,
                        'payment_method'   => $tx->payment_method,
                        'status'           => $tx->status ?? 'Approved',
                        'created_at'       => $tx->created_at ? $tx->created_at->format('d M, Y h:i A') : '-',
                    ];
                });

            $deposits = Deposit::where('user_id', $user->id)
                ->latest()
                ->get();

            $withdrawals = Withdraw::where('user_id', $user->id)
                ->latest()
                ->get();

            return response()->json([
                'success'      => true,
                'transactions' => $transactions,
                'deposits'     => $deposits,
                'withdrawals'  => $withdrawals,
                'balance'      => (float) $user->balance,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'ওয়ালেট হিস্ট্রি লোড হতে ত্রুটি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 8. My Stocks (Buy / Sell list)
     */
    public function myStocks(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'লগইন করুন।'], 401);
        }

        try {
            $buyStocks = BuyStock::where('user_id', $user->id)
                ->with('stock')
                ->latest()
                ->get()
                ->map(function ($bs) {
                    return [
                        'id'           => $bs->id,
                        'stock_id'     => $bs->stock_id,
                        'stock_name'   => $bs->stock->name ?? ('স্টক #' . $bs->stock_id),
                        'quantity'     => $bs->buy_quantiy,
                        'buyed_price'  => (float) $bs->buyed_price,
                        'trx_number'   => $bs->trx_number,
                        'status'       => $bs->status,
                        'created_at'   => $bs->created_at ? $bs->created_at->format('d M, Y') : '-',
                    ];
                });

            $sellStocks = SellStock::where('user_id', $user->id)
                ->with('stock')
                ->latest()
                ->get()
                ->map(function ($ss) {
                    return [
                        'id'           => $ss->id,
                        'stock_id'     => $ss->stock_id,
                        'stock_name'   => $ss->stock->name ?? ('স্টক #' . $ss->stock_id),
                        'quantity'     => $ss->selled_quantiy,
                        'selled_price' => (float) $ss->selled_price,
                        'status'       => $ss->status,
                        'created_at'   => $ss->created_at ? $ss->created_at->format('d M, Y') : '-',
                    ];
                });

            return response()->json([
                'success'     => true,
                'buy_stocks'  => $buyStocks,
                'sell_stocks' => $sellStocks,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'স্টক তালিকা লোড হতে ত্রুটি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 9. My Monthly Bazaar Orders
    /**
     * Strictly authenticate user via Sanctum Bearer token or active web session.
     * Prevents any user from reading another user's private order/bazaar history.
     */
    protected function resolveStrictlyAuthenticatedUser(Request $request)
    {
        try {
            $user = auth('sanctum')->user();
            if ($user) {
                return $user;
            }
            if (Auth::check()) {
                return Auth::user();
            }
        } catch (\Throwable $e) {
            \Log::error('StrictAuth error: ' . $e->getMessage());
        }
        return null;
    }

    /**
     * 9. User's Monthly Bazaar Orders (Strictly Private per Logged-in User)
     */
    public function myOrders(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'অনুগ্রহ করে লগইন করুন।'], 401);
        }

        try {
            $orders = MonthlyBazaarOrder::where('user_id', $user->id)
                ->latest()
                ->get()
                ->map(function ($o) {
                    return [
                        'id'                  => $o->id,
                        'package_title'       => $o->package_title,
                        'quantity'            => $o->quantity,
                        'price'               => (float) $o->price,
                        'total_price'         => (float) $o->total_price,
                        'payment_method'      => $o->payment_method,
                        'pay_from_number'     => $o->pay_from_number,
                        'trx_number'          => $o->trx_number,
                        'status'              => $o->status,
                        'request_area'        => $o->request_area,
                        'agent_point'         => $o->agent_point,
                        'distribution_status' => $o->distribution_status ?? 'pending',
                        'collection_note'     => $o->collection_note,
                        'created_at'          => $o->created_at ? $o->created_at->format('d M, Y') : '-',
                    ];
                });

            return response()->json([
                'success' => true,
                'orders'  => $orders,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'অর্ডার তালিকা লোড হতে ত্রুটি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 10. Card Information, Benefits & Digital Card View
     */
    public function cardInfo(Request $request)
    {
        try {
            $user = $this->resolveUser($request);

            $cardBenefits = CardBenefit::where('status', 1)
                ->orderBy('order_num', 'asc')
                ->get()
                ->map(function ($cb) {
                    return [
                        'id'          => $cb->id,
                        'card_type'   => $cb->card_type,
                        'title'       => $cb->title,
                        'price'       => (float) $cb->price,
                        'color'       => $cb->color ?? '#10B981',
                        'gradient'    => $cb->gradient ?? 'linear-gradient(135deg, #064e3b 0%, #047857 100%)',
                        'facilities'  => is_array($cb->facilities) ? $cb->facilities : [],
                    ];
                });

            $userCard = null;
            if ($user) {
                $userCard = [
                    'card_number'          => function_exists('GetUserCardNumber') ? GetUserCardNumber($user->id) : 'N/A',
                    'membership_card_type' => $user->membership_card_type ?: 'SME',
                    'holder_name'          => $user->name,
                    'customer_id'          => $user->customer_id ?? 'CUS-' . $user->id,
                    'balance'              => (float) ($user->balance ?? 0),
                    'member_since'         => $user->created_at ? $user->created_at->format('d M, Y') : 'Active',
                ];
            }

            return response()->json([
                'success'   => true,
                'benefits'  => $cardBenefits,
                'user_card' => $userCard,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'কার্ড তথ্য লোড হতে ত্রুটি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 11. Apply for Membership or Dealership Card
     */
    public function submitCardApplication(Request $request)
    {
        $user = $this->resolveUser($request);

        $validator = Validator::make($request->all(), [
            'card_type'       => 'required|string',
            'name'            => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'present_address' => 'required|string',
            'payment_method'  => 'required|string',
            'transaction_id'  => 'required|string',
            'nid_number'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'আবেদনের সকল প্রয়োজনীয় তথ্য পূরণ করুন।',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // Format card number prefix
            $prefix = match(strtolower($request->card_type)) {
                'sme'      => 'SME',
                'gold'     => 'GLD',
                'property' => 'PRP',
                'platinum' => 'PLT',
                'dealer'   => 'DLR',
                default    => 'AGR',
            };

            $generatedCardNumber = $prefix . '-' . rand(1000, 9999) . '-' . rand(1000, 9999);

            // Update user if logged in
            if ($user) {
                $user->update([
                    'membership_card_type' => strtoupper($request->card_type),
                    'present_address'      => $request->present_address,
                    'nid_number'           => $request->nid_number ?? $user->nid_number,
                ]);

                CardNumber::updateOrCreate(
                    ['used_by' => $user->id],
                    [
                        'number'    => $generatedCardNumber,
                        'card_type' => $request->card_type,
                        'is_used'   => 1,
                        'used_at'   => now(),
                    ]
                );
            }

            return response()->json([
                'success'     => true,
                'message'     => 'মেম্বারশিপ কার্ডের আবেদন সফলভাবে গৃহীত হয়েছে! আপনার আবেদন অনুমোদনের পর কার্ডটি সক্রিয় হবে।',
                'card_number' => $generatedCardNumber,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'আবেদন জমা দিতে সমস্যা হয়েছে: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 12. Corporate & Services Hub Dynamic Information (100% Database-Driven)
     */
    public function corporateData(Request $request)
    {
        $boardMembers = collect();
        $leadershipMessages = collect();
        $employees = collect();
        $corporateProfile = collect();
        $activities = collect();
        $onlineServices = collect();
        $notices = collect();
        $sectors = collect();
        $shareSetting = null;

        // 1. Board of Directors & Leadership Messages
        try {
            $rawBoard = BoardMember::where('is_active', true)
                ->orderBy('order_num', 'asc')
                ->get();

            $boardMembers = $rawBoard->map(function ($bm) {
                return [
                    'id'                  => $bm->id,
                    'name'                => $bm->name_bn ?: $bm->name,
                    'name_en'             => $bm->name,
                    'designation'         => $bm->designation_bn ?: $bm->designation,
                    'designation_en'      => $bm->designation,
                    'role_type'           => $bm->role_type,
                    'image'               => $bm->photo ? url($bm->photo) : null,
                    'bio'                 => $bm->bio,
                    'administrative_role' => $bm->administrative_role,
                    'phone'               => $bm->phone,
                    'email'               => $bm->email,
                    'speech_title'        => $bm->speech_title,
                    'speech_message'      => $bm->speech_message,
                ];
            })->values();

            $leadershipMessages = $rawBoard->filter(function ($bm) {
                return !empty(trim((string) $bm->speech_message));
            })->map(function ($bm) {
                return [
                    'id'             => $bm->id,
                    'name'           => $bm->name_bn ?: $bm->name,
                    'designation'    => $bm->designation_bn ?: $bm->designation,
                    'role_type'      => $bm->role_type,
                    'image'          => $bm->photo ? url($bm->photo) : null,
                    'speech_title'   => $bm->speech_title ?: 'নেতৃত্বের বাণী',
                    'speech_message' => $bm->speech_message,
                ];
            })->values();
        } catch (\Throwable $e) {}

        // 2. Employee Directory (HRM)
        try {
            $employees = \App\Models\HRM\HrmEmployeeProfile::with(['user', 'department', 'designation', 'branch'])
                ->where('status', 'active')
                ->latest()
                ->take(100)
                ->get()
                ->map(function ($emp) {
                    return [
                        'id'            => $emp->id,
                        'employee_code' => $emp->employee_code,
                        'name'          => $emp->user->name ?? 'কর্মকর্তা',
                        'phone'         => $emp->user->phone ?? null,
                        'email'         => $emp->user->email ?? null,
                        'avatar'        => !empty($emp->user->avatar) ? url($emp->user->avatar) : null,
                        'department'    => $emp->department->name ?? 'প্রধান কার্যালয়',
                        'designation'   => $emp->designation->name ?? 'কর্মকর্তা',
                        'branch'        => $emp->branch->name ?? 'হেড অফিস',
                        'joining_date'  => $emp->joining_date ? \Carbon\Carbon::parse($emp->joining_date)->format('d M, Y') : null,
                    ];
                })->values();
        } catch (\Throwable $e) {}

        // 3. Corporate Profile (History, Vision, Mission, Goals, Achievements)
        try {
            $corporateProfile = CorporateProfile::where('is_active', true)
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($cp) {
                    return [
                        'id'             => $cp->id,
                        'section_key'    => $cp->section_key,
                        'title_bn'       => $cp->title_bn ?: $cp->title_en,
                        'title_en'       => $cp->title_en ?: $cp->title_bn,
                        'content_bn'     => $cp->content_bn ?: $cp->content_en,
                        'content_en'     => $cp->content_en ?: $cp->content_bn,
                        'featured_image' => $cp->featured_image ? url($cp->featured_image) : null,
                        'extra_points'   => is_array($cp->extra_points) ? $cp->extra_points : (json_decode((string) $cp->extra_points, true) ?: []),
                    ];
                })->values();
        } catch (\Throwable $e) {}

        // 4. Corporate Activities & Field Projects
        try {
            $activities = CorporateActivity::where('status', '!=', 'cancelled')
                ->orderBy('is_featured', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(50)
                ->get()
                ->map(function ($act) {
                    return [
                        'id'                  => $act->id,
                        'title'               => $act->title,
                        'project_code'        => $act->project_code,
                        'category'            => $act->category,
                        'sector_type'         => $act->sector_type,
                        'location'            => $act->location,
                        'progress_percentage' => (int) ($act->progress_percentage ?? 0),
                        'budget'              => (float) ($act->budget ?? 0),
                        'description'         => $act->description,
                        'field_report'        => $act->field_report,
                        'featured_image'      => $act->featured_image ? url($act->featured_image) : null,
                        'video_url'           => $act->video_url,
                        'start_date'          => $act->start_date ? \Carbon\Carbon::parse($act->start_date)->format('d M, Y') : null,
                        'completion_date'     => $act->completion_date ? \Carbon\Carbon::parse($act->completion_date)->format('d M, Y') : null,
                        'status'              => $act->status,
                        'is_featured'         => (bool) $act->is_featured,
                    ];
                })->values();
        } catch (\Throwable $e) {}

        // 5. Investment Sectors (10 Sectors)
        try {
            $sectors = InvestmentSector::where('is_active', true)
                ->orderBy('order_num', 'asc')
                ->get()
                ->map(function ($sec) {
                    return [
                        'id'                 => $sec->id,
                        'sector_no'          => $sec->sector_no,
                        'name'               => $sec->name_bn ?: $sec->name_en,
                        'name_en'            => $sec->name_en ?: $sec->name_bn,
                        'title'              => $sec->name_bn ?: $sec->name_en,
                        'investment_range'   => $sec->investment_range,
                        'min_investment'     => (float) ($sec->min_amount ?? 0),
                        'max_investment'     => (float) ($sec->max_amount ?? 0),
                        'duration'           => $sec->duration,
                        'icon'               => $sec->icon ?? 'fa-leaf',
                        'image'              => $sec->image ? url($sec->image) : null,
                        'description'        => $sec->description,
                        'profit_loss_policy' => $sec->profit_loss_policy,
                        'expected_return'    => $sec->investment_range ?: 'শরীয়াহসম্মত মুনাফা বণ্টন',
                    ];
                })->values();
        } catch (\Throwable $e) {}

        // 6. Notices & Circulars
        try {
            $notices = Notice::where('is_active', true)
                ->orderBy('is_pinned', 'desc')
                ->orderBy('publish_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(30)
                ->get()
                ->map(function ($n) {
                    return [
                        'id'              => $n->id,
                        'title'           => $n->title,
                        'notice_type'     => $n->notice_type ?: 'general',
                        'content'         => $n->content,
                        'description'     => $n->content,
                        'attachment_file' => $n->attachment_file ? url($n->attachment_file) : null,
                        'is_pinned'       => (bool) $n->is_pinned,
                        'date'            => $n->publish_date
                            ? \Carbon\Carbon::parse($n->publish_date)->format('d M, Y')
                            : ($n->created_at ? $n->created_at->format('d M, Y') : '-'),
                        'expiry_date'     => $n->expiry_date ? \Carbon\Carbon::parse($n->expiry_date)->format('d M, Y') : null,
                    ];
                })->values();
        } catch (\Throwable $e) {}

        // 7. Online Services (Card Benefits & Membership Tiers from DB)
        try {
            $onlineServices = \App\Models\CardBenefit::where('status', 1)
                ->orderBy('order_num', 'asc')
                ->get()
                ->map(function ($cb) {
                    $facilities = is_array($cb->facilities)
                        ? $cb->facilities
                        : (json_decode((string) $cb->facilities, true) ?: []);
                    return [
                        'id'                => $cb->id,
                        'card_name'         => $cb->card_name,
                        'card_type'         => $cb->card_type,
                        'badge_text'        => $cb->badge_text,
                        'validity'          => $cb->validity,
                        'card_fee'          => $cb->card_fee,
                        'investment_limit'  => $cb->investment_limit,
                        'monthly_profit'    => $cb->monthly_profit,
                        'withdrawal_notice' => $cb->withdrawal_notice,
                        'short_description' => $cb->short_description,
                        'facilities'        => $facilities,
                        'image'             => $cb->image ? url($cb->image) : null,
                    ];
                })->values();
        } catch (\Throwable $e) {}

        // 8. Share Settings (for Guidelines & Shareholder Info)
        try {
            $ss = \App\Models\ShareSetting::first();
            if ($ss) {
                $shareSetting = [
                    'total_shares'             => (int) $ss->total_shares,
                    'price_per_share'          => (float) $ss->price_per_share,
                    'total_share_capital'      => (float) $ss->total_share_capital,
                    'office_expense_per_share' => (float) $ss->office_expense_per_share,
                    'allocated_shares'         => (int) $ss->allocated_shares,
                    'available_shares'         => max(0, (int) $ss->total_shares - (int) $ss->allocated_shares),
                    'registration_fee'         => (float) $ss->registration_fee,
                ];
            }
        } catch (\Throwable $e) {}

        return response()->json([
            'success'             => true,
            'board_members'       => $boardMembers,
            'leadership_messages' => $leadershipMessages,
            'employees'           => $employees,
            'corporate_profile'   => $corporateProfile,
            'activities'          => $activities,
            'sectors'             => $sectors,
            'notices'             => $notices,
            'online_services'     => $onlineServices,
            'share_setting'       => $shareSetting,
        ]);
    }

    /**
     * 12. Strictly Private SuperShop (E-Commerce) Order History for Logged-in User
     */
    public function myShopOrders(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'আপনার সুপার শপ অর্ডার হিস্ট্রি দেখতে লগইন করুন।',
            ], 401);
        }

        try {
            $orders = \App\Models\Shop\ShopOrder::with('items')
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                    if (!empty($user->phone)) {
                        $q->orWhere(function ($sub) use ($user) {
                            $sub->whereNull('user_id')
                                ->where('phone', $user->phone);
                        });
                    }
                })
                ->latest()
                ->get()
                ->map(function ($order) {
                    return [
                        'id'             => $order->id,
                        'order_number'   => $order->order_number,
                        'subtotal'       => (float) $order->subtotal,
                        'shipping_charge'=> (float) $order->shipping_charge,
                        'discount_amount'=> (float) $order->discount_amount,
                        'total_amount'   => (float) $order->total_amount,
                        'payment_method' => $order->payment_method,
                        'payment_status' => $order->payment_status,
                        'order_status'   => $order->order_status,
                        'shipping_address'=> $order->address,
                        'created_at'     => $order->created_at ? $order->created_at->format('d M, Y h:i A') : '-',
                        'month_key'      => $order->created_at ? $order->created_at->format('Y-m') : '',
                        'items'          => $order->items->map(function ($it) {
                            return [
                                'product_name' => $it->product_name ?? 'Product',
                                'quantity'     => (int) ($it->quantity ?? 1),
                                'unit_price'   => (float) ($it->unit_price ?? $it->price ?? 0),
                                'total_price'  => (float) ($it->total_price ?? $it->subtotal ?? 0),
                            ];
                        })->values(),
                    ];
                })->values();

            return response()->json([
                'success'     => true,
                'total_count' => $orders->count(),
                'total_spent' => (float) $orders->sum('total_amount'),
                'orders'      => $orders,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'সুপার শপ অর্ডার হিস্ট্রি লোড করা যায়নি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 13. Strictly Private Month-by-Month Monthly Bazaar History for Logged-in User
     */
    public function monthlyBazaarHistory(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'আপনার মাসিক বাজার হিস্ট্রি দেখতে লগইন করুন।',
            ], 401);
        }

        try {
            $orders = MonthlyBazaarOrder::where('user_id', $user->id)
                ->latest()
                ->get();

            $months = $orders->groupBy(function ($o) {
                return $o->created_at ? $o->created_at->format('Y-m') : 'unknown';
            })->map(function ($group, $monthKey) {
                $first = $group->first();
                $monthLabel = ($first && $first->created_at)
                    ? $first->created_at->format('F Y')
                    : 'অন্যান্য';

                return [
                    'month_key'       => $monthKey,
                    'month_label'     => $monthLabel,
                    'order_count'     => $group->count(),
                    'total_amount'    => (float) $group->sum('total_price'),
                    'advance_paid'    => (float) $group->sum('advance_amount'),
                    'cash_paid'       => (float) $group->sum('collected_cash_by_agent'),
                    'due_amount'      => (float) $group->sum('due_amount'),
                    'orders'          => $group->map(function ($o) {
                        return [
                            'id'                  => $o->id,
                            'package_title'       => $o->package_title,
                            'quantity'            => (int) $o->quantity,
                            'total_price'         => (float) $o->total_price,
                            'advance_amount'      => (float) ($o->advance_amount ?? 0),
                            'collected_cash'      => (float) ($o->collected_cash_by_agent ?? 0),
                            'due_amount'          => (float) ($o->due_amount ?? 0),
                            'agent_point'         => $o->agent_point ?? 'N/A',
                            'payment_method'      => $o->payment_method,
                            'trx_number'          => $o->trx_number,
                            'status'              => $o->status,
                            'agent_status'        => $o->agent_status ?? 'pending',
                            'distribution_status' => $o->distribution_status ?? 'pending',
                            'created_at'          => $o->created_at ? $o->created_at->format('d M, Y') : '-',
                        ];
                    })->values(),
                ];
            })->values();

            return response()->json([
                'success'       => true,
                'total_orders'  => $orders->count(),
                'total_spent'   => (float) $orders->sum('total_price'),
                'total_advance' => (float) $orders->sum('advance_amount'),
                'total_cash'    => (float) $orders->sum('collected_cash_by_agent'),
                'months'        => $months,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'মাসিক বাজার হিস্ট্রি লোড করা যায়নি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 14. Strictly Private User Investments, Dividends, Sector Investors & Withdrawals
     */
    public function myInvestments(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'আপনার বিনিয়োগ ও লভ্যাংশ দেখতে লগইন করুন।',
            ], 401);
        }

        try {
            $investments = UserInvestment::where('user_id', $user->id)
                ->with(['project', 'sector', 'dividends'])
                ->latest()
                ->get();

            $withdrawals = \App\Models\InvestmentWithdrawal::where('user_id', $user->id)
                ->latest()
                ->get();

            // Also include 9-Sector Head Office Investor Ledger records matched by phone/email
            $sectorInvestors = collect();
            if (\Illuminate\Support\Facades\Schema::hasTable('sector_investors')) {
                $sectorInvestors = \App\Models\SectorInvestor::with('payouts')
                    ->where(function ($q) use ($user) {
                        if (!empty($user->phone)) {
                            $q->where('phone', $user->phone);
                        }
                        if (!empty($user->email)) {
                            $q->orWhere('email', $user->email);
                        }
                    })
                    ->latest()
                    ->get();
            }

            $totalInvested = (float) $investments->where('status', 'active')->sum('amount')
                + (float) $sectorInvestors->where('status', 'active')->sum('investment_amount');
            $totalReturns = (float) $investments->sum('return_earned')
                + (float) $sectorInvestors->sum('expected_total_profit');
            $paidDividends = (float) $investments->sum('paid_dividend')
                + (float) $sectorInvestors->sum('total_profit_paid');
            $pendingDividends = (float) $investments->sum('pending_dividend')
                + max(0, (float) $sectorInvestors->sum('expected_total_profit') - (float) $sectorInvestors->sum('total_profit_paid'));

            return response()->json([
                'success' => true,
                'summary' => [
                    'total_invested'    => $totalInvested,
                    'total_returns'     => $totalReturns,
                    'paid_dividends'    => $paidDividends,
                    'pending_dividends' => $pendingDividends,
                ],
                'investments' => $investments->map(function ($inv) {
                    return [
                        'id'               => $inv->id,
                        'investment_code'  => $inv->investment_code,
                        'project_name'     => $inv->project->project_name ?? ($inv->sector->name_bn ?? 'বিনিয়োগ প্রকল্প'),
                        'sector_name'      => $inv->sector->name_bn ?? $inv->sector->name_en ?? '-',
                        'amount'           => (float) $inv->amount,
                        'return_earned'    => (float) $inv->return_earned,
                        'paid_dividend'    => (float) $inv->paid_dividend,
                        'pending_dividend' => (float) $inv->pending_dividend,
                        'investment_date'  => $inv->investment_date ? \Carbon\Carbon::parse($inv->investment_date)->format('d M, Y') : '-',
                        'maturity_date'    => $inv->maturity_date ? \Carbon\Carbon::parse($inv->maturity_date)->format('d M, Y') : '-',
                        'payment_method'   => $inv->payment_method,
                        'transaction_id'   => $inv->transaction_id,
                        'status'           => $inv->status,
                        'admin_notes'      => $inv->admin_notes,
                    ];
                })->values(),
                'sector_investments' => $sectorInvestors->map(function ($si) {
                    return [
                        'id'                       => $si->id,
                        'investor_code'            => $si->investor_code,
                        'sector_name'              => $si->sector_name,
                        'investment_amount'        => (float) $si->investment_amount,
                        'profit_rate'              => (float) $si->profit_rate,
                        'payout_cycle'             => $si->payout_cycle,
                        'duration_years'           => (int) $si->duration_years,
                        'expected_periodic_profit' => (float) $si->expected_periodic_profit,
                        'expected_total_profit'    => (float) $si->expected_total_profit,
                        'total_return_with_profit' => (float) $si->total_return_with_profit,
                        'total_profit_paid'        => (float) $si->total_profit_paid,
                        'start_date'               => $si->start_date ? \Carbon\Carbon::parse($si->start_date)->format('d M, Y') : '-',
                        'maturity_date'            => $si->maturity_date ? \Carbon\Carbon::parse($si->maturity_date)->format('d M, Y') : '-',
                        'status'                   => $si->status,
                        'payouts'                  => $si->payouts->map(function ($p) {
                            return [
                                'amount'         => (float) $p->amount,
                                'payout_date'    => $p->payout_date ? \Carbon\Carbon::parse($p->payout_date)->format('d M, Y') : '-',
                                'payout_period'  => $p->payout_period,
                                'payment_method' => $p->payment_method,
                                'reference_no'   => $p->reference_no,
                            ];
                        })->values(),
                    ];
                })->values(),
                'withdrawals' => $withdrawals->map(function ($w) {
                    return [
                        'id'              => $w->id,
                        'withdrawal_code' => $w->withdrawal_code,
                        'amount'          => (float) $w->amount,
                        'withdrawal_type' => $w->withdrawal_type,
                        'payment_method'  => $w->payment_method,
                        'account_number'  => $w->account_number,
                        'reason'          => $w->reason,
                        'status'          => $w->status,
                        'created_at'      => $w->created_at ? $w->created_at->format('d M, Y') : '-',
                    ];
                })->values(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'বিনিয়োগ তথ্য লোড করা যায়নি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 15. Submit Investment Fund Withdrawal Request
     */
    public function requestInvestmentWithdrawal(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'অনুগ্রহ করে লগইন করুন।'], 401);
        }

        $validator = Validator::make($request->all(), [
            'amount'         => 'required|numeric|min:500',
            'payment_method' => 'required|string|max:100',
            'account_number' => 'required|string|max:100',
            'reason'         => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $code = 'WTH-' . date('Y') . '-' . rand(10000, 99999);

        \App\Models\InvestmentWithdrawal::create([
            'withdrawal_code' => $code,
            'user_id'         => $user->id,
            'amount'          => $request->amount,
            'withdrawal_type' => $request->input('withdrawal_type', 'profit'),
            'payment_method'  => $request->payment_method,
            'account_number'  => $request->account_number,
            'reason'          => $request->reason,
            'status'          => 'pending',
        ]);

        return response()->json([
            'success'         => true,
            'withdrawal_code' => $code,
            'message'         => 'আপনার ফান্ড উত্তোলনের আবেদন সফলভাবে গৃহীত হয়েছে। কোড: ' . $code,
        ]);
    }

    /**
     * 16. Strictly Private Shareholder Profile & Transactions
     */
    public function shareholderProfile(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'শেয়ারহোল্ডার প্রোফাইল দেখতে লগইন করুন।',
            ], 401);
        }

        try {
            $sh = ShareholderProfile::where('user_id', $user->id)->first();
            $ss = \App\Models\ShareSetting::first();

            $shareSetting = $ss ? [
                'total_shares'             => (int) $ss->total_shares,
                'price_per_share'          => (float) $ss->price_per_share,
                'total_share_capital'      => (float) $ss->total_share_capital,
                'office_expense_per_share' => (float) $ss->office_expense_per_share,
                'allocated_shares'         => (int) $ss->allocated_shares,
                'available_shares'         => max(0, (int) $ss->total_shares - (int) $ss->allocated_shares),
                'registration_fee'         => (float) $ss->registration_fee,
            ] : null;

            if (!$sh) {
                return response()->json([
                    'success'       => true,
                    'is_shareholder' => false,
                    'profile'       => null,
                    'transactions'  => [],
                    'share_setting' => $shareSetting,
                    'message'       => 'আপনি এখনো শেয়ারহোল্ডার হিসেবে নিবন্ধিত নন। মেম্বারশিপ কার্ড বা শেয়ারহোল্ডার হিসেবে আবেদন করতে পারেন।',
                ]);
            }

            $transactions = \App\Models\ShareTransaction::where('shareholder_id', $sh->id)
                ->latest()
                ->get()
                ->map(function ($t) {
                    return [
                        'id'                    => $t->id,
                        'transaction_type'      => $t->transaction_type,
                        'shares_count'          => (int) $t->shares_count,
                        'amount'                => (float) $t->amount,
                        'office_expense'        => (float) $t->office_expense,
                        'payment_method'        => $t->payment_method,
                        'transaction_reference' => $t->transaction_reference,
                        'status'                => $t->status,
                        'description'           => $t->description,
                        'created_at'            => $t->created_at ? $t->created_at->format('d M, Y') : '-',
                    ];
                })->values();

            return response()->json([
                'success'        => true,
                'is_shareholder' => true,
                'profile'        => [
                    'id'                         => $sh->id,
                    'shareholder_code'           => $sh->shareholder_code,
                    'shares_count'               => (int) $sh->shares_count,
                    'total_investment'           => (float) $sh->total_investment,
                    'office_expense_paid'        => (float) $sh->office_expense_paid,
                    'registration_fee_paid'      => (float) $sh->registration_fee_paid,
                    'total_dividend_earned'      => (float) $sh->total_dividend_earned,
                    'total_dividend_withdrawn'   => (float) $sh->total_dividend_withdrawn,
                    'available_dividend_balance' => (float) $sh->available_dividend_balance,
                    'nominee_name'               => $sh->nominee_name,
                    'nominee_phone'              => $sh->nominee_phone,
                    'nominee_relation'           => $sh->nominee_relation,
                    'nid_number'                 => $sh->nid_number,
                    'status'                     => $sh->status,
                    'joined_at'                  => $sh->created_at ? $sh->created_at->format('d M, Y') : '-',
                ],
                'transactions'  => $transactions,
                'share_setting' => $shareSetting,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'শেয়ারহোল্ডার তথ্য লোড করা যায়নি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 17. Strictly Private Partnership Profile
     */
    public function myPartnerships(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'পার্টনারশিপ প্রোফাইল দেখতে লগইন করুন।',
            ], 401);
        }

        try {
            $partnerships = Partnership::where('user_id', $user->id)
                ->latest()
                ->get()
                ->map(function ($p) {
                    return [
                        'id'                      => $p->id,
                        'partner_code'            => $p->partner_code,
                        'partner_name'            => $p->partner_name,
                        'business_name'           => $p->business_name,
                        'partnership_type'        => $p->partnership_type,
                        'contract_number'         => $p->contract_number,
                        'agreement_file'          => $p->agreement_file ? url($p->agreement_file) : null,
                        'capital_contribution'    => (float) $p->capital_contribution,
                        'profit_share_percentage' => (float) $p->profit_share_percentage,
                        'total_profit_shared'     => (float) $p->total_profit_shared,
                        'start_date'              => $p->start_date ? \Carbon\Carbon::parse($p->start_date)->format('d M, Y') : '-',
                        'end_date'                => $p->end_date ? \Carbon\Carbon::parse($p->end_date)->format('d M, Y') : '-',
                        'status'                  => $p->status,
                        'terms_and_conditions'    => $p->terms_and_conditions,
                    ];
                })->values();

            return response()->json([
                'success'      => true,
                'partnerships' => $partnerships,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'পার্টনারশিপ তথ্য লোড করা যায়নি: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 18. Grievances: List My Grievances, Submit New Grievance, Track by Token
     */
    public function myGrievances(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'লগইন করুন।'], 401);
        }

        $grievances = Grievance::where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (!empty($user->phone)) {
                    $q->orWhere('phone', $user->phone);
                }
            })
            ->latest()
            ->get()
            ->map(function ($g) {
                return [
                    'id'             => $g->id,
                    'tracking_code'  => $g->tracking_code,
                    'name'           => $g->name,
                    'phone'          => $g->phone,
                    'type'           => $g->type,
                    'category'       => $g->category,
                    'subject'        => $g->subject,
                    'description'    => $g->description,
                    'status'         => $g->status,
                    'admin_response' => $g->admin_response,
                    'resolved_at'    => $g->resolved_at ? \Carbon\Carbon::parse($g->resolved_at)->format('d M, Y') : null,
                    'created_at'     => $g->created_at ? $g->created_at->format('d M, Y h:i A') : '-',
                ];
            })->values();

        return response()->json([
            'success'    => true,
            'grievances' => $grievances,
        ]);
    }

    public function submitGrievance(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'phone'       => 'required|string|max:25',
            'type'        => 'required|string|max:50',
            'category'    => 'required|string|max:100',
            'subject'     => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $trackingCode = 'GRV-' . strtoupper(Str::random(6)) . '-' . rand(100, 999);

        $grievance = Grievance::create([
            'tracking_code' => $trackingCode,
            'user_id'       => $user?->id,
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email ?? $user?->email,
            'type'          => $request->type,
            'category'      => $request->category,
            'subject'       => $request->subject,
            'description'   => $request->description,
            'status'        => 'pending',
        ]);

        return response()->json([
            'success'       => true,
            'tracking_code' => $trackingCode,
            'message'       => 'আপনার অভিযোগ/মতামত সফলভাবে নথিভুক্ত হয়েছে! ট্র্যাকিং কোড: ' . $trackingCode,
            'grievance'     => [
                'id'            => $grievance->id,
                'tracking_code' => $grievance->tracking_code,
                'subject'       => $grievance->subject,
                'status'        => $grievance->status,
                'created_at'    => $grievance->created_at->format('d M, Y h:i A'),
            ],
        ]);
    }

    public function trackGrievance(Request $request)
    {
        $code = trim((string) $request->query('code', ''));
        if ($code === '') {
            return response()->json([
                'success' => false,
                'message' => 'অনুগ্রহ করে ট্র্যাকিং কোড দিন (যেমন: GRV-XXXXXX-123)।',
            ], 422);
        }

        $g = Grievance::where('tracking_code', $code)->first();
        if (!$g) {
            return response()->json([
                'success' => false,
                'message' => 'এই ট্র্যাকিং কোডে কোনো অভিযোগ পাওয়া যায়নি। কোডটি পুনরায় যাচাই করুন।',
            ], 404);
        }

        return response()->json([
            'success'   => true,
            'grievance' => [
                'id'             => $g->id,
                'tracking_code'  => $g->tracking_code,
                'name'           => $g->name,
                'phone'          => $g->phone,
                'type'           => $g->type,
                'category'       => $g->category,
                'subject'        => $g->subject,
                'description'    => $g->description,
                'status'         => $g->status,
                'admin_response' => $g->admin_response,
                'resolved_at'    => $g->resolved_at ? \Carbon\Carbon::parse($g->resolved_at)->format('d M, Y h:i A') : null,
                'created_at'     => $g->created_at ? $g->created_at->format('d M, Y h:i A') : '-',
            ],
        ]);
    }

    /**
     * 19. Member Community Forum (List Posts, Create Post, Add Comment)
     */
    public function communityPosts(Request $request)
    {
        try {
            $category = $request->query('category', 'all');
            $query = CommunityPost::with(['user', 'comments.user'])
                ->where('status', 'approved')
                ->orderBy('is_pinned', 'desc')
                ->latest();

            if ($category && $category !== 'all') {
                $query->where('category', $category);
            }

            $posts = $query->take(50)->get()->map(function ($post) {
                return [
                    'id'             => $post->id,
                    'title'          => $post->title,
                    'category'       => $post->category,
                    'content'        => $post->content,
                    'image'          => $post->image ? url($post->image) : null,
                    'likes_count'    => (int) ($post->likes_count ?? 0),
                    'comments_count' => (int) ($post->comments_count ?? $post->comments->count()),
                    'is_pinned'      => (bool) $post->is_pinned,
                    'author_name'    => $post->user->name ?? 'সদস্য',
                    'author_avatar'  => !empty($post->user->avatar) ? url($post->user->avatar) : null,
                    'created_at'     => $post->created_at ? $post->created_at->format('d M, Y h:i A') : '-',
                    'comments'       => $post->comments->where('is_approved', true)->map(function ($c) {
                        return [
                            'id'          => $c->id,
                            'author_name' => $c->user->name ?? 'সদস্য',
                            'comment'     => $c->comment,
                            'created_at'  => $c->created_at ? $c->created_at->format('d M, Y h:i A') : '-',
                        ];
                    })->values(),
                ];
            })->values();

            return response()->json([
                'success' => true,
                'posts'   => $posts,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'কমিউনিটি ফোরাম লোড করা যায়নি: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeCommunityPost(Request $request)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'ফোরামে পোস্ট করতে অনুগ্রহ করে লগইন করুন।',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $post = CommunityPost::create([
            'user_id'  => $user->id,
            'title'    => $request->title,
            'category' => $request->category,
            'content'  => $request->content,
            'status'   => 'approved',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'আপনার পোস্টটি সফলভাবে ফোরামে প্রকাশিত হয়েছে।',
            'post_id' => $post->id,
        ]);
    }

    public function storeCommunityComment(Request $request, $postId)
    {
        $user = $this->resolveStrictlyAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'মন্তব্য করতে অনুগ্রহ করে লগইন করুন।',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $post = CommunityPost::find($postId);
        if (!$post) {
            return response()->json(['success' => false, 'message' => 'পোস্ট পাওয়া যায়নি।'], 404);
        }

        \App\Models\CommunityComment::create([
            'post_id'     => $post->id,
            'user_id'     => $user->id,
            'comment'     => $request->comment,
            'is_approved' => true,
        ]);

        $post->increment('comments_count');

        return response()->json([
            'success' => true,
            'message' => 'আপনার মন্তব্য যুক্ত হয়েছে।',
        ]);
    }
}
