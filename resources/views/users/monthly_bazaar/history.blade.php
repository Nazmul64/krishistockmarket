@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-calendar-check-o text-success me-2"></i> আমার মাসিক বাজার হিস্ট্রি (মাস অনুযায়ী)
                    </h3>
                    <p class="text-muted mb-0 small">কোন মাসে কত টাকার মাসিক বাজার করেছেন — শুধুমাত্র আপনার ব্যক্তিগত হিসাব</p>
                </div>
                <a href="{{ route('user.monthly_bazaar.index') }}" class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="fa fa-plus-circle me-1"></i> নতুন মাসিক বাজার অর্ডার
                </a>
            </div>
        </div>

        <section class="content">
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #2563eb !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট মাসিক বাজার অর্ডার</div>
                            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $summary['total_orders'] }} টি</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #059669 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">সর্বমোট বাজার খরচ</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">৳{{ number_format($summary['total_spent'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #0284c7 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট অগ্রিম পরিশোধ</div>
                            <h3 class="fw-bold text-primary mb-0 mt-1">৳{{ number_format($summary['total_advance'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #16a34a !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">পয়েন্টে ক্যাশ পরিশোধ</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">৳{{ number_format($summary['total_cash'], 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Month Filter Pills -->
            @if($groupedByMonth->isNotEmpty())
                <div class="mb-4 d-flex flex-wrap gap-2">
                    <a href="{{ route('user.monthly_bazaar.history') }}" class="btn btn-sm rounded-pill px-3 {{ empty($selectedMonth) ? 'btn-dark text-white fw-bold' : 'btn-outline-secondary' }}">
                        সকল মাস ({{ $groupedByMonth->count() }})
                    </a>
                    @foreach($groupedByMonth as $mKey => $mData)
                        <a href="{{ route('user.monthly_bazaar.history', ['month' => $mKey]) }}" class="btn btn-sm rounded-pill px-3 {{ $selectedMonth === $mKey ? 'btn-success text-white fw-bold' : 'btn-outline-success' }}">
                            {{ $mData['month_label'] }} ({{ $mData['order_count'] }} টি • ৳{{ number_format($mData['total_amount'], 0) }})
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Month-by-Month Cards -->
            @forelse($displayMonths as $monthData)
                <div class="box rounded-4 shadow-sm border-0 mb-4">
                    <div class="box-header with-border py-3 px-4 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h4 class="mb-0 fw-bold text-dark">
                            <i class="fa fa-calendar text-success me-2"></i> {{ $monthData['month_label'] }}
                        </h4>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-primary px-3 py-2">অর্ডার: {{ $monthData['order_count'] }} টি</span>
                            <span class="badge bg-success px-3 py-2">মোট বাজার: ৳{{ number_format($monthData['total_amount'], 0) }}</span>
                            <span class="badge bg-info text-white px-3 py-2">অগ্রিম: ৳{{ number_format($monthData['advance_paid'], 0) }}</span>
                            <span class="badge bg-dark px-3 py-2">পয়েন্ট ক্যাশ: ৳{{ number_format($monthData['cash_paid'], 0) }}</span>
                        </div>
                    </div>
                    <div class="box-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 font-size-13">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">তারিখ</th>
                                        <th>প্যাকেজ / বাজার বিবরণ</th>
                                        <th>এজেন্ট পয়েন্ট</th>
                                        <th class="text-end">মোট (৳)</th>
                                        <th class="text-end">অগ্রিম / ক্যাশ (৳)</th>
                                        <th class="text-center">স্ট্যাটাস</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($monthData['orders'] as $ord)
                                        <tr>
                                            <td class="ps-4">{{ optional($ord->created_at)->format('d M, Y') }}</td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $ord->package_title }}</div>
                                                <small class="text-muted">পরিমাণ: {{ $ord->quantity }} | Trx: {{ $ord->trx_number ?: '-' }}</small>
                                            </td>
                                            <td>{{ $ord->agent_point ?: 'N/A' }}</td>
                                            <td class="text-end fw-bold text-dark">৳{{ number_format((float)$ord->total_price, 0) }}</td>
                                            <td class="text-end small">
                                                <span class="text-info fw-bold">অগ্রিম: ৳{{ number_format((float)($ord->advance_amount ?? 0), 0) }}</span><br>
                                                <span class="text-success fw-bold">ক্যাশ: ৳{{ number_format((float)($ord->collected_cash_by_agent ?? 0), 0) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $ord->status === 'approved' ? 'bg-success' : ($ord->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                    {{ ucfirst((string)$ord->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @empty
                <div class="box rounded-4 shadow-sm border-0">
                    <div class="box-body text-center py-5 text-muted">
                        <i class="fa fa-shopping-basket fs-2 mb-2"></i>
                        <p class="mb-0">আপনার এখনো কোনো মাসিক বাজার হিস্ট্রি নেই।</p>
                    </div>
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection
