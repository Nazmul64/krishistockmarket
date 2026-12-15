@extends('layouts.frontend.app')

@section('content')
<div class="invd-page">
    <!-- Top Sector Header -->
    <section class="invd-hero">
        <div class="container">
            <a href="{{ route('investments.showcase') }}" class="invd-back-link">
                <i class="fa fa-arrow-left"></i> সকল ৯টি ইনভেস্টমেন্ট সেক্টর
            </a>
            <div class="invd-hero-row">
                <div>
                    <span class="invd-no-badge">SECTOR {{ $sector['no'] }}</span>
                    <h1 class="invd-title">{{ $sector['name_bn'] }}</h1>
                    <div class="invd-en">{{ $sector['name_en'] }} • বিনিয়োগ রেঞ্জ: {{ $sector['range'] }} • মেয়াদকাল: {{ $sector['duration'] }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Content (Matching Screenshot 4) -->
    <section class="invd-main">
        <div class="container">
            @if(session('success'))
                <div class="invd-alert-success">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="invd-alert-error">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            <div class="invd-layout">
                <!-- Left Column: Overview + Benefits + Profit Policy + Investment Plans -->
                <div class="invd-left">
                    <div class="invd-card">
                        <h2 class="invd-card-h2">
                            <i class="fa fa-info-circle"></i> প্রকল্প সারসংক্ষেপ ও পরিচিতি
                        </h2>
                        <p class="invd-overview">{{ $sector['overview'] }}</p>

                        <h4 class="invd-sub-h4">প্রধান সুবিধাসমূহ:</h4>
                        <ul class="invd-benefits">
                            @foreach($sector['benefits'] as $b)
                                <li><i class="fa fa-check-circle"></i> <span>{{ $b }}</span></li>
                            @endforeach
                        </ul>

                        <div class="invd-policy-box">
                            <div class="invd-policy-title">
                                <i class="fa fa-balance-scale"></i> লাভ বণ্টন নীতিমালা (Profit Policy):
                            </div>
                            <p class="invd-policy-text">{{ $sector['profit_policy'] }}</p>
                        </div>
                    </div>

                    <!-- Available Investment Plans -->
                    <div class="invd-plans-wrap">
                        <h3 class="invd-plans-heading">
                            <i class="fa fa-cubes"></i> উপলব্ধ বিনিয়োগ স্কিমসমূহ (Investment Plans)
                        </h3>
                        <div class="invd-plans-grid">
                            @foreach($plans as $plan)
                                <div class="invd-plan-card">
                                    <span class="invd-plan-pill">{{ $plan['badge'] }}</span>
                                    <h4 class="invd-plan-title">{{ $plan['title'] }}</h4>
                                    <div class="invd-plan-rate">{{ $plan['rate'] }}</div>
                                    <div class="invd-plan-freq">মুনাফা প্রাপ্তি: {{ $plan['frequency'] }}</div>
                                    <p class="invd-plan-desc">{{ $plan['desc'] }}</p>
                                    <div class="invd-plan-min">সর্বনিম্ন মূলধন: <strong>{{ $plan['min_capital'] }}</strong></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sticky Investment Inquiry Form -->
                <div class="invd-right">
                    <div class="invd-form-card">
                        <div class="text-center mb-3">
                            <span class="invd-inq-badge">INVESTMENT INQUIRY</span>
                            <h3 class="invd-form-title">বিনিয়োগের আগ্রহ প্রকাশ</h3>
                            <p class="invd-form-sub">ফর্মটি পূরণ করে জমা দিন। কোনো অগ্রিম পেমেন্টের প্রয়োজন নেই।</p>
                        </div>

                        <form action="{{ route('investments.inquiry.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="sector_slug" value="{{ $sector['slug'] }}">
                            <input type="hidden" name="sector_name" value="{{ $sector['name_bn'] }} ({{ $sector['name_en'] }})">

                            <div class="invd-field">
                                <label>আপনার পূর্ণ নাম <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="উদাঃ মোঃ রহিম আহমেদ" required>
                            </div>

                            <div class="invd-field">
                                <label>মোবাইল নম্বর <span class="text-danger">*</span></label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="017XXXXXXXX" required>
                            </div>

                            <div class="invd-field">
                                <label>ইমেইল এড্রেস (Optional)</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="yourname@gmail.com">
                            </div>

                            <div class="invd-field">
                                <label>বর্তমান ঠিকানা</label>
                                <input type="text" name="address" value="{{ old('address') }}" placeholder="উদাঃ ধানমন্ডি, ঢাকা">
                            </div>

                            <div class="invd-field-row">
                                <div class="invd-field">
                                    <label>প্রস্তাবিত বিনিয়োগ (BDT) <span class="text-danger">*</span></label>
                                    <input type="number" name="proposed_amount" value="{{ old('proposed_amount', 500000) }}" min="10000" placeholder="উদাঃ 500000" required>
                                </div>
                                <div class="invd-field">
                                    <label>মেয়াদ (বছর)</label>
                                    <select name="duration_years">
                                        <option value="১ বছর">১ বছর</option>
                                        <option value="৩ বছর" selected>৩ বছর</option>
                                        <option value="৫ বছর">৫ বছর</option>
                                        <option value="১০ বছর">১০ বছর</option>
                                    </select>
                                </div>
                            </div>

                            <div class="invd-field">
                                <label>পছন্দনীয় প্ল্যান</label>
                                <select name="preferred_plan">
                                    <option value="">-- যেকোনো স্কিম --</option>
                                    @foreach($plans as $p)
                                        <option value="{{ $p['title'] }}">{{ $p['title'] }} ({{ $p['rate'] }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="invd-field">
                                <label>কোনো বিশেষ প্রশ্ন বা মন্তব্য থাকলে লিখুন</label>
                                <textarea name="message" rows="3" placeholder="আপনার বক্তব্য লিখুন...">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="invd-submit-btn">
                                <i class="fa fa-check-circle"></i> আবেদন জমা দিন (Submit Inquiry)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .invd-page { background: #f4f7f9; min-height: 75vh; }
    .invd-hero {
        background: linear-gradient(135deg, #0b4a3e 0%, #004d53 60%, #10201b 100%);
        color: #ffffff;
        padding: 34px 0 32px;
        border-bottom: 4px solid #b49b28;
    }
    .invd-back-link {
        display: inline-flex; align-items: center; gap: 6px;
        color: #fde68a !important; font-size: 13px; font-weight: 700;
        text-decoration: none !important; margin-bottom: 12px;
    }
    .invd-no-badge {
        display: inline-block; background: #facc15; color: #0f172a;
        font-size: 11.5px; font-weight: 800; padding: 3px 10px; border-radius: 6px; margin-bottom: 8px;
    }
    .invd-title { font-size: 30px; font-weight: 800; color: #ffffff !important; margin: 0 0 6px; }
    .invd-en { color: #cbd5e1; font-size: 14px; }

    .invd-main { padding: 36px 0 60px; }
    .invd-alert-success {
        background: #dcfce7; border: 1px solid #86efac; color: #166534;
        padding: 14px 18px; border-radius: 10px; font-weight: 700; margin-bottom: 20px;
    }
    .invd-alert-error {
        background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b;
        padding: 14px 18px; border-radius: 10px; font-weight: 700; margin-bottom: 20px;
    }
    .invd-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.95fr);
        gap: 28px;
        align-items: start;
    }
    .invd-card {
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
        padding: 26px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04); margin-bottom: 26px;
    }
    .invd-card-h2 { font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 14px; display: flex; align-items: center; gap: 8px; }
    .invd-card-h2 i { color: #16a34a; }
    .invd-overview { font-size: 15px; color: #334155; line-height: 1.75; margin: 0 0 20px; }
    .invd-sub-h4 { font-size: 15.5px; font-weight: 800; color: #0f172a; margin: 0 0 10px; }
    .invd-benefits { list-style: none; padding: 0; margin: 0 0 22px; display: flex; flex-direction: column; gap: 8px; }
    .invd-benefits li { display: flex; align-items: flex-start; gap: 8px; font-size: 14px; color: #334155; }
    .invd-benefits i { color: #16a34a; margin-top: 3px; }
    .invd-policy-box {
        background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;
    }
    .invd-policy-title { font-weight: 800; color: #0f172a; font-size: 14px; margin-bottom: 5px; }
    .invd-policy-title i { color: #16a34a; margin-right: 4px; }
    .invd-policy-text { margin: 0; font-size: 13px; color: #475569; line-height: 1.6; }

    .invd-plans-heading { font-size: 19px; font-weight: 800; color: #0f172a; margin: 0 0 16px; display: flex; align-items: center; gap: 8px; }
    .invd-plans-heading i { color: #0284c7; }
    .invd-plans-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .invd-plan-card {
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04); display: flex; flex-direction: column;
    }
    .invd-plan-pill {
        align-self: flex-start; background: #0f5132; color: #ffffff;
        font-size: 11.5px; font-weight: 700; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px;
    }
    .invd-plan-title { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 8px; }
    .invd-plan-rate { font-size: 20px; font-weight: 800; color: #0284c7; margin-bottom: 4px; }
    .invd-plan-freq { font-size: 12px; color: #64748b; margin-bottom: 8px; }
    .invd-plan-desc { font-size: 12.5px; color: #475569; line-height: 1.55; margin: 0 0 12px; flex: 1; }
    .invd-plan-min { border-top: 1px solid #f1f5f9; padding-top: 8px; font-size: 12.5px; color: #334155; }

    /* Inquiry Form Card */
    .invd-form-card {
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px;
        padding: 26px 24px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }
    .invd-inq-badge {
        display: inline-block; background: #facc15; color: #0f172a;
        font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 999px; margin-bottom: 8px;
    }
    .invd-form-title { font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 4px; }
    .invd-form-sub { font-size: 12.5px; color: #64748b; margin: 0 0 14px; }
    .invd-field { margin-bottom: 13px; }
    .invd-field label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 5px; }
    .invd-field input,
    .invd-field select,
    .invd-field textarea {
        width: 100%; border: 1px solid #cbd5e1; border-radius: 8px;
        padding: 10px 12px; font-size: 14px; color: #0f172a; background: #ffffff;
        outline: none;
    }
    .invd-field input:focus,
    .invd-field select:focus,
    .invd-field textarea:focus { border-color: #16a34a; }
    .invd-field-row { display: grid; grid-template-columns: 1.4fr 1fr; gap: 10px; }
    .invd-submit-btn {
        width: 100%; background: #16a34a; color: #ffffff; border: none;
        padding: 12px 18px; border-radius: 10px; font-weight: 800; font-size: 15px;
        cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .invd-submit-btn:hover { background: #15803d; }

    @media (max-width: 960px) {
        .invd-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .invd-title { font-size: 22px; }
        .invd-plans-grid, .invd-field-row { grid-template-columns: 1fr; }
    }
</style>
@endsection
