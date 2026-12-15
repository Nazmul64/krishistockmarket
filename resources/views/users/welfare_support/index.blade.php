@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-heart text-danger me-2"></i> সদস্য কল্যাণ ও সহায়তা আবেদন (স্বাস্থ্য, শিক্ষা ও বিবাহ)
                    </h3>
                    <p class="text-muted small mb-0">আপনার সদস্য কার্ড নং: <strong class="text-success">{{ $cardNumber }}</strong></p>
                </div>
                <a href="{{ route('welfare.index') }}" class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="fa fa-plus-circle me-1"></i> নতুন সহায়তার আবেদন করুন
                </a>
            </div>
        </div>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success rounded-3 shadow-sm mb-4">{{ session('success') }}</div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #2563eb !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট আবেদন</div>
                            <h3 class="fw-bold mb-0 mt-1">{{ $summary['total'] }} টি</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #d97706 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট আবেদনকৃত টাকা</div>
                            <h3 class="fw-bold text-warning mb-0 mt-1">৳{{ number_format($summary['requested'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #059669 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">অনুমোদিত সহায়তা</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">৳{{ number_format($summary['approved'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #16a34a !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">সহায়তা প্রাপ্তি</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">{{ $summary['disbursed'] }} টি</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box rounded-4 shadow-sm border-0">
                <div class="box-header with-border py-3 px-4">
                    <h4 class="mb-0 fw-bold">আমার আবেদন তালিকা</h4>
                </div>
                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-size-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">কোড ও তারিখ</th>
                                    <th>সহায়তার খাত</th>
                                    <th>উপকারভোগী ও বিবরণ</th>
                                    <th class="text-end">আবেদনকৃত (৳)</th>
                                    <th class="text-end">অনুমোদিত (৳)</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td class="ps-4">
                                            <strong class="text-primary">{{ $req->request_code }}</strong>
                                            <small class="text-muted d-block">{{ optional($req->created_at)->format('d M, Y') }}</small>
                                        </td>
                                        <td><span class="badge bg-info-light text-info">{{ $req->category_label }}</span></td>
                                        <td>
                                            <strong>{{ $req->beneficiary_name }}</strong> ({{ $req->beneficiary_relation }})
                                            <small class="text-muted d-block">{{ $req->institution_name }} {{ $req->sub_purpose ? '• ' . $req->sub_purpose : '' }}</small>
                                            @if($req->admin_notes)
                                                <small class="text-success d-block"><strong>অফিস নোট:</strong> {{ $req->admin_notes }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold">৳{{ number_format((float)$req->requested_amount, 0) }}</td>
                                        <td class="text-end fw-bold text-success">৳{{ number_format((float)$req->approved_amount, 0) }}</td>
                                        <td class="text-center">{!! $req->status_badge !!}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            আপনার কোনো সহায়তার আবেদন নেই।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
