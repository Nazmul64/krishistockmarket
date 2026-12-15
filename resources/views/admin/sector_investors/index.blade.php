@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa {{ $activeSector['icon'] ?? 'fa-cubes' }} text-success me-2"></i>
                        @if($activeSector)
                            {{ $activeSector['no'] }}. {{ $activeSector['name_bn'] }} ({{ $activeSector['name_en'] }}) — ইনভেস্টর তালিকা
                        @else
                            ৯ সেক্টর ইনভেস্টর ও লভ্যাংশ ব্যবস্থাপনা (9-Sector Investor Modules)
                        @endif
                    </h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> ড্যাশবোর্ড</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.sector_investors.index') }}">৯ সেক্টর ইনভেস্টর</a></li>
                                @if($activeSector)
                                    <li class="breadcrumb-item active" aria-current="page">{{ $activeSector['no'] }}. {{ $activeSector['name_en'] }}</li>
                                @endif
                            </ol>
                        </nav>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.business_applications.index', ['type' => 'investor']) }}" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="fa fa-inbox me-1"></i> অনলাইন আবেদনসমূহ
                    </a>
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-bold" id="openAddInvestorBtn" data-bs-toggle="modal" data-bs-target="#investorFormModal">
                        <i class="fa fa-user-plus me-1"></i> নতুন ইনভেস্টর এন্ট্রি করুন
                    </button>
                </div>
            </div>
        </div>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-3 p-3" style="border-left: 4px solid #10b981 !important;">
                    <i class="fa fa-check-circle me-1 text-success"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-3 p-3">
                    <i class="fa fa-exclamation-triangle me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- 9-Sector Separate Module Switcher -->
            <div class="box rounded-4 shadow-sm border-0 mb-4">
                <div class="box-header with-border py-2 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="mb-0 fw-bold text-dark font-size-15">
                        <i class="fa fa-th-large text-primary me-2"></i> ৯টি ইনভেস্টমেন্ট সেক্টর মডিউল (প্রতিটি সেক্টরের আলাদা ইনভেস্টর তালিকা)
                    </h5>
                    <a href="{{ route('admin.sector_investors.index') }}" class="btn btn-xs rounded-pill px-3 {{ !$activeSector ? 'btn-dark text-white' : 'btn-outline-secondary' }}">
                        সব ৯ সেক্টর একসাথে
                    </a>
                </div>
                <div class="box-body p-3">
                    <div class="row g-2">
                        @foreach($sectors as $sec)
                            @php
                                $st = $sectorStats[$sec['slug']] ?? ['count' => 0, 'amount' => 0, 'paid' => 0];
                                $isCurrent = $activeSector && $activeSector['slug'] === $sec['slug'];
                            @endphp
                            <div class="col-xl-4 col-md-6 col-12">
                                <a href="{{ route('admin.sector_investors.sector', $sec['slug']) }}" class="text-decoration-none">
                                    <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between h-100 {{ $isCurrent ? 'bg-success text-white border-success shadow-sm' : 'bg-light text-dark' }}" style="transition: all .15s ease;">
                                        <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle {{ $isCurrent ? 'bg-white text-success' : 'bg-white text-primary border' }}" style="width: 36px; height: 36px; flex-shrink: 0;">
                                                <i class="fa {{ $sec['icon'] }}"></i>
                                            </span>
                                            <div style="min-width: 0;">
                                                <div class="fw-bold font-size-13 text-truncate">{{ $sec['no'] }}. {{ $sec['name_bn'] }}</div>
                                                <div class="font-size-11 {{ $isCurrent ? 'text-white-50' : 'text-muted' }} text-truncate">{{ $sec['name_en'] }}</div>
                                            </div>
                                        </div>
                                        <div class="text-end ms-2" style="flex-shrink: 0;">
                                            <span class="badge {{ $isCurrent ? 'bg-warning text-dark' : 'bg-primary text-white' }} rounded-pill">{{ $st['count'] }} জন</span>
                                            <div class="font-size-11 fw-bold mt-1 {{ $isCurrent ? 'text-white' : 'text-success' }}">৳{{ number_format($st['amount'], 0) }}</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 5 Financial Summary KPI Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl col-md-4 col-6">
                    <div class="box mb-0 shadow-sm rounded-4 border-0" style="border-left: 4px solid #2563eb !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট ইনভেস্টর</div>
                            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $summary['total_investors'] }} <small class="font-size-12 text-success">({{ $summary['active_investors'] }} সক্রিয়)</small></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl col-md-4 col-6">
                    <div class="box mb-0 shadow-sm rounded-4 border-0" style="border-left: 4px solid #059669 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট বিনিয়োগ (Capital)</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">৳{{ number_format($summary['total_invested'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl col-md-4 col-6">
                    <div class="box mb-0 shadow-sm rounded-4 border-0" style="border-left: 4px solid #0284c7 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট প্রদেয় লাভ (Expected Profit)</div>
                            <h3 class="fw-bold text-primary mb-0 mt-1">৳{{ number_format($summary['total_expected_profit'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl col-md-6 col-6">
                    <div class="box mb-0 shadow-sm rounded-4 border-0" style="border-left: 4px solid #16a34a !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট লাভ প্রদান (Profit Paid)</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">৳{{ number_format($summary['total_profit_paid'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl col-md-6 col-12">
                    <div class="box mb-0 shadow-sm rounded-4 border-0" style="border-left: 4px solid #d97706 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">বাকি লভ্যাংশ (Remaining Profit)</div>
                            <h3 class="fw-bold text-warning mb-0 mt-1">৳{{ number_format($summary['remaining_profit'], 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Investor List Table -->
            <div class="box rounded-4 shadow-sm border-0">
                <div class="box-header with-border py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="fa fa-users text-success me-2"></i>
                        @if($activeSector)
                            {{ $activeSector['name_bn'] }} — ক্লায়েন্ট তালিকা ({{ $investors->total() }} জন)
                        @else
                            সকল সেক্টরের বিনিয়োগকারী তালিকা ({{ $investors->total() }} জন)
                        @endif
                    </h4>

                    <form method="GET" action="{{ $activeSector ? route('admin.sector_investors.sector', $activeSector['slug']) : route('admin.sector_investors.index') }}" class="d-flex align-items-center flex-wrap gap-2">
                        <select name="payout_cycle" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 145px;">
                            <option value="">সকল লাভের ধরন</option>
                            <option value="monthly" {{ $cycle === 'monthly' ? 'selected' : '' }}>মাসিক (Monthly)</option>
                            <option value="quarterly" {{ $cycle === 'quarterly' ? 'selected' : '' }}>ত্রৈমাসিক</option>
                            <option value="yearly" {{ $cycle === 'yearly' ? 'selected' : '' }}>বাৎসরিক (Yearly)</option>
                            <option value="maturity" {{ $cycle === 'maturity' ? 'selected' : '' }}>মেয়াদ শেষে</option>
                        </select>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 130px;">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>সক্রিয় (Active)</option>
                            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>সম্পন্ন (Completed)</option>
                            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>বাতিল (Cancelled)</option>
                        </select>
                        <div class="input-group input-group-sm" style="width: 230px;">
                            <input type="text" name="search" class="form-control" placeholder="নাম, ফোন, কোড বা NID..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-size-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ক্লায়েন্ট ও ছবি</th>
                                    <th>ফোন ও ঠিকানা</th>
                                    @if(!$activeSector)
                                        <th>সেক্টর</th>
                                    @endif
                                    <th>বিনিয়োগ ও মেয়াদ</th>
                                    <th>লাভের হিসাব (মাস/বছর ও মোট)</th>
                                    <th>লাভ প্রদান ও বাকি</th>
                                    <th>স্ট্যাটাস</th>
                                    <th class="text-end pe-4">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($investors as $inv)
                                    @php
                                        $pct = $inv->expected_total_profit > 0
                                            ? min(100, round(($inv->total_profit_paid / $inv->expected_total_profit) * 100))
                                            : 0;
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                @if($inv->photo)
                                                    <img src="{{ asset($inv->photo) }}" alt="{{ $inv->name }}" class="rounded-circle border" style="width: 44px; height: 44px; object-fit: cover; flex-shrink: 0;">
                                                @else
                                                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; flex-shrink: 0;">
                                                        {{ mb_substr($inv->name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $inv->name }}</div>
                                                    <span class="badge bg-light text-dark border font-size-10">{{ $inv->investor_code }}</span>
                                                    @if($inv->nid_number)
                                                        <small class="text-muted d-block font-size-11">NID: {{ $inv->nid_number }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="tel:{{ $inv->phone }}" class="fw-bold text-dark text-decoration-none d-block">
                                                <i class="fa fa-phone text-success me-1"></i>{{ $inv->phone }}
                                            </a>
                                            @if($inv->email)
                                                <small class="text-muted d-block">{{ $inv->email }}</small>
                                            @endif
                                            @if($inv->address)
                                                <small class="text-muted d-block text-truncate" style="max-width: 190px;" title="{{ $inv->address }}">{{ $inv->address }}</small>
                                            @endif
                                        </td>
                                        @if(!$activeSector)
                                            <td>
                                                <a href="{{ route('admin.sector_investors.sector', $inv->sector_slug) }}" class="badge bg-info-light text-info border border-info text-decoration-none" style="white-space: normal; text-align: left;">
                                                    {{ \Illuminate\Support\Str::limit($inv->sector_name, 34) }}
                                                </a>
                                            </td>
                                        @endif
                                        <td>
                                            <div class="fw-bold text-success font-size-14">৳{{ number_format($inv->investment_amount, 0) }}</div>
                                            <small class="text-muted d-block">মেয়াদ: <strong>{{ $inv->duration_years }} বছর</strong> ({{ number_format($inv->profit_rate, 2) }}%)</small>
                                            <small class="text-muted d-block">
                                                {{ optional($inv->start_date)->format('d M Y') }} → {{ optional($inv->maturity_date)->format('d M Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary-light text-primary mb-1">{{ $inv->payout_cycle_label }}</span>
                                            <div class="small">প্রতি {{ $inv->payout_cycle === 'monthly' ? 'মাসে' : ($inv->payout_cycle === 'quarterly' ? '৩ মাসে' : ($inv->payout_cycle === 'yearly' ? 'বছরে' : 'মেয়াদান্তে')) }} লাভ: <strong class="text-primary">৳{{ number_format($inv->expected_periodic_profit, 0) }}</strong></div>
                                            <div class="small">মোট লাভ: <strong class="text-dark">৳{{ number_format($inv->expected_total_profit, 0) }}</strong></div>
                                            <div class="small text-success fw-bold">আসল + লাভ সহ: ৳{{ number_format($inv->total_return_with_profit, 0) }}</div>
                                        </td>
                                        <td style="min-width: 165px;">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="text-success fw-bold">প্রদান: ৳{{ number_format($inv->total_profit_paid, 0) }}</span>
                                                <span class="text-muted">{{ $pct }}%</span>
                                            </div>
                                            <div class="progress mb-1" style="height: 6px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <div class="d-flex justify-content-between small">
                                                <span class="text-danger fw-bold">বাকি: ৳{{ number_format($inv->remaining_profit, 0) }}</span>
                                                <span class="text-muted">{{ $inv->payouts_count }} কিস্তি</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if($inv->status === 'active')
                                                <span class="badge bg-success">সক্রিয়</span>
                                            @elseif($inv->status === 'completed')
                                                <span class="badge bg-info">সম্পন্ন</span>
                                            @else
                                                <span class="badge bg-danger">বাতিল</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4" style="white-space: nowrap;">
                                            <button type="button" class="btn btn-xs btn-success me-1 open-payout-btn"
                                                data-id="{{ $inv->id }}"
                                                data-bs-toggle="modal" data-bs-target="#payoutLedgerModal"
                                                title="লাভ প্রদান ও হিস্ট্রি">
                                                <i class="fa fa-money"></i> লাভ প্রদান
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-primary me-1 open-edit-btn"
                                                data-investor='@json($inv)'
                                                data-bs-toggle="modal" data-bs-target="#investorFormModal"
                                                title="এডিট">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.sector_investors.destroy', $inv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই বিনিয়োগকারীর এন্ট্রি মুছে ফেলতে চান?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger" title="ডিলিট">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $activeSector ? 7 : 8 }}" class="text-center py-5 text-muted">
                                            <i class="fa fa-users fs-2 mb-2"></i>
                                            <p class="mb-2">এই সেক্টরে এখনো কোনো বিনিয়োগকারী এন্ট্রি করা হয়নি।</p>
                                            <button type="button" class="btn btn-sm btn-success rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#investorFormModal">
                                                <i class="fa fa-user-plus me-1"></i> প্রথম ইনভেস্টর এন্ট্রি করুন
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($investors->hasPages())
                    <div class="box-footer p-3">
                        {{ $investors->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

<!-- Modal 1: Add / Edit Sector Investor -->
<div class="modal fade" id="investorFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-success text-white py-3 px-4">
                <h5 class="modal-title fw-bold" id="investorModalTitle">
                    <i class="fa fa-user-plus me-2"></i> নতুন ইনভেস্টর এন্ট্রি করুন
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="investorForm" method="POST" action="{{ route('admin.sector_investors.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="investorFormMethod" value="POST">
                <input type="hidden" name="application_id" id="inv_application_id" value="{{ $prefillApp->id ?? '' }}">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">বিনিয়োগ সেক্টর (৯টি খাত) <span class="text-danger">*</span></label>
                            <select name="sector_slug" id="inv_sector_slug" class="form-select" required>
                                @foreach($sectors as $sec)
                                    @php
                                        $selectedSlug = $prefillApp->sector_slug ?? ($activeSector['slug'] ?? '');
                                    @endphp
                                    <option value="{{ $sec['slug'] }}" {{ $selectedSlug === $sec['slug'] ? 'selected' : '' }}>
                                        {{ $sec['no'] }}. {{ $sec['name_bn'] }} ({{ $sec['name_en'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">ক্লায়েন্টের ছবি (Photo)</label>
                            <input type="file" name="photo" id="inv_photo" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">ক্লায়েন্টের পূর্ণ নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="inv_name" class="form-control" value="{{ $prefillApp->name ?? '' }}" required placeholder="উদাঃ মোঃ রহিম উদ্দিন">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">ফোন নাম্বার <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="inv_phone" class="form-control" value="{{ $prefillApp->phone ?? '' }}" required placeholder="017XXXXXXXX">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">ইমেইল (Optional)</label>
                            <input type="email" name="email" id="inv_email" class="form-control" value="{{ $prefillApp->email ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">NID / পরিচয়পত্র নম্বর</label>
                            <input type="text" name="nid_number" id="inv_nid" class="form-control" placeholder="NID নম্বর">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">স্ট্যাটাস</label>
                            <select name="status" id="inv_status" class="form-select">
                                <option value="active">সক্রিয় (Active)</option>
                                <option value="completed">সম্পন্ন (Completed)</option>
                                <option value="cancelled">বাতিল (Cancelled)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">ঠিকানা</label>
                            <input type="text" name="address" id="inv_address" class="form-control" value="{{ $prefillApp->address ?? '' }}" placeholder="পূর্ণ ঠিকানা">
                        </div>

                        <div class="col-12"><hr class="my-1"><strong class="text-success"><i class="fa fa-calculator me-1"></i> বিনিয়োগ ও লভ্যাংশের হিসাব</strong></div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">বিনিয়োগের পরিমাণ (৳) <span class="text-danger">*</span></label>
                            @php
                                $prefillAmt = $prefillApp ? preg_replace('/[^0-9.]/', '', (string) $prefillApp->amount) : '';
                            @endphp
                            <input type="number" step="0.01" name="investment_amount" id="inv_amount" class="form-control calc-trigger" value="{{ $prefillAmt ?: '100000' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">বাৎসরিক লাভের হার (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="profit_rate" id="inv_rate" class="form-control calc-trigger" value="14" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">মেয়াদ (বছর) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_years" id="inv_years" class="form-control calc-trigger" value="1" min="1" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">লাভ প্রদানের ধরন <span class="text-danger">*</span></label>
                            <select name="payout_cycle" id="inv_cycle" class="form-select calc-trigger" required>
                                <option value="monthly">মাস শেষে (Monthly)</option>
                                <option value="quarterly">৩ মাস পরপর (Quarterly)</option>
                                <option value="yearly">বছর শেষে (Yearly)</option>
                                <option value="maturity">মেয়াদ শেষে একসাথে (Maturity)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">বিনিয়োগ শুরুর তারিখ <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="inv_start_date" class="form-control calc-trigger" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">মেয়াদ শেষের তারিখ</label>
                            <input type="date" name="maturity_date" id="inv_maturity_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-primary">প্রতি মাস/বছর লাভ (৳)</label>
                            <input type="number" step="0.01" name="expected_periodic_profit" id="inv_periodic_profit" class="form-control bg-light fw-bold">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-primary">মোট সম্ভাব্য লাভ (৳)</label>
                            <input type="number" step="0.01" name="expected_total_profit" id="inv_total_profit" class="form-control bg-light fw-bold">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-success">আসল + লাভ সহ মোট প্রাপ্য (৳)</label>
                            <input type="number" step="0.01" name="total_return_with_profit" id="inv_total_return" class="form-control bg-light fw-bold text-success">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">চুক্তি / অফিস নোট (Optional)</label>
                            <textarea name="notes" id="inv_notes" rows="2" class="form-control" placeholder="চুক্তিপত্র নম্বর বা বিশেষ মন্তব্য...">{{ $prefillApp->remarks ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="fa fa-save me-1"></i> সংরক্ষণ করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Profit Payout Entry & History Ledger -->
<div class="modal fade" id="payoutLedgerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fa fa-money me-2"></i> লভ্যাংশ প্রদান ও পেমেন্ট হিস্ট্রি (Profit Payout Ledger)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="payoutInvestorSummary" class="p-3 bg-light rounded-3 border mb-4">
                    লোড হচ্ছে...
                </div>

                <!-- Record New Profit Payout Form -->
                <form id="payoutEntryForm" method="POST" action="" class="p-3 border rounded-3 mb-4 bg-white">
                    @csrf
                    <h6 class="fw-bold text-success mb-3"><i class="fa fa-plus-circle me-1"></i> নতুন লাভ প্রদান এন্ট্রি করুন</h6>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">প্রদত্ত লাভের পরিমাণ (৳) *</label>
                            <input type="number" step="0.01" name="amount" id="pay_amount" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">প্রদানের তারিখ *</label>
                            <input type="date" name="payout_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">সময়কাল (উদাঃ Jan 2026 / ১ম বছর)</label>
                            <input type="text" name="payout_period" class="form-control form-control-sm" placeholder="মাস বা বছর লিখুন">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">পেমেন্ট মাধ্যম *</label>
                            <select name="payment_method" class="form-select form-select-sm" required>
                                <option value="Cash">নগদ (Cash)</option>
                                <option value="Bank Transfer">ব্যাংক ট্রান্সফার (Bank)</option>
                                <option value="bKash">বিকাশ (bKash)</option>
                                <option value="Nagad">নগদ (Nagad)</option>
                                <option value="Cheque">চেক (Cheque)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">রিসিট / রেফারেন্স নং</label>
                            <input type="text" name="reference_no" class="form-control form-control-sm" placeholder="TrxID / Voucher No">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">মন্তব্য</label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="নোট (ঐচ্ছিক)">
                        </div>
                        <div class="col-12 mt-2 text-end">
                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-4 fw-bold">
                                <i class="fa fa-check-circle me-1"></i> লাভ প্রদান সংরক্ষণ করুন
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Past Payout History -->
                <h6 class="fw-bold text-dark mb-2"><i class="fa fa-history me-1"></i> পূর্ববর্তী লাভ প্রদানের তালিকা</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0 font-size-13">
                        <thead class="table-light">
                            <tr>
                                <th>তারিখ</th>
                                <th>সময়কাল</th>
                                <th>মাধ্যম ও রেফারেন্স</th>
                                <th class="text-end">পরিমাণ (৳)</th>
                                <th class="text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody id="payoutHistoryBody">
                            <tr><td colspan="5" class="text-center text-muted py-3">কোনো এন্ট্রি নেই</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';
    const invForm = document.getElementById('investorForm');
    const invFormMethod = document.getElementById('investorFormMethod');
    const invModalTitle = document.getElementById('investorModalTitle');

    function recalcProfit() {
        const amt = parseFloat(document.getElementById('inv_amount').value) || 0;
        const rate = parseFloat(document.getElementById('inv_rate').value) || 0;
        const years = parseInt(document.getElementById('inv_years').value) || 1;
        const cycle = document.getElementById('inv_cycle').value;

        const annualProfit = amt * (rate / 100);
        const totalProfit = annualProfit * years;
        let periodic = annualProfit / 12;
        if (cycle === 'quarterly') periodic = annualProfit / 4;
        else if (cycle === 'yearly') periodic = annualProfit;
        else if (cycle === 'maturity') periodic = totalProfit;

        document.getElementById('inv_periodic_profit').value = periodic.toFixed(2);
        document.getElementById('inv_total_profit').value = totalProfit.toFixed(2);
        document.getElementById('inv_total_return').value = (amt + totalProfit).toFixed(2);

        const startVal = document.getElementById('inv_start_date').value;
        if (startVal) {
            const d = new Date(startVal);
            if (!isNaN(d.getTime())) {
                d.setFullYear(d.getFullYear() + years);
                document.getElementById('inv_maturity_date').value = d.toISOString().slice(0, 10);
            }
        }
    }

    document.querySelectorAll('.calc-trigger').forEach(el => {
        el.addEventListener('input', recalcProfit);
        el.addEventListener('change', recalcProfit);
    });
    recalcProfit();

    // Reset modal for Add New
    document.getElementById('openAddInvestorBtn')?.addEventListener('click', function () {
        invForm.action = "{{ route('admin.sector_investors.store') }}";
        invFormMethod.value = 'POST';
        invModalTitle.innerHTML = '<i class="fa fa-user-plus me-2"></i> নতুন ইনভেস্টর এন্ট্রি করুন';
        invForm.reset();
        document.getElementById('inv_application_id').value = '';
        @if($activeSector)
            document.getElementById('inv_sector_slug').value = "{{ $activeSector['slug'] }}";
        @endif
        document.getElementById('inv_amount').value = '100000';
        document.getElementById('inv_rate').value = '14';
        document.getElementById('inv_years').value = '1';
        document.getElementById('inv_start_date').value = "{{ date('Y-m-d') }}";
        recalcProfit();
    });

    // Populate modal for Edit
    document.querySelectorAll('.open-edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const inv = JSON.parse(this.dataset.investor);
            invForm.action = `{{ url('/admin/sector-investors/update') }}/${inv.id}`;
            invFormMethod.value = 'PUT';
            invModalTitle.innerHTML = `<i class="fa fa-edit me-2"></i> ইনভেস্টর তথ্য এডিট (${inv.investor_code})`;

            document.getElementById('inv_sector_slug').value = inv.sector_slug || '';
            document.getElementById('inv_name').value = inv.name || '';
            document.getElementById('inv_phone').value = inv.phone || '';
            document.getElementById('inv_email').value = inv.email || '';
            document.getElementById('inv_nid').value = inv.nid_number || '';
            document.getElementById('inv_address').value = inv.address || '';
            document.getElementById('inv_status').value = inv.status || 'active';
            document.getElementById('inv_amount').value = inv.investment_amount || 0;
            document.getElementById('inv_rate').value = inv.profit_rate || 0;
            document.getElementById('inv_years').value = inv.duration_years || 1;
            document.getElementById('inv_cycle').value = inv.payout_cycle || 'monthly';
            document.getElementById('inv_start_date').value = inv.start_date ? String(inv.start_date).slice(0, 10) : '';
            document.getElementById('inv_maturity_date').value = inv.maturity_date ? String(inv.maturity_date).slice(0, 10) : '';
            document.getElementById('inv_periodic_profit').value = inv.expected_periodic_profit || 0;
            document.getElementById('inv_total_profit').value = inv.expected_total_profit || 0;
            document.getElementById('inv_total_return').value = inv.total_return_with_profit || 0;
            document.getElementById('inv_notes').value = inv.notes || '';
        });
    });

    // Open Payout Ledger Modal
    document.querySelectorAll('.open-payout-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const id = this.dataset.id;
            const summaryEl = document.getElementById('payoutInvestorSummary');
            const bodyEl = document.getElementById('payoutHistoryBody');
            const payForm = document.getElementById('payoutEntryForm');

            payForm.action = `{{ url('/admin/sector-investors') }}/${id}/payouts/store`;
            summaryEl.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> তথ্য লোড হচ্ছে...';
            bodyEl.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">লোড হচ্ছে...</td></tr>';

            try {
                const res = await fetch(`{{ url('/admin/sector-investors') }}/${id}/payouts`);
                const data = await res.json();
                const inv = data.investor;

                document.getElementById('pay_amount').value = inv.expected_periodic_profit || '';

                summaryEl.innerHTML = `
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="fw-bold font-size-15 text-dark">${inv.name} <span class="badge bg-dark">${inv.investor_code}</span></div>
                            <div class="small text-muted">${inv.sector_name} | ${inv.phone}</div>
                            <div class="small text-primary fw-bold">${data.payout_cycle_label} (${inv.profit_rate}%, ${inv.duration_years} বছর)</div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="small">বিনিয়োগ: <strong class="text-dark">৳${Number(inv.investment_amount).toLocaleString()}</strong></div>
                            <div class="small">মোট প্রদেয় লাভ: <strong class="text-primary">৳${Number(inv.expected_total_profit).toLocaleString()}</strong> | আসল+লাভ: <strong class="text-success">৳${Number(inv.total_return_with_profit).toLocaleString()}</strong></div>
                            <div class="small">ইতিমধ্যে প্রদান: <strong class="text-success">৳${Number(inv.total_profit_paid).toLocaleString()}</strong> | বাকি: <strong class="text-danger">৳${Number(data.remaining_profit).toLocaleString()}</strong></div>
                        </div>
                    </div>
                `;

                if (!inv.payouts || inv.payouts.length === 0) {
                    bodyEl.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">এখনো কোনো লাভ প্রদান এন্ট্রি হয়নি।</td></tr>';
                } else {
                    bodyEl.innerHTML = inv.payouts.map(p => `
                        <tr>
                            <td>${String(p.payout_date).slice(0, 10)}</td>
                            <td>${p.payout_period || '-'}</td>
                            <td>
                                <span class="badge bg-light text-dark border">${p.payment_method}</span>
                                ${p.reference_no ? `<small class="text-muted d-block">${p.reference_no}</small>` : ''}
                                ${p.notes ? `<small class="text-muted d-block">${p.notes}</small>` : ''}
                            </td>
                            <td class="text-end fw-bold text-success">৳${Number(p.amount).toLocaleString()}</td>
                            <td class="text-center">
                                <form method="POST" action="{{ url('/admin/sector-investors/payouts/destroy') }}/${p.id}" onsubmit="return confirm('এই পেমেন্ট এন্ট্রি মুছে ফেলতে চান?');">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (err) {
                summaryEl.innerHTML = '<span class="text-danger">তথ্য লোড করা যায়নি।</span>';
            }
        });
    });

    @if($prefillApp)
        // Auto-open Add Investor modal when converting from a Business Application
        const modalEl = document.getElementById('investorFormModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalEl).show();
        }
    @endif
});
</script>
@endsection
