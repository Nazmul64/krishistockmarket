@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h3 class="page-title text-dark fw-bold mb-1">
                        <i class="fa fa-map-marker text-danger me-2"></i>জেলা ও থানা ভিত্তিক অর্ডার অ্যানালিটিক্স (Area Analytics)
                    </h3>
                    <p class="text-muted mb-0">বাংলাদেশের কোন জেলা ও থানা থেকে সবচেয়ে বেশি অর্ডার আসছে তা দেখে Facebook / Meta Boost টার্গেট করুন</p>
                </div>
                <a href="{{ route('admin.ecommerce.orders') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fa fa-shopping-bag me-1"></i> অর্ডার হাব
                </a>
            </div>
        </div>

        <section class="content">
            <!-- Date & District Filter -->
            <div class="box shadow-sm mb-3" style="border-radius: 12px;">
                <div class="box-body p-3">
                    <form method="GET" action="{{ route('admin.ecommerce.area_analytics') }}" class="row g-2 align-items-end">
                        <div class="col-md-3 col-6">
                            <label class="form-label small fw-bold mb-1">শুরুর তারিখ</label>
                            <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label small fw-bold mb-1">শেষ তারিখ</label>
                            <input type="date" name="to_date" value="{{ $toDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3 col-12">
                            <label class="form-label small fw-bold mb-1">নির্দিষ্ট জেলা ফিল্টার</label>
                            <select name="district" class="form-control form-control-sm">
                                <option value="">সকল জেলা (All Districts)</option>
                                @foreach($districtStats as $ds)
                                    <option value="{{ $ds['name'] }}" {{ $selectedDistrict === $ds['name'] ? 'selected' : '' }}>
                                        {{ $ds['name'] }} ({{ $ds['orders'] }} টি অর্ডার)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-primary flex-grow-1 fw-bold">
                                <i class="fa fa-filter me-1"></i> ফিল্টার করুন
                            </button>
                            <a href="{{ route('admin.ecommerce.area_analytics') }}" class="btn btn-sm btn-light border">রিসেট</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Boost Target Insights Banner -->
            <div class="row g-3 mb-4">
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="box shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #0f766e, #0d9488); color:#fff; border-radius: 14px;">
                        <div class="box-body p-4">
                            <div class="small" style="color: rgba(255,255,255,0.85);">মোট বিশ্লেষিত অর্ডার</div>
                            <h2 class="fw-bold mb-1" style="color:#fff;">{{ $totalOrders }} টি</h2>
                            <div class="small" style="color: rgba(255,255,255,0.9);">মোট বিক্রয়: <strong>৳ {{ number_format($totalRevenue, 0) }}</strong></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="box shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); color:#fff; border-radius: 14px;">
                        <div class="box-body p-4">
                            <div class="small" style="color: rgba(255,255,255,0.85);"><i class="fa fa-bullhorn me-1"></i>সেরা বুস্ট টার্গেট জেলা (Top District)</div>
                            <h3 class="fw-bold mb-1" style="color:#fff;">{{ $topDistricts[0]['name'] ?? 'ডেটা নেই' }}</h3>
                            <div class="small" style="color: rgba(255,255,255,0.9);">
                                @if(!empty($topDistricts[0]))
                                    {{ $topDistricts[0]['orders'] }} টি অর্ডার (৳ {{ number_format($topDistricts[0]['revenue'], 0) }})
                                @else
                                    নতুন অর্ডার এলে এখানে দেখাবে
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="box shadow-sm border-0 mb-0" style="background: linear-gradient(135deg, #9333ea, #7e22ce); color:#fff; border-radius: 14px;">
                        <div class="box-body p-4">
                            <div class="small" style="color: rgba(255,255,255,0.85);"><i class="fa fa-fire me-1"></i>সেরা বুস্ট টার্গেট থানা/এলাকা</div>
                            <h3 class="fw-bold mb-1" style="color:#fff;">{{ $topThanas[0]['thana'] ?? 'ডেটা নেই' }}</h3>
                            <div class="small" style="color: rgba(255,255,255,0.9);">
                                @if(!empty($topThanas[0]))
                                    {{ $topThanas[0]['district'] }} — {{ $topThanas[0]['orders'] }} টি অর্ডার
                                @else
                                    নতুন অর্ডার এলে এখানে দেখাবে
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Rankings: Districts & Thanas -->
            <div class="row g-3">
                <!-- District Ranking -->
                <div class="col-lg-6 col-12">
                    <div class="box shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <div class="box-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                            <h4 class="box-title fw-bold mb-0"><i class="fa fa-map text-primary me-2"></i>জেলা ভিত্তিক অর্ডার (District Summary)</h4>
                            <span class="badge bg-primary">{{ count($districtStats) }} টি জেলা</span>
                        </div>
                        <div class="box-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light small">
                                        <tr>
                                            <th class="ps-3">#</th>
                                            <th>জেলা (District)</th>
                                            <th>অর্ডার ও শেয়ার</th>
                                            <th class="text-end pe-3">মোট বিক্রয়</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($districtStats as $idx => $d)
                                            @php
                                                $pct = $totalOrders > 0 ? round(($d['orders'] / $totalOrders) * 100, 1) : 0;
                                            @endphp
                                            <tr>
                                                <td class="ps-3 text-muted fw-bold">{{ $idx + 1 }}</td>
                                                <td>
                                                    <a href="{{ route('admin.ecommerce.area_analytics', array_filter(['from_date' => $fromDate, 'to_date' => $toDate, 'district' => $d['name']])) }}"
                                                       class="fw-bold text-dark text-decoration-none">
                                                        {{ $d['name'] }}
                                                    </a>
                                                </td>
                                                <td style="min-width: 170px;">
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <strong>{{ $d['orders'] }} টি</strong>
                                                        <span class="text-muted">{{ $pct }}%</span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-primary" style="width: {{ min(100, $pct) }}%;"></div>
                                                    </div>
                                                </td>
                                                <td class="text-end pe-3 fw-bold text-success">৳ {{ number_format($d['revenue'], 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">কোনো অর্ডার পাওয়া যায়নি।</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thana / Area Ranking -->
                <div class="col-lg-6 col-12">
                    <div class="box shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <div class="box-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                            <h4 class="box-title fw-bold mb-0">
                                <i class="fa fa-location-arrow text-danger me-2"></i>থানা / এলাকা ভিত্তিক অর্ডার
                                @if($selectedDistrict)
                                    <span class="badge bg-info text-white ms-1">{{ $selectedDistrict }}</span>
                                @endif
                            </h4>
                            <span class="badge bg-danger">{{ count($thanaStats) }} টি এলাকা</span>
                        </div>
                        <div class="box-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light small">
                                        <tr>
                                            <th class="ps-3">#</th>
                                            <th>থানা / এলাকা</th>
                                            <th>অর্ডার</th>
                                            <th class="text-end pe-3">মোট বিক্রয়</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($thanaStats as $idx => $t)
                                            @php
                                                $pct = $totalOrders > 0 ? round(($t['orders'] / $totalOrders) * 100, 1) : 0;
                                            @endphp
                                            <tr>
                                                <td class="ps-3 text-muted fw-bold">{{ $idx + 1 }}</td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $t['thana'] }}</div>
                                                    <div class="text-muted" style="font-size: 11px;">জেলা: {{ $t['district'] }}</div>
                                                </td>
                                                <td style="min-width: 140px;">
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <strong>{{ $t['orders'] }} টি</strong>
                                                        <span class="text-muted">{{ $pct }}%</span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-danger" style="width: {{ min(100, $pct) }}%;"></div>
                                                    </div>
                                                </td>
                                                <td class="text-end pe-3 fw-bold text-success">৳ {{ number_format($t['revenue'], 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">কোনো এলাকার অর্ডার পাওয়া যায়নি।</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
