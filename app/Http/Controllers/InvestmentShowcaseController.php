<?php

namespace App\Http\Controllers;

use App\Models\BusinessApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvestmentShowcaseController extends Controller
{
    /**
     * Exact 9 Investment Sectors matching Jamuna Stock Showcase design.
     */
    public static function getNineSectors(): array
    {
        $coverImg = asset('upload/blogs/blog_sample_1.jpg');
        $img2 = asset('upload/blogs/blog_sample_2.jpg');
        $img3 = asset('upload/blogs/blog_sample_3.jpg');
        $img4 = asset('upload/blogs/blog_sample_4.jpg');
        $img5 = asset('upload/blogs/blog_sample_5.jpg');
        $img6 = asset('upload/blogs/blog_sample_6.jpg');

        return [
            [
                'no' => '01',
                'slug' => 'consumer-goods',
                'icon' => 'fa-shopping-basket',
                'name_en' => 'Consumer Goods (FMCG)',
                'name_bn' => 'ভোগ্যপণ্য ও দৈনন্দিন পণ্য ব্যবসা (FMCG)',
                'short_desc' => 'দৈনন্দিন নিত্যপ্রয়োজনীয় পণ্য ও এফএমসিজি পণ্যের বৃহৎ ডিস্ট্রিবিউশন ও রিটেইল চেইন নেটওয়ার্ক। নগদ ঘূর্ণায়মান পুঁজিতে নিয়মিত ক্যাশ ফ্লো।',
                'overview' => 'দৈনন্দিন নিত্যপ্রয়োজনীয় পণ্য ও এফএমসিজি পণ্যের বৃহৎ ডিস্ট্রিবিউশন ও রিটেইল চেইন নেটওয়ার্ক। নগদ ঘূর্ণায়মান পুঁজিতে নিয়মিত ক্যাশ ফ্লো ও নির্ভরযোগ্য মুনাফা।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $coverImg,
                'benefits' => [
                    'নিত্যপ্রয়োজনীয় পণ্যের সার্বক্ষণিক বাজার চাহিদা',
                    'স্বল্পমেয়াদে দ্রুত ঘূর্ণায়মান বাণিজ্যিক ক্যাশ ফ্লো',
                    'মাসিক বা ত্রৈমাসিক ভিত্তিতে মুনাফা উত্তোলনের সুযোগ',
                ],
                'profit_policy' => 'বাস্তব উৎপাদন, বাজার বিক্রয় এবং অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী নিয়মিত লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '02',
                'slug' => 'housing-real-estate',
                'icon' => 'fa-building',
                'name_en' => 'Housing / Real Estate',
                'name_bn' => 'আবাসন ও রিয়েল এস্টেট বিনিয়োগ',
                'short_desc' => 'আধুনিক বহুতল বাণিজ্যিক ও আবাসিক ভবন নির্মাণ প্রকল্প। দীর্ঘমেয়াদে সর্বোচ্চ মূলধন বৃদ্ধি ও নিশ্চিত সম্পত্তি।',
                'overview' => 'আধুনিক বহুতল বাণিজ্যিক ও আবাসিক ভবন নির্মাণ ও ডেভেলপমেন্ট প্রকল্প। যাচাইকৃত জমিতে নিরাপদ ও লাভজনক রিয়েল এস্টেট অংশীদারিত্ব।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img3,
                'benefits' => [
                    '১০০% নিষ্কণ্টক ও আইনি যাচাইকৃত জমি ও প্রকল্প',
                    'দীর্ঘমেয়াদে উচ্চ সম্পদ মূল্য বৃদ্ধি (Capital Appreciation)',
                    'স্ট্যাম্প ডিড ও স্বচ্ছ হিসাব বিবরণী সুবিধা',
                ],
                'profit_policy' => 'প্রকল্প বিক্রয় ও অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী লভ্যাংশ ও মূলধন বণ্টন করা হয়।',
            ],
            [
                'no' => '03',
                'slug' => 'fisheries',
                'icon' => 'fa-tint',
                'name_en' => 'Fisheries & Aquaculture',
                'name_bn' => 'মৎস্য খামার ও মাছ চাষ',
                'short_desc' => 'বায়োফ্লক, আরএএস ও আধুনিক জলাশয়ে বাণিজ্যিক তেলাপিয়া, পাঙ্গাস, শিং ও পাবদা মাছের উন্নত চাষাবাদ ও পাইকারি সরবরাহ।',
                'overview' => 'আধুনিক জলাশয়, পুকুর ও বায়োফ্লক পদ্ধতিতে বাণিজ্যিক মাছ চাষ এবং দেশব্যাপী পাইকারি বাজারজাতকরণ প্রকল্প।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img2,
                'benefits' => [
                    'অভিজ্ঞ মৎস্য বিশেষজ্ঞের তত্ত্বাবধানে আধুনিক খামার পরিচালনা',
                    'সারা বছর মাছের স্থিতিশীল বাজার চাহিদা',
                    'নিয়মিত হারভেস্ট ও স্বচ্ছ বিক্রয় হিসাব',
                ],
                'profit_policy' => 'প্রতিটি হারভেস্ট ও অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '04',
                'slug' => 'livestock-farming',
                'icon' => 'fa-paw',
                'name_en' => 'Livestock Farming',
                'name_bn' => 'গবাদিপশু ও পশুপালন খামার',
                'short_desc' => 'কোরবানি ও নিয়মিত বাজারের জন্য উন্নত জাতের গরু মোটাতাজাকরণ, ডেইরি দুধ উৎপাদন ও ছাগল খামার ব্যবস্থাপনা।',
                'overview' => 'উন্নত জাতের গরু মোটাতাজাকরণ (১০০ দিনের বিশেষ প্রোগ্রাম), ডেইরি ফার্মিং ও স্বাস্থ্যসম্মত দুধ ও মাংস উৎপাদন প্রকল্প।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img4,
                'benefits' => [
                    'আধুনিক ভেটেরিনারি কেয়ার ও সুষম গোখাদ্য ব্যবস্থাপনা',
                    'কোরবানি ও নিয়মিত মাংস-দুধ বাজারে নিশ্চিত বিক্রি',
                    'সরাসরি খামার পরিদর্শনের সুযোগ',
                ],
                'profit_policy' => 'খামারের প্রকৃত বিক্রয় ও অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '05',
                'slug' => 'farmhouse',
                'icon' => 'fa-home',
                'name_en' => 'Farmhouse Projects',
                'name_bn' => 'খামারবাড়ি ও সংশ্লিষ্ট প্রকল্প',
                'short_desc' => 'প্রাকৃতিক পরিবেশে আধুনিক খামারবাড়ি, ফসল বাগান, মৎস্য চাষ ও ইকো-ট্যুরিজম কেন্দ্রিক বহুমুখী কৃষি উদ্যোগ।',
                'overview' => 'প্রাকৃতিক পরিবেশে সমন্বিত আধুনিক খামারবাড়ি — যেখানে ফসল উৎপাদন, ফলের বাগান, মৎস্য চাষ ও অবকাশযাপন একসাথে পরিচালিত হয়।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img5,
                'benefits' => [
                    'জমি ও কৃষি উৎপাদন — দ্বৈত আয়ের সুযোগ',
                    'পরিবারের জন্য স্বাস্থ্যকর ও প্রাকৃতিক পরিবেশ',
                    'দীর্ঘমেয়াদি সম্পদ ও স্থায়ী ক্যাশ ফ্লো',
                ],
                'profit_policy' => 'খামারবাড়ির কৃষি আয় ও অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '06',
                'slug' => 'plot-buying-selling',
                'icon' => 'fa-map-marker',
                'name_en' => 'Plot Buying & Selling',
                'name_bn' => 'জমি ক্রয়, বিক্রয় ও Land Trading',
                'short_desc' => 'দ্রুত বর্ধনশীল উপশহর ও আবাসিক এলাকায় সম্ভাবনাময় বাণিজ্যিক ও আবাসিক প্লট ক্রয়, উন্নয়ন ও লাভজনক বিক্রয়।',
                'overview' => 'ঢাকা ও পার্শ্ববর্তী সম্ভাবনাময় এলাকায় নিষ্কণ্টক জমি ও প্লট ক্রয়, উন্নয়ন এবং লাভজনক পুনঃবিক্রয় ট্রেডিং প্রজেক্ট।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img6,
                'benefits' => [
                    'দাগ, খতিয়ান ও মিউটেশন ১০০% যাচাইকৃত জমি',
                    'সুরক্ষিত মূলধন ও উচ্চ বাজার প্রবৃদ্ধি',
                    'কিস্তি ও যৌথ শেয়ার বিনিয়োগের সুবিধা',
                ],
                'profit_policy' => 'প্লট বিক্রয় ও নিরীক্ষিত হিসাব অনুযায়ী চুক্তিমোতাবেক লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '07',
                'slug' => 'resort',
                'icon' => 'fa-tree',
                'name_en' => 'Resort & Eco-Tourism',
                'name_bn' => 'রিসোর্ট ও পর্যটন বিনিয়োগ',
                'short_desc' => 'বালুচরী ও প্রাকৃতিক মনোরম পরিবেশে ইকো-রিসোর্ট, কটেজ, সুইমিং পুল ও স্বাস্থ্যকর বিনোদন কেন্দ্র।',
                'overview' => 'প্রাকৃতিক সৌন্দর্যমণ্ডিত এলাকায় আধুনিক ইকো-রিসোর্ট, কটেজ ও পারিবারিক বিনোদন কেন্দ্র স্থাপন ও পরিচালনা প্রকল্প।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img3,
                'benefits' => [
                    'দ্রুত বর্ধনশীল পর্যটন ও হসপিটালিটি খাতে বিনিয়োগ',
                    'বিনিয়োগকারীদের জন্য বিশেষ রিসোর্ট ডিসকাউন্ট ও স্টে সুবিধা',
                    'নিয়মিত রুম বুকিং ও ইভেন্ট থেকে স্থায়ী আয়',
                ],
                'profit_policy' => 'রিসোর্টের নিরীক্ষিত আয়-ব্যয় হিসাব অনুযায়ী চুক্তিমোতাবেক লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '08',
                'slug' => 'priority-based-investment',
                'icon' => 'fa-star',
                'name_en' => 'Priority-Based Investment',
                'name_bn' => 'বিশেষ অগ্রাধিকারভিত্তিক বিনিয়োগ',
                'short_desc' => 'মৌসুমি ফসল সংরক্ষণ, আলু-পেঁয়াজ-আদা কোল্ড স্টোরেজ রিজার্ভ ও দ্রুত মূলধন আবর্তন ট্রেডিং প্রোগ্রাম।',
                'overview' => 'মৌসুমি ফসল সংগ্রহ ও কোল্ড স্টোরেজে সংরক্ষণ করে অফ-সিজনে উচ্চ মূল্যে বাজারজাতকরণ এবং দ্রুত মূলধন আবর্তনভিত্তিক অগ্রাধিকার বিনিয়োগ।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img1 = $coverImg,
                'benefits' => [
                    'মৌসুমি ফসলের চাহিদা ও দামের ব্যবধানে উচ্চ মুনাফা',
                    'আধুনিক কোল্ড স্টোরেজ ও গুদামজাতকরণ নিরাপত্তা',
                    'স্বল্প ও মধ্যম মেয়াদে দ্রুত ক্যাশ রোটেশন',
                ],
                'profit_policy' => 'মৌসুমি ট্রেডিং ও অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী লভ্যাংশ বণ্টন করা হয়।',
            ],
            [
                'no' => '09',
                'slug' => 'import-export',
                'icon' => 'fa-ship',
                'name_en' => 'Import & Export',
                'name_bn' => 'আমদানি ও রপ্তানিভিত্তিক ব্যবসা',
                'short_desc' => 'কৃষিযন্ত্রপাতি, উন্নত সংকর বীজ আমদানি এবং আন্তর্জাতিক বাজারে প্রক্রিয়াজাত মশলা, শুঁটকি ও সুগন্ধি চাল রপ্তানি।',
                'overview' => 'উন্নত কৃষি যন্ত্রপাতি ও হাইব্রিড বীজ আমদানি এবং আন্তর্জাতিক বাজারে বাংলাদেশের সুগন্ধি চাল, মশলা ও প্রক্রিয়াজাত খাদ্য রপ্তানি বাণিজ্য।',
                'range' => '১–৫০ লাখ টাকা',
                'duration' => '১ থেকে ১০ বছর',
                'image' => $img2,
                'benefits' => [
                    'আন্তর্জাতিক এলসি ও বৈধ বাণিজ্যিক চ্যানেলে পরিচালনা',
                    'বৈদেশিক মুদ্রায় উচ্চ মুনাফার সম্ভাবনা',
                    'অভিজ্ঞ এক্সপোর্ট-ইমপোর্ট ম্যানেজমেন্ট টিম',
                ],
                'profit_policy' => 'প্রতিটি শিপমেন্ট ও অডিট রিপোর্টের ভিত্তিতে চুক্তি অনুযায়ী লভ্যাংশ বণ্টন করা হয়।',
            ],
        ];
    }

    public static function getInvestmentPlans(): array
    {
        return [
            [
                'id' => '1y',
                'badge' => '১ বছর মেয়াদি স্কিম',
                'title' => '১ বছর মেয়াদি বার্ষিক স্কিম',
                'rate' => '12.00%',
                'frequency' => 'Yearly',
                'desc' => '১ বছর মেয়াদান্তে আসল ফেরত সহ বার্ষিক ১২% হারে সম্ভাব্য মুনাফা।',
                'min_capital' => '৳100,000',
            ],
            [
                'id' => '3y',
                'badge' => '৩ বছর মেয়াদি স্কিম',
                'title' => '৩ বছর মেয়াদি মাসিক লভ্যাংশ স্কিম',
                'rate' => '14.00%',
                'frequency' => 'Monthly',
                'desc' => '৩ বছর মেয়াদে প্রতি মাসে নিয়মিত মুনাফা গ্রহণ এবং ৩ বছর শেষে আসল ফেরত।',
                'min_capital' => '৳100,000',
            ],
            [
                'id' => '5y',
                'badge' => '৫ বছর মেয়াদি স্কিম',
                'title' => '৫ বছর মেয়াদি গ্রোথ স্কিম',
                'rate' => '16.00%',
                'frequency' => 'Yearly / Growth',
                'desc' => '৫ বছর মেয়াদে উচ্চ প্রবৃদ্ধি এবং বার্ষিক অডিটভিত্তিক লভ্যাংশ।',
                'min_capital' => '৳100,000',
            ],
            [
                'id' => '10y',
                'badge' => '১০ বছর মেয়াদি স্কিম',
                'title' => '১০ বছর মেয়াদি মেগা টার্ম স্কিম',
                'rate' => '18.00%',
                'frequency' => 'Maturity Bonus',
                'desc' => '১০ বছর দীর্ঘমেয়াদে সর্বোচ্চ মূলধন বৃদ্ধি ও মেগা ম্যাচুরিটি বোনাস।',
                'min_capital' => '৳100,000',
            ],
        ];
    }

    /**
     * Web Page: GET /investments/showcase (9 Profitable Investment Sectors)
     */
    public function showcase(Request $request)
    {
        $sectors = self::getNineSectors();
        $plans = self::getInvestmentPlans();
        return view('frontend.investments_showcase', compact('sectors', 'plans'));
    }

    /**
     * Web Page: GET /investments/sector/{slug} (Single Sector Details + Plans + Inquiry Form)
     */
    public function sectorDetail(string $slug)
    {
        $sectors = self::getNineSectors();
        $sector = collect($sectors)->firstWhere('slug', $slug);
        if (!$sector) {
            abort(404);
        }
        $plans = self::getInvestmentPlans();
        return view('frontend.investment_sector_detail', compact('sector', 'plans', 'sectors'));
    }

    /**
     * Resolve a sector slug from an explicit slug or sector_name string.
     */
    public static function resolveSectorSlug(?string $slug, ?string $sectorName): ?string
    {
        $sectors = self::getNineSectors();
        if ($slug) {
            foreach ($sectors as $s) {
                if (strtolower($s['slug']) === strtolower(trim($slug))) {
                    return $s['slug'];
                }
            }
        }
        if ($sectorName) {
            $needle = mb_strtolower($sectorName);
            foreach ($sectors as $s) {
                if (
                    str_contains($needle, mb_strtolower($s['slug'])) ||
                    str_contains($needle, mb_strtolower($s['name_en'])) ||
                    str_contains($needle, mb_strtolower($s['name_bn']))
                ) {
                    return $s['slug'];
                }
            }
        }
        return null;
    }

    /**
     * Web POST: POST /investments/inquiry
     */
    public function submitInquiry(Request $request)
    {
        $request->validate([
            'sector_slug' => 'nullable|string|max:100',
            'sector_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'proposed_amount' => 'required|numeric|min:10000',
            'duration_years' => 'nullable|string|max:50',
            'preferred_plan' => 'nullable|string|max:150',
            'message' => 'nullable|string|max:1000',
        ]);

        $sectorSlug = self::resolveSectorSlug($request->sector_slug, $request->sector_name);
        $formattedAmount = '৳' . number_format((float) $request->proposed_amount, 0);
        $remarksParts = array_filter([
            "Sector: {$request->sector_name}",
            $request->duration_years ? "Tenure: {$request->duration_years}" : null,
            $request->preferred_plan ? "Plan: {$request->preferred_plan}" : null,
            $request->message ? "Message: {$request->message}" : null,
        ]);

        BusinessApplication::create([
            'type' => 'investor',
            'sector_slug' => $sectorSlug,
            'sector_name' => trim($request->sector_name),
            'name' => trim($request->name),
            'phone' => trim($request->phone),
            'email' => $request->email,
            'address' => $request->address ?: 'N/A',
            'amount' => $formattedAmount,
            'duration_years' => $request->duration_years,
            'preferred_plan' => $request->preferred_plan,
            'source_info' => 'Website (9 Sectors)',
            'source_platform' => 'website',
            'remarks' => implode(' | ', $remarksParts),
            'status' => 'pending',
        ]);

        return back()->with('success', 'আপনার বিনিয়োগ আগ্রহ আবেদনটি সফলভাবে জমা হয়েছে! আমাদের ইনভেস্টর রিলেশনস টিম শীঘ্রই যোগাযোগ করবে।');
    }

    /**
     * REST API: GET /api/investments/9-sectors
     */
    public function apiNineSectors()
    {
        return response()->json([
            'success' => true,
            'total' => 9,
            'sectors' => self::getNineSectors(),
            'plans' => self::getInvestmentPlans(),
        ]);
    }

    /**
     * REST API: POST /api/investments/inquiry
     */
    public function apiSubmitInquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sector_slug' => 'nullable|string|max:100',
            'sector_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'proposed_amount' => 'required|numeric|min:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $sectorSlug = self::resolveSectorSlug($request->sector_slug, $request->sector_name);
        $formattedAmount = '৳' . number_format((float) $request->proposed_amount, 0);
        $platform = $request->input('source_platform', 'app');
        $remarksParts = array_filter([
            "Sector: {$request->sector_name}",
            $request->duration_years ? "Tenure: {$request->duration_years}" : null,
            $request->preferred_plan ? "Plan: {$request->preferred_plan}" : null,
            $request->message ? "Message: {$request->message}" : null,
        ]);

        $app = BusinessApplication::create([
            'type' => 'investor',
            'sector_slug' => $sectorSlug,
            'sector_name' => trim($request->sector_name),
            'name' => trim($request->name),
            'phone' => trim($request->phone),
            'email' => $request->email,
            'address' => $request->address ?: 'N/A',
            'amount' => $formattedAmount,
            'duration_years' => $request->duration_years,
            'preferred_plan' => $request->preferred_plan,
            'source_info' => $platform === 'app' ? 'Mobile App (9 Sectors)' : 'Website (9 Sectors)',
            'source_platform' => $platform,
            'remarks' => implode(' | ', $remarksParts),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'আপনার বিনিয়োগ আগ্রহ আবেদনটি সফলভাবে জমা হয়েছে! আমাদের টিম শীঘ্রই যোগাযোগ করবে।',
            'application_id' => $app->id,
        ], 201);
    }
}
