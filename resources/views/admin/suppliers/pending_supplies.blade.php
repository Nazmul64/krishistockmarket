@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
<div class="container-full">
    <div class="content-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="page-title">সাপ্লায়ার পণ্য সরবরাহ ও এজেন্ট পয়েন্ট বরাদ্দ</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="mdi mdi-home-outline"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.suppliers.index') }}">সাপ্লায়ার তালিকা</a></li>
                    <li class="breadcrumb-item active">পণ্য সরবরাহ ব্যবস্থাপনা</li>
                </ol>
            </div>
            <div>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> সাপ্লায়ার তালিকা</a>
            </div>
        </div>
    </div>

    <section class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><i class="fa fa-check-circle"></i> সফল!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fa fa-exclamation-triangle"></i> নোটিশ:</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="box-header with-border d-flex justify-content-between align-items-center">
                        <h4 class="box-title">সাপ্লায়ারদের পণ্য সরবরাহ ও বিতরণ স্ট্যাটাস</h4>
                        <div>
                            <span class="badge bg-warning text-dark me-2">পেন্ডিং: {{ $supplies->where('status', 'pending')->count() }}</span>
                            <span class="badge bg-info text-white me-2">এজেন্টে প্রেরিত: {{ $supplies->where('status', 'dispatched_to_agent')->count() }}</span>
                            <span class="badge bg-success text-white">গৃহীত/অনুমোদিত: {{ $supplies->whereIn('status', ['received_by_agent', 'approved'])->count() }}</span>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle" id="example1">
                                <thead class="bg-dark text-white text-center">
                                    <tr>
                                        <th style="width: 110px;">চালান নং</th>
                                        <th>সাপ্লায়ার / প্রতিষ্ঠান</th>
                                        <th>পণ্য ও বিবরণ</th>
                                        <th>পরিমাণ</th>
                                        <th>দর ও মোট মূল্য</th>
                                        <th>তারিখ</th>
                                        <th>সংযুক্তি</th>
                                        <th style="min-width: 180px;">স্ট্যাটাস ও এজেন্টের স্বীকৃতি</th>
                                        <th style="width: 170px;">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($supplies as $sup)
                                        <tr>
                                            <td class="text-center">
                                                <span class="fw-bold text-primary">{{ $sup->invoice_no }}</span>
                                                <br>
                                                <small class="text-muted">#{{ $sup->id }}</small>
                                            </td>
                                            <td>
                                                <strong class="text-dark">{{ $sup->supplier->supplierProfile->company_name ?? ($sup->supplier->name ?? 'N/A') }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fa fa-user"></i> {{ $sup->supplier->name ?? '' }} | <i class="fa fa-phone"></i> {{ $sup->supplier->phone ?? '' }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary text-white fs-6">{{ $sup->product_name }}</span>
                                                @if($sup->category)
                                                    <div class="text-muted small mt-1"><i class="fa fa-tag"></i> {{ $sup->category }}</div>
                                                @endif
                                                @if($sup->delivery_note)
                                                    <div class="text-muted small fst-italic mt-1"><i class="fa fa-info-circle"></i> {{ Str::limit($sup->delivery_note, 40) }}</div>
                                                @endif
                                            </td>
                                            <td class="text-center fw-bold">
                                                {{ floatval($sup->quantity) }} {{ $sup->unit }}
                                                @if($sup->received_quantity && $sup->received_quantity != $sup->quantity)
                                                    <div class="text-danger small">(গৃহীত: {{ floatval($sup->received_quantity) }} {{ $sup->unit }})</div>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="small text-muted">@ ৳{{ number_format($sup->rate, 2) }}</div>
                                                <div class="fw-bold text-success fs-6">৳{{ number_format($sup->total_amount, 2) }}</div>
                                            </td>
                                            <td class="text-center small">
                                                {{ \Carbon\Carbon::parse($sup->supply_date)->format('d M, Y') }}
                                            </td>
                                            <td class="text-center">
                                                @if($sup->invoice_file)
                                                    <a href="{{ asset($sup->invoice_file) }}" target="_blank" class="btn btn-xs btn-outline-info" title="চালানের কপি দেখুন">
                                                        <i class="fa fa-paperclip"></i> ফাইল
                                                    </a>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($sup->status == 'pending')
                                                    <span class="badge bg-warning text-dark"><i class="fa fa-clock-o"></i> পেন্ডিং (অপেক্ষমাণ)</span>
                                                    <div class="small text-muted mt-1">ভেরিফিকেশন বা পয়েন্টে প্রেরণের অপেক্ষায়</div>
                                                @elseif($sup->status == 'dispatched_to_agent')
                                                    <span class="badge bg-info text-white"><i class="fa fa-truck"></i> এজেন্ট পয়েন্টে প্রেরিত</span>
                                                    <div class="small mt-1">
                                                        <strong>পয়েন্ট:</strong> {{ $sup->agentPoint->name ?? 'এজেন্ট পয়েন্ট' }}
                                                        <br>
                                                        <span class="text-muted"><i class="fa fa-calendar"></i> {{ $sup->dispatched_at ? \Carbon\Carbon::parse($sup->dispatched_at)->format('d M, Y') : '' }}</span>
                                                    </div>
                                                    <div class="badge bg-light text-primary border mt-1"><i class="fa fa-hourglass-half"></i> এজেন্টের স্বীকৃতির অপেক্ষায়</div>
                                                @elseif($sup->status == 'received_by_agent')
                                                    <span class="badge bg-success text-white"><i class="fa fa-check-circle"></i> এজেন্ট কর্তৃক গৃহীত</span>
                                                    @if($sup->agent_receive_note)
                                                        <div class="mt-2 p-2 rounded" style="background: #e8f5e9; border-left: 3px solid #2e7d32;">
                                                            <div class="text-success fw-bold" style="font-size: 11px;"><i class="fa fa-commenting"></i> এজেন্টের মন্তব্য:</div>
                                                            <div class="text-dark fw-bold" style="font-size: 12px;">"{{ $sup->agent_receive_note }}"</div>
                                                        </div>
                                                    @endif
                                                    <div class="small text-muted mt-1">
                                                        <i class="fa fa-map-marker text-danger"></i> {{ $sup->agentPoint->name ?? 'এজেন্ট পয়েন্ট' }} &bull;
                                                        <i class="fa fa-clock-o"></i> {{ $sup->agent_received_at ? \Carbon\Carbon::parse($sup->agent_received_at)->format('d M, Y h:i A') : '' }}
                                                    </div>
                                                @elseif($sup->status == 'approved')
                                                    <span class="badge bg-success text-white"><i class="fa fa-check"></i> সেন্ট্রাল ওয়্যারহাউজে অনুমোদিত</span>
                                                @else
                                                    <span class="badge bg-danger text-white"><i class="fa fa-times"></i> প্রত্যাখ্যাত (Rejected)</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($sup->status == 'pending')
                                                    <button type="button" class="btn btn-xs btn-primary w-100 mb-1" data-bs-toggle="modal" data-bs-target="#dispatchModal{{ $sup->id }}">
                                                        <i class="fa fa-paper-plane"></i> এজেন্ট পয়েন্টে পাঠান
                                                    </button>
                                                    <a href="{{ route('admin.suppliers.supply.approve', $sup->id) }}" class="btn btn-xs btn-outline-success w-100 mb-1" onclick="return confirm('এটি অনুমোদন করলে সরাসরি সেন্ট্রাল ওয়্যারহাউজ স্টকে যুক্ত হবে। এগিয়ে যাবেন?');">
                                                        <i class="fa fa-check"></i> সরাসরি অনুমোদন
                                                    </a>
                                                    <a href="{{ route('admin.suppliers.supply.reject', $sup->id) }}" class="btn btn-xs btn-outline-danger w-100" onclick="return confirm('আপনি কি নিশ্চিত যে এই সরবরাহটি রিজেক্ট করতে চান?');">
                                                        <i class="fa fa-times"></i> রিজেক্ট
                                                    </a>
                                                @elseif($sup->status == 'dispatched_to_agent')
                                                    <a href="{{ route('admin.suppliers.invoice.print', $sup->id) }}" target="_blank" class="btn btn-xs btn-outline-secondary w-100 mb-1">
                                                        <i class="fa fa-print"></i> চালান প্রিন্ট
                                                    </a>
                                                    <span class="badge bg-light text-muted w-100 border">ইন-ট্রানজিট</span>
                                                @else
                                                    <a href="{{ route('admin.suppliers.invoice.print', $sup->id) }}" target="_blank" class="btn btn-xs btn-secondary w-100">
                                                        <i class="fa fa-print"></i> প্রিন্ট ভিউ
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        {{-- Dispatch to Agent Modal --}}
                                        @if($sup->status == 'pending')
                                        <div class="modal fade" id="dispatchModal{{ $sup->id }}" tabindex="-1" aria-labelledby="dispatchModalLabel{{ $sup->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.suppliers.supply.dispatch_agent', $sup->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="dispatchModalLabel{{ $sup->id }}">
                                                                <i class="fa fa-truck"></i> এজেন্ট পয়েন্টে মাল প্রেরণ ও বরাদ্দ
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="alert alert-info py-2">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <strong>চালান নং:</strong> {{ $sup->invoice_no }} <br>
                                                                        <strong>সাপ্লায়ার:</strong> {{ $sup->supplier->supplierProfile->company_name ?? $sup->supplier->name }}
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <strong>পণ্য:</strong> {{ $sup->product_name }} <br>
                                                                        <strong>পরিমাণ:</strong> <span class="badge bg-success">{{ floatval($sup->quantity) }} {{ $sup->unit }}</span> | <strong>মোট:</strong> ৳{{ number_format($sup->total_amount, 2) }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row g-3">
                                                                <div class="col-md-12">
                                                                    <label class="form-label fw-bold">এজেন্ট পয়েন্ট নির্বাচন করুন <span class="text-danger">*</span></label>
                                                                    <select name="agent_point_id" class="form-select" required>
                                                                        <option value="">-- এজেন্ট পয়েন্ট সিলেক্ট করুন --</option>
                                                                        @foreach($agentPoints as $pt)
                                                                            <option value="{{ $pt->id }}">
                                                                                [{{ $pt->code }}] {{ $pt->name }} - {{ $pt->district ?? $pt->area }} ({{ $pt->contact_number }})
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <small class="text-muted">যে এজেন্ট পয়েন্টে সাপ্লায়ারের এই মাল পৌঁছাবে সেটি সিলেক্ট করুন।</small>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-bold">প্রেরণের তারিখ <span class="text-danger">*</span></label>
                                                                    <input type="date" name="dispatch_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-bold">গাড়ি / পরিবহন তথ্য</label>
                                                                    <input type="text" name="vehicle_info" class="form-control" placeholder="যেমন: পিকআপ / ট্রাক নং- ঢাকা মেট্রো-ন ১২-৩৪৫৬" value="{{ $sup->delivery_note }}">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-bold">ড্রাইভার / বাহকের নাম</label>
                                                                    <input type="text" name="driver_info" class="form-control" placeholder="যেমন: মো: রফিক">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-bold">ড্রাইভারের মোবাইল নম্বর</label>
                                                                    <input type="text" name="driver_mobile" class="form-control" placeholder="যেমন: 017XXXXXXXX">
                                                                </div>

                                                                <div class="col-md-12">
                                                                    <label class="form-label fw-bold">ডেলিভারি নোট ও বিশেষ নির্দেশনা</label>
                                                                    <textarea name="delivery_note" class="form-control" rows="2" placeholder="এজেন্ট পয়েন্টের উদ্দেশ্যে কোনো বিশেষ নির্দেশনা থাকলে লিখুন">{{ $sup->delivery_note }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                                                            <button type="submit" class="btn btn-success fw-bold">
                                                                <i class="fa fa-paper-plane"></i> নিশ্চিত করুন ও এজেন্ট পয়েন্টে পাঠান
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                <i class="fa fa-inbox fa-3x mb-2 d-block text-secondary"></i>
                                                কোন সরবরাহ রেকর্ড পাওয়া যায়নি!
                                            </td>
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
