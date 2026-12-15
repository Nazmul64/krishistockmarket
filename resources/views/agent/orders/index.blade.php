@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-shopping-basket text-primary me-2"></i>কার্ডহোল্ডার মাসিক বাজার অর্ডার ও ক্যাশ কালেকশন
                    </h3>
                    <p class="text-muted mb-0">এজেন্ট পয়েন্ট: <strong>{{ $point->name }}</strong> ({{ $point->code }}) | ১০% অগ্রিম যাচাই, অর্ডার একসেপ্ট ও বাকি ৯০% ক্যাশ গ্রহণ</p>
                </div>
                <div>
                    <a href="{{ route('agent.inventory') }}" class="btn btn-outline-success btn-sm">
                        <i class="fa fa-cubes me-1"></i> পয়েন্ট লাইভ স্টক
                    </a>
                    <a href="{{ route('agent.distribution.entry') }}" class="btn btn-primary btn-sm ms-1">
                        <i class="fa fa-id-card me-1"></i> কাস্টমার ডিস্ট্রিবিউশন এন্ট্রি
                    </a>
                </div>
            </div>
        </div>

        <section class="content">
            @if(isset($hubStats))
            <div class="row g-3 mb-3">
                <div class="col-md-4 col-12">
                    <div class="card border-start border-4 border-primary shadow-sm mb-0">
                        <div class="card-body py-2 px-3">
                            <small class="text-muted fw-bold d-block">আজকের অর্ডার ও বিক্রি (Today)</small>
                            <h5 class="fw-bold text-dark mb-0">{{ $hubStats['today_count'] }} টি অর্ডার — ৳{{ number_format($hubStats['today_sales'], 0) }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="card border-start border-4 border-success shadow-sm mb-0">
                        <div class="card-body py-2 px-3">
                            <small class="text-muted fw-bold d-block">চলতি মাসের হিসাব (Monthly)</small>
                            <h5 class="fw-bold text-success mb-0">{{ $hubStats['month_count'] }} টি অর্ডার — ৳{{ number_format($hubStats['month_sales'], 0) }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="card border-start border-4 border-warning shadow-sm mb-0">
                        <div class="card-body py-2 px-3">
                            <small class="text-muted fw-bold d-block">বার্ষিক হিসাব (Yearly)</small>
                            <h5 class="fw-bold text-dark mb-0">{{ $hubStats['year_count'] }} টি অর্ডার — ৳{{ number_format($hubStats['year_sales'], 0) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa fa-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Cross-Point Warning Notice (Customer belongs to different Agent Point) --}}
            @if(isset($searchedOtherPointWarning) && $searchedOtherPointWarning)
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-danger" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa fa-exclamation-circle fa-2x text-danger me-3"></i>
                        <div>
                            <h5 class="alert-heading fw-bold mb-1">অন্য এজেন্ট পয়েন্টের কার্ডহোল্ডার!</h5>
                            <p class="mb-0">{{ $searchedOtherPointWarning }}</p>
                            <small class="text-muted">গ্রাহক শুধুমাত্র তার নিবন্ধিত / নির্ধারিত পয়েন্ট থেকেই বাজার সংগ্রহ করতে পারবেন।</small>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Card Number Search Box -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-3 bg-light">
                    <form method="GET" action="{{ route('agent.orders') }}" class="row g-2 align-items-center">
                        <div class="col-md-7">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-primary">
                                    <i class="fa fa-credit-card fa-lg"></i>
                                </span>
                                <input type="text" name="search" class="form-control form-control-lg bg-white border-start-0" 
                                       placeholder="গ্রাহকের কার্ড নম্বর দিয়ে খুঁজুন (যেমন: CRD-12345), মোবাইল বা নাম..." 
                                       value="{{ request('search') }}" autofocus>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select form-select-lg bg-white" onchange="this.form.submit()">
                                <option value="">-- সকল স্ট্যাটাস --</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>পেন্ডিং / একসেপ্টের অপেক্ষায়</option>
                                <option value="ready_for_collection" {{ request('status') == 'ready_for_collection' ? 'selected' : '' }}>একসেপ্টেড / ডেলিভারির অপেক্ষায়</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>ডেলিভারি সম্পন্ন (Completed)</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-primary btn-lg flex-fill fw-bold">
                                <i class="fa fa-search me-1"></i> সার্চ করুন
                            </button>
                            @if(request('search') || request('status'))
                                <a href="{{ route('agent.orders') }}" class="btn btn-outline-secondary btn-lg" title="রিসেট">
                                    <i class="fa fa-refresh"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- SECTION 1: Monthly Bazaar Package Orders (Fixed Packages with 10% Advance & 90% Cash) -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-0">
                            <i class="fa fa-shopping-basket text-success me-2"></i>মাসিক বাজার প্যাকেজ অর্ডারসমূহ (১০% অগ্রিম ও ৯০% ক্যাশ কালেকশন)
                        </h5>
                        <small class="text-muted">গ্রাহক ১০% অগ্রিম পরিশোধ করে অর্ডার করেছেন। পয়েন্ট থেকে মাল নেওয়ার সময় বাকি ৯০% ক্যাশ এন্ট্রি করুন।</small>
                    </div>
                    <span class="badge bg-success fs-6">{{ count($packageOrders) }} টি অর্ডার</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted font-size-12 text-uppercase">
                                <tr>
                                    <th class="ps-3" style="width: 140px;">অর্ডার ও তারিখ</th>
                                    <th>কার্ডহোল্ডার ও কার্ড নং</th>
                                    <th>প্যাকেজের বিবরণ</th>
                                    <th class="text-end">মোট মূল্য</th>
                                    <th class="text-center" style="min-width: 170px;">১০% অগ্রিম পেমেন্ট</th>
                                    <th class="text-end" style="min-width: 140px;">বাকি ৯০% ক্যাশ প্রদেয়</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                    <th class="text-end pe-3" style="min-width: 180px;">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($packageOrders as $pkg)
                                    @php
                                        $userCardNo = function_exists('GetUserCardNumber') ? GetUserCardNumber($pkg->user_id) : ($pkg->user->card_number ?? $pkg->user->username ?? ('CRD-' . $pkg->user_id));
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold text-primary font-size-14">#{{ $pkg->id }}</div>
                                            <div class="text-muted font-size-11">{{ $pkg->created_at ? $pkg->created_at->format('d M, Y h:i A') : 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark text-warning px-2 py-1 mb-1" style="font-family: monospace; font-size: 13px;">
                                                <i class="fa fa-credit-card me-1"></i>{{ $userCardNo }}
                                            </span>
                                            <div class="fw-bold text-dark font-size-13">{{ optional($pkg->user)->name ?? 'গ্রাহক' }}</div>
                                            <small class="text-muted"><i class="fa fa-phone me-1 text-success"></i>{{ optional($pkg->user)->phone ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $pkg->package_title }}</div>
                                            <small class="text-muted">পরিমাণ: <strong>{{ $pkg->quantity }} টি</strong> (@ ৳{{ number_format($pkg->price, 2) }})</small>
                                        </td>
                                        <td class="text-end fw-bold text-dark font-size-14">
                                            ৳{{ number_format($pkg->total_price, 2) }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success-light text-success fw-bold font-size-12 px-2 py-1">
                                                <i class="fa fa-check-circle me-1"></i>৳{{ number_format($pkg->advance_amount, 2) }} (১০%)
                                            </span>
                                            <div class="small text-muted mt-1 font-size-11">
                                                <strong>মেথড:</strong> {{ $pkg->payment_method }}
                                                @if($pkg->trx_number)
                                                    <br><span>Trx: <code>{{ $pkg->trx_number }}</code></span>
                                                @endif
                                                @if($pkg->pay_from_number)
                                                    <br><span>From: {{ $pkg->pay_from_number }}</span>
                                                @endif
                                            </div>
                                            @if($pkg->screenshot)
                                                <a href="{{ asset('upload/payment/' . $pkg->screenshot) }}" target="_blank" class="btn btn-xs btn-outline-info mt-1">
                                                    <i class="fa fa-image me-1"></i> স্ক্রিনশট দেখুন
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($pkg->agent_status == 'delivered' || $pkg->due_amount <= 0)
                                                <span class="badge bg-success text-white"><i class="fa fa-check me-1"></i>পরিশোধিত</span>
                                                @if($pkg->collected_cash_by_agent > 0)
                                                    <div class="small text-success mt-1">ক্যাশ আদায়: ৳{{ number_format($pkg->collected_cash_by_agent, 2) }}</div>
                                                @endif
                                            @else
                                                <div class="fw-bold text-danger font-size-15">
                                                    ৳{{ number_format($pkg->due_amount, 2) }}
                                                </div>
                                                <small class="text-muted font-size-11">পয়েন্টে প্রদেয়</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($pkg->agent_status == 'delivered')
                                                <span class="badge bg-success px-3 py-1 font-size-11 rounded-pill">
                                                    <i class="fa fa-check-circle me-1"></i> ডেলিভারি সম্পন্ন
                                                </span>
                                                <div class="small text-muted mt-1 font-size-10">
                                                    {{ $pkg->agent_collected_at ? \Carbon\Carbon::parse($pkg->agent_collected_at)->format('d M, h:i A') : '' }}
                                                </div>
                                            @elseif($pkg->agent_status == 'accepted' || $pkg->agent_status == 'ready_for_collection')
                                                <span class="badge bg-info text-white px-3 py-1 font-size-11 rounded-pill mb-1">
                                                    <i class="fa fa-hourglass-half me-1"></i> একসেপ্টেড (প্রস্তুত)
                                                </span>
                                                <div class="small text-muted font-size-11">গ্রাহকের আগমনের অপেক্ষায়</div>
                                            @else
                                                <span class="badge bg-warning text-dark px-3 py-1 font-size-11 rounded-pill">
                                                    <i class="fa fa-clock-o me-1"></i> পেন্ডিং (একসেপ্ট করুন)
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            @if($pkg->agent_status == 'pending')
                                                <form action="{{ route('agent.bazaar_orders.accept', $pkg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি এই অর্ডারের ১০% অগ্রিম যাচাই করেছেন এবং এটি একসেপ্ট করতে চান?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-sm py-1 fw-bold shadow-sm">
                                                        <i class="fa fa-check me-1"></i> একসেপ্ট করুন
                                                    </button>
                                                </form>
                                            @elseif($pkg->agent_status == 'accepted' || $pkg->agent_status == 'ready_for_collection')
                                                <button type="button" class="btn btn-success btn-sm py-1 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#collectBazaarModal{{ $pkg->id }}">
                                                    <i class="fa fa-money me-1"></i> বাকি ৯০% ক্যাশ গ্রহণ ও ডেলিভারি
                                                </button>
                                            @else
                                                <span class="text-success fw-bold font-size-12">
                                                    <i class="fa fa-check-double text-success me-1"></i> মাল বুঝিয়ে দেওয়া হয়েছে
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- Modal: Collect Remaining 90% Cash & Handover Goods --}}
                                    <div class="modal fade" id="collectBazaarModal{{ $pkg->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content text-start">
                                                <form action="{{ route('agent.bazaar_orders.deliver', $pkg->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title fw-bold">
                                                            <i class="fa fa-money me-2"></i> বাকি ৯০% ক্যাশ রিসিভ ও পণ্য ডেলিভারি কনফার্ম
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="alert alert-info py-2 font-size-13 mb-3">
                                                            <i class="fa fa-info-circle me-1"></i> কার্ডহোল্ডারকে প্যাকেজের সকল পণ্য বুঝিয়ে দিয়ে অবশিষ্ট ৯০% ক্যাশ টাকা গ্রহণ করুন। কনফার্ম করার সাথে সাথে লোকাল স্টক সমন্বয় হবে এবং অ্যাডমিন প্যানেলে জমা হবে।
                                                        </div>

                                                        <div class="bg-light p-3 rounded-3 mb-3 font-size-13 border">
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>কার্ড নম্বর:</span> <strong class="text-primary font-monospace fs-6">{{ $userCardNo }}</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>গ্রাহকের নাম:</span> <strong>{{ optional($pkg->user)->name ?? 'গ্রাহক' }} ({{ optional($pkg->user)->phone ?? '' }})</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>প্যাকেজ:</span> <strong>{{ $pkg->package_title }} ({{ $pkg->quantity }} টি)</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span>সর্বমোট মূল্য:</span> <strong>৳{{ number_format($pkg->total_price, 2) }}</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-1 text-success">
                                                                <span>১০% অগ্রিম পরিশোধিত:</span> <strong>৳{{ number_format($pkg->advance_amount, 2) }}</strong>
                                                            </div>
                                                            <div class="d-flex justify-content-between border-top pt-1 text-danger fs-6 fw-bold">
                                                                <span>বাকি পরিশোধযোগ্য (Due):</span> <span>৳{{ number_format($pkg->due_amount, 2) }}</span>
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold text-dark">
                                                                আদায়কীর্ত ক্যাশ টাকা (Collected Cash Amount) <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="input-group">
                                                                <span class="input-group-text bg-success text-white fw-bold">৳</span>
                                                                <input type="number" step="0.01" name="collected_cash" class="form-control form-control-lg fw-bold text-success" 
                                                                       value="{{ $pkg->due_amount }}" required>
                                                            </div>
                                                            <small class="text-muted">গ্রাহকের নিকট থেকে বাকি ৯০% বাবদ যে টাকা ক্যাশ বুঝে পেয়েছেন তা লিখুন।</small>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">পণ্য গ্রহণকারীর নাম <span class="text-danger">*</span></label>
                                                            <input type="text" name="collected_by" class="form-control" value="{{ optional($pkg->user)->name ?? '' }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">মন্তব্য ও প্রাপ্তি স্বীকার</label>
                                                            <input type="text" name="remarks" class="form-control" value="প্যাকেজের সকল পণ্য সঠিক ও ভালো অবস্থায় বুঝিয়া পাইলাম।" placeholder="যেমন: পণ্য বুঝিয়া পাইলাম">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                                                        <button type="submit" class="btn btn-success fw-bold px-4">
                                                            <i class="fa fa-check-double me-1"></i> বাকি ক্যাশ গ্রহণ নিশ্চিত করুন ও ডেলিভারি সম্পন্ন করুন
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="fa fa-shopping-basket fa-2x mb-2 d-block text-secondary opacity-50"></i>
                                            আপনার এজেন্ট পয়েন্টের জন্য কোনো প্যাকেজ অর্ডার পাওয়া যায়নি।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Custom Monthly Market Requests (Grocery Item List) -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-0">
                            <i class="fa fa-list-ul text-primary me-2"></i>কাস্টম মাসিক বাজার চাহিদা রিকোয়েস্টসমূহ (Custom Grocery Requests)
                        </h5>
                        <small class="text-muted">যেসব কার্ডহোল্ডার চাল, ডাল, তেল ইত্যাদি কাস্টম তালিকা দিয়ে আবেদন করেছেন।</small>
                    </div>
                    <span class="badge bg-primary fs-6">{{ $orders->total() }} টি রিকোয়েস্ট</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted font-size-12 text-uppercase">
                                <tr>
                                    <th class="ps-3">রিকোয়েস্ট নং ও তারিখ</th>
                                    <th>কার্ডহোল্ডার তথ্য</th>
                                    <th>অনুরোধকৃত পণ্য ও স্টক</th>
                                    <th class="text-end">মোট আনুমানিক মূল্য</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                    <th class="text-end pe-3">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-primary font-size-14">{{ $order->request_no }}</div>
                                        <div class="text-muted font-size-11">
                                            {{ $order->month }} {{ $order->year }} | {{ date('d M, Y', strtotime($order->request_date ?? $order->created_at)) }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark text-warning me-1 font-monospace">{{ $order->card_number }}</span>
                                        <span class="fw-bold text-dark font-size-13">{{ optional($order->user)->name ?? 'Customer' }}</span>
                                        <div class="text-muted font-size-11 mt-1">
                                            <i class="fa fa-phone me-1 text-success"></i> {{ optional($order->user)->phone ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @foreach($order->items as $item)
                                                @php
                                                    $avail = $stockMap[$item->product_name] ?? 0;
                                                    $hasStock = ($avail >= $item->quantity);
                                                @endphp
                                                <div class="font-size-12 d-flex align-items-center gap-1">
                                                    <span class="fw-semibold text-dark">{{ $item->product_name }}:</span>
                                                    <span>{{ $item->quantity }} {{ $item->unit }}</span>
                                                    @if($order->status != 'completed')
                                                        @if($hasStock)
                                                            <span class="badge bg-success-light text-success font-size-10 py-0 ms-1" title="Current Point Stock: {{ $avail }}">
                                                                <i class="fa fa-check"></i> Stock Available
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger-light text-danger font-size-10 py-0 ms-1" title="Current Point Stock: {{ $avail }}">
                                                                <i class="fa fa-warning"></i> Stock Short (মজুত: {{ $avail }})
                                                            </span>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold text-dark font-size-14">৳{{ number_format($order->total_estimated_amount, 2) }}</div>
                                        <div class="text-muted font-size-11">{{ $order->items->count() }} টি পণ্য</div>
                                    </td>
                                    <td class="text-center">
                                        @if($order->status == 'completed')
                                            <span class="badge bg-success px-3 py-1 font-size-11 rounded-pill">
                                                <i class="fa fa-check-circle me-1"></i> Delivered
                                            </span>
                                        @elseif($order->status == 'ready_for_collection')
                                            <span class="badge text-white px-3 py-1 font-size-11 rounded-pill" style="background-color: #6f42c1;">
                                                <i class="fa fa-bell-o me-1"></i> Ready for Collection
                                            </span>
                                        @elseif($order->status == 'approved' || $order->status == 'processing')
                                            <span class="badge bg-primary px-3 py-1 font-size-11 rounded-pill">
                                                <i class="fa fa-cogs me-1"></i> Processing
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark px-3 py-1 font-size-11 rounded-pill">
                                                <i class="fa fa-clock-o me-1"></i> Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        @if($order->status == 'completed')
                                            <span class="text-success font-size-12 fw-semibold">
                                                <i class="fa fa-check-circle"></i> সরবরাহ সম্পন্ন
                                            </span>
                                        @elseif($order->status == 'ready_for_collection')
                                            <button type="button" class="btn btn-success btn-sm font-size-12 fw-semibold shadow-sm" 
                                                    data-bs-toggle="modal" data-bs-target="#deliveryModal{{ $order->id }}">
                                                <i class="fa fa-handshake-o me-1"></i> পণ্য ডেলিভারি করুন
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-outline-primary btn-sm font-size-12" 
                                                    data-bs-toggle="modal" data-bs-target="#processOrderModal{{ $order->id }}">
                                                <i class="fa fa-check me-1"></i> প্রসেস / প্রস্তুত করুন
                                            </button>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal: Process Custom Order -->
                                <div class="modal fade" id="processOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-start">
                                            <form action="{{ route('agent.orders.process', $order->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header bg-primary-light">
                                                    <h5 class="modal-title fw-bold text-dark">
                                                        <i class="fa fa-cogs text-primary me-2"></i> অর্ডার প্রস্তুত ও নোটিফিকেশন: {{ $order->request_no }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">স্ট্যাটাস নির্ধারণ <span class="text-danger">*</span></label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="approved" {{ $order->status == 'approved' ? 'selected' : '' }}>১. Approve (অর্ডার অনুমোদন করুন)</option>
                                                            <option value="ready_for_collection" selected>২. Ready for Collection (পণ্য সংগ্রহে প্রস্তুত)</option>
                                                            <option value="processing">৩. In Processing (প্রস্তুত চলছে)</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">গ্রাহকের জন্য নির্দেশনা</label>
                                                        <textarea name="collection_instruction" rows="2" class="form-control" 
                                                                  placeholder="আপনার মাসিক বাজার প্রস্তুত রয়েছে। অনুগ্রহ করে {{ $point->name }} পয়েন্ট থেকে কার্ড দেখিয়ে আপনার পণ্য সংগ্রহ করুন।"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">বাতিল</button>
                                                    <button type="submit" class="btn btn-primary fw-semibold">আপডেট করুন</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal: Confirm Delivery Custom Order -->
                                <div class="modal fade" id="deliveryModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-start">
                                            <form action="{{ route('agent.orders.delivery', $order->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title fw-bold text-white">
                                                        <i class="fa fa-handshake-o me-2 text-white"></i> কার্ডহোল্ডারকে পণ্য ডেলিভারি কনফার্মেশন
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="alert alert-success py-2 font-size-13 mb-3">
                                                        <i class="fa fa-check-circle me-1"></i> কার্ডহোল্ডার উপস্থিত হয়েছেন। পণ্য বুঝিয়ে দিয়ে ডেলিভারি কনফার্ম করুন।
                                                    </div>
                                                    <div class="bg-light p-3 rounded-3 mb-3 font-size-13">
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span>অর্ডার নং:</span> <strong>{{ $order->request_no }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span>কার্ড নম্বর:</span> <strong class="text-primary">{{ $order->card_number }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <span>গ্রাহকের নাম:</span> <strong>{{ optional($order->user)->name ?? 'Customer' }}</strong>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">ভেরিফিকেশন মাধ্যম <span class="text-danger">*</span></label>
                                                        <select name="verification_method" class="form-select" required>
                                                            <option value="physical_card">শারীরিক কার্ড প্রদর্শন (Physical Card Verified)</option>
                                                            <option value="otp_sms">মোবাইল নম্বর ও এসএমএস (Phone / SMS)</option>
                                                            <option value="cardholder_signature">গ্রাহকের স্বাক্ষর (Cardholder Signature)</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">পণ্য গ্রহণকারী ব্যক্তির নাম <span class="text-danger">*</span></label>
                                                        <input type="text" name="collected_by" class="form-control" value="{{ optional($order->user)->name ?? '' }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">মন্তব্য</label>
                                                        <input type="text" name="remarks" class="form-control" placeholder="যেমন: সকল পণ্য সঠিক পরিমাণে বুঝিয়া পাইলাম">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">বাতিল</button>
                                                    <button type="submit" class="btn btn-success fw-semibold">
                                                        <i class="fa fa-check-circle me-1"></i> ডেলিভারি নিশ্চিত করুন
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        আপনার এজেন্ট পয়েন্টের জন্য কোনো কাস্টম রিকোয়েস্ট পাওয়া যায়নি।
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($orders->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <span class="text-muted font-size-13">Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders</span>
                        {{ $orders->links() }}
                    </div>
                </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
