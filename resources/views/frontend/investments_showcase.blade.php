@extends('layouts.frontend.app')

@section('content')
<div class="inv9-page">
    <!-- Dark Banner with Gold Bottom Line (Matching Screenshot 1) -->
    <section class="inv9-hero">
        <div class="container text-center">
            <div class="inv9-hero-badge">
                <i class="fa fa-cubes"></i>
                <span>Sustainable &amp; Enterprise Investments</span>
            </div>
            <h1 class="inv9-hero-title">৯টি লাভজনক ইনভেস্টমেন্ট সেক্টর</h1>
            <p class="inv9-hero-sub">
                কৃষি, মৎস্য, গবাদিপশু, রিয়েল এস্টেট, পর্যটন ও আন্তর্জাতিক বাণিজ্যের সমন্বয়ে নিরাপদ ও লাভজনক বিনিয়োগের ক্ষেত্রসমূহ।
            </p>
        </div>
    </section>

    <!-- 9 Sectors 3-Column Card Grid (Matching Screenshots 1, 2, 3) -->
    <section class="inv9-grid-section">
        <div class="container">
            <div class="inv9-grid">
                @foreach($sectors as $sec)
                    <div class="inv9-card">
                        <a href="{{ route('investments.sector.detail', $sec['slug']) }}" class="inv9-card-img-wrap">
                            <img src="{{ $sec['image'] }}" alt="{{ $sec['name_bn'] }}" loading="lazy">
                        </a>
                        <div class="inv9-card-body">
                            <h3 class="inv9-card-title">
                                <a href="{{ route('investments.sector.detail', $sec['slug']) }}">{{ $sec['name_bn'] }}</a>
                            </h3>
                            <div class="inv9-card-en">{{ $sec['name_en'] }}</div>
                            <p class="inv9-card-desc">{{ $sec['short_desc'] }}</p>

                            <div class="inv9-meta-box">
                                <div class="inv9-meta-row">
                                    <span>বিনিয়োগ রেঞ্জ:</span>
                                    <strong class="inv9-green">{{ $sec['range'] }}</strong>
                                </div>
                                <div class="inv9-meta-row">
                                    <span>মেয়াদকাল:</span>
                                    <strong>{{ $sec['duration'] }}</strong>
                                </div>
                            </div>

                            <a href="{{ route('investments.sector.detail', $sec['slug']) }}" class="inv9-cta-btn">
                                <span>বিস্তারিত ও ইনকোয়ারি</span>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

<style>
    .inv9-page {
        background: #f4f7f9;
        min-height: 75vh;
    }
    .inv9-hero {
        background: linear-gradient(135deg, #10201b 0%, #172b24 60%, #0d1f1a 100%);
        border-bottom: 4px solid #b49b28;
        padding: 46px 16px 42px;
        color: #ffffff;
    }
    .inv9-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(180, 130, 30, 0.25);
        border: 1px solid rgba(212, 175, 55, 0.55);
        color: #fde68a;
        padding: 9px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 16px;
    }
    .inv9-hero-badge i {
        color: #84cc16;
        font-size: 18px;
    }
    .inv9-hero-title {
        font-size: 34px;
        font-weight: 800;
        color: #ffffff !important;
        margin: 0 0 10px;
    }
    .inv9-hero-sub {
        color: #94a3b8;
        font-size: 14.5px;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .inv9-grid-section {
        padding: 42px 0 60px;
    }
    .inv9-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .inv9-card {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .inv9-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.1);
    }
    .inv9-card-img-wrap {
        display: block;
        height: 185px;
        overflow: hidden;
        background: #e2e8f0;
    }
    .inv9-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .inv9-card:hover .inv9-card-img-wrap img {
        transform: scale(1.05);
    }
    .inv9-card-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .inv9-card-title {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 4px;
        line-height: 1.35;
    }
    .inv9-card-title a {
        color: #0f172a !important;
        text-decoration: none !important;
    }
    .inv9-card-title a:hover {
        color: #007e8a !important;
    }
    .inv9-card-en {
        font-size: 12.5px;
        color: #64748b;
        margin-bottom: 10px;
        font-weight: 600;
    }
    .inv9-card-desc {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.6;
        margin: 0 0 16px;
        flex: 1;
    }
    .inv9-meta-box {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 16px;
    }
    .inv9-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        padding: 3px 0;
        color: #64748b;
    }
    .inv9-meta-row strong {
        color: #0f172a;
    }
    .inv9-meta-row strong.inv9-green {
        color: #16a34a;
    }
    .inv9-cta-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 16px;
        border-radius: 8px;
        background: #16a34a;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }
    .inv9-cta-btn:hover {
        background: #15803d;
    }

    @media (max-width: 992px) {
        .inv9-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 640px) {
        .inv9-hero-title {
            font-size: 24px;
        }
        .inv9-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
