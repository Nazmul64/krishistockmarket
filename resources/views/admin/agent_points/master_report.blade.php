@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-bar-chart text-success me-2"></i> এজেন্ট পয়েন্ট মাস্টার রিপোর্ট ও সমন্বিত হিসাব
                    </h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> ড্যাশবোর্ড</a></li>
                                <li class="breadcrumb-item active" aria-current="page">এজেন্ট পয়েন্ট মাস্টার রিপোর্ট</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.agent_master_report.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                    <select name="agent_point_id" class="form-select form-select-sm" style="width: 190px;" onchange="this.form.submit()">
                        <option value="">সকল এজেন্ট পয়েন্ট</option>
                        @foreach($allPoints as $ap)
                            <option value="{{ $ap->id }}" {{ $selectedPointId == $ap->id ? 'selected' : '' }}>{{ $ap->name }}</option>
                        @endforeach
                    </select>
                    <select name="month" class="form-select form-select-sm" style="width: 135px;" onchange="this.form.submit()">
                        <option value="0" {{ $selectedMonth == 0 ? 'selected' : '' }}>সকল মাস</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endfor
                    </select>
                    <select name="year" class="form-select form-select-sm" style="width: 100px;" onchange="this.form.submit()">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-filter me-1"></i> ফিল্টার</button>
                </form>
            </div>
        </div>

        <section class="content">
            <!-- Top Unified Company Ecosystem KPIs -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 5px solid #059669 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মাসিক বাজার লেনদেন (পয়েন্টসমূহ)</div>
                            <h3 class="fw-bold text-success mb-1 mt-1">৳{{ number_format($totals['bazaar_total'], 0) }}</h3>
                            <small class="text-muted">অর্ডার: {{ $totals['bazaar_orders'] }} | অগ্রিম: ৳{{ number_format($totals['bazaar_advance'], 0) }} | পয়েন্ট ক্যাশ: ৳{{ number_format($totals['bazaar_cash'], 0) }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 5px solid #2563eb !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">৯ সেক্টর ইনভেস্টমেন্ট</div>
                            <h3 class="fw-bold text-primary mb-1 mt-1">৳{{ number_format($globalStats['sector_invested_amount'], 0) }}</h3>
                            <small class="text-muted">ইনভেস্টর: {{ $globalStats['sector_investors_count'] }} জন | আবেদন: {{ $globalStats['investor_applications'] }} | লাভ প্রদান: ৳{{ number_format($globalStats['sector_profit_paid'], 0) }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 5px solid #d97706 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">জমি ক্রয়-বিক্রয় (ক্রেতা ও বিক্রেতা)</div>
                            <h3 class="fw-bold text-warning mb-1 mt-1">{{ $globalStats['land_buyers_total'] + $globalStats['land_sellers_total'] }} টি</h3>
                            <small class="text-muted">ক্রেতা: {{ $globalStats['land_buyers_total'] }} | বিক্রেতা: {{ $globalStats['land_sellers_total'] }} | প্রপার্টি ইনকোয়ারি: {{ $globalStats['property_inquiries_total'] }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 5px solid #7c3aed !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">সুপার শপ (ই-কমার্স অর্ডার)</div>
                            <h3 class="fw-bold mb-1 mt-1" style="color: #7c3aed;">৳{{ number_format($globalStats['shop_orders_total'], 0) }}</h3>
                            <small class="text-muted">মোট ই-কমার্স অর্ডার: {{ $globalStats['shop_orders_count'] }} টি</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Per-Agent-Point Detailed Breakdown Table -->
            <div class="box rounded-4 shadow-sm border-0">
                <div class="box-header with-border py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-map-marker text-danger me-2"></i> এজেন্ট পয়েন্ট ভিত্তিক লেনদেন, সাপ্লাই ও বাজার রিপোর্ট
                    </h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.sector_investors.index') }}" class="btn btn-xs btn-outline-primary rounded-pill px-3">৯ সেক্টর ইনভেস্টর</a>
                        <a href="{{ route('admin.land_trade.index') }}" class="btn btn-xs btn-outline-success rounded-pill px-3">জমি ক্রয়-বিক্রয়</a>
                    </div>
                </div>
                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-size-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">এজেন্ট পয়েন্ট ও এলাকা</th>
                                    <th class="text-center">মাসিক বাজার অর্ডার</th>
                                    <th class="text-end">অগ্রিম পেমেন্ট (৳)</th>
                                    <th class="text-end">এজেন্ট ক্যাশ সংগ্রহ (৳)</th>
                                    <th class="text-end">মোট বাজার লেনদেন (৳)</th>
                                    <th class="text-center">সাপ্লাই / চালান এন্ট্রি</th>
                                    <th class="text-center">এলাকার জমি (ক্রেতা/বিক্রেতা)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pointRows as $row)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $row['point']->name }}</div>
                                            <small class="text-muted">{{ $row['point']->area ?? $row['point']->district ?? 'N/A' }} ({{ $row['point']->code }})</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary rounded-pill px-2">{{ $row['bazaar_orders'] }} টি</span>
                                            <small class="text-muted d-block">বিতরণ: {{ $row['collections_count'] }}</small>
                                        </td>
                                        <td class="text-end fw-bold text-info">৳{{ number_format($row['bazaar_advance'], 0) }}</td>
                                        <td class="text-end fw-bold text-success">৳{{ number_format($row['bazaar_cash'], 0) }}</td>
                                        <td class="text-end fw-bold text-dark">৳{{ number_format($row['bazaar_total'], 0) }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-warning text-dark">চালান: {{ $row['dispatches_count'] }}</span>
                                            <small class="text-muted d-block">সাপ্লাই: {{ $row['supplies_count'] }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-light text-primary">ক্রেতা: {{ $row['land_buyers'] }}</span>
                                            <span class="badge bg-success-light text-success">বিক্রেতা: {{ $row['land_sellers'] }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">কোনো এজেন্ট পয়েন্ট পাওয়া যায়নি।</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td class="ps-4">সর্বমোট (Grand Total)</td>
                                    <td class="text-center">{{ $totals['bazaar_orders'] }} টি</td>
                                    <td class="text-end text-info">৳{{ number_format($totals['bazaar_advance'], 0) }}</td>
                                    <td class="text-end text-success">৳{{ number_format($totals['bazaar_cash'], 0) }}</td>
                                    <td class="text-end text-dark">৳{{ number_format($totals['bazaar_total'], 0) }}</td>
                                    <td class="text-center">{{ $totals['dispatches_count'] }} চালান</td>
                                    <td class="text-center">{{ $globalStats['land_buyers_total'] }} / {{ $globalStats['land_sellers_total'] }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
