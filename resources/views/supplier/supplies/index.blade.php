@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
    <div class="content-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="page-title">আমার সরবরাহকৃত পণ্যের তালিকা ও স্ট্যাটাস ট্র্যাকিং</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('supplier.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                    <li class="breadcrumb-item active">পণ্য সরবরাহ তালিকা</li>
                </ol>
            </div>
            <div>
                <a href="{{ route('supplier.supplies.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus me-1"></i> নতুন পণ্য চালান এন্ট্রি</a>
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

        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="box-header with-border d-flex justify-content-between align-items-center">
                        <h4 class="box-title">সরবরাহকৃত চালানের বিবরণ ও এজেন্টের প্রাপ্তি রিপোর্ট</h4>
                        <div>
                            <span class="badge bg-warning text-dark me-1">পেন্ডিং: {{ $supplies->where('status', 'pending')->count() }}</span>
                            <span class="badge bg-info text-white me-1">এজেন্টে ট্রানজিট: {{ $supplies->where('status', 'dispatched_to_agent')->count() }}</span>
                            <span class="badge bg-success text-white">গৃহীত/অনুমোদিত: {{ $supplies->whereIn('status', ['received_by_agent', 'approved'])->count() }}</span>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle" id="example1">
                                <thead class="bg-dark text-white text-center">
                                    <tr>
                                        <th style="width: 120px;">চালান নং</th>
                                        <th>পণ্যের নাম</th>
                                        <th>পরিমাণ</th>
                                        <th>প্রতি ইউনিট রেট</th>
                                        <th>মোট মূল্য</th>
                                        <th>তারিখ</th>
                                        <th>সংযুক্ত ফাইল</th>
                                        <th style="min-width: 250px;">ডেলিভারি স্ট্যাটাস ও এজেন্টের মন্তব্য</th>
                                        <th style="width: 130px;">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($supplies as $sup)
                                        <tr>
                                            <td class="text-center">
                                                <strong class="text-primary">{{ $sup->invoice_no }}</strong>
                                                <br>
                                                <small class="text-muted">#{{ $sup->id }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary text-white fs-6">{{ $sup->product_name }}</span>
                                                @if($sup->category)
                                                    <div class="text-muted small mt-1"><i class="fa fa-tag"></i> {{ $sup->category }}</div>
                                                @endif
                                            </td>
                                            <td class="text-center fw-bold">
                                                {{ floatval($sup->quantity) }} {{ $sup->unit }}
                                                @if($sup->received_quantity && $sup->received_quantity != $sup->quantity)
                                                    <div class="text-danger small">(গৃহীত: {{ floatval($sup->received_quantity) }} {{ $sup->unit }})</div>
                                                @endif
                                            </td>
                                            <td class="text-end">৳{{ number_format($sup->rate, 2) }}</td>
                                            <td class="text-end fw-bold text-success fs-6">৳{{ number_format($sup->total_amount, 2) }}</td>
                                            <td class="text-center small">{{ \Carbon\Carbon::parse($sup->supply_date)->format('d M, Y') }}</td>
                                            <td class="text-center">
                                                @if($sup->invoice_file)
                                                    <a href="{{ asset($sup->invoice_file) }}" target="_blank" class="btn btn-xs btn-outline-info">
                                                        <i class="fa fa-file-text-o"></i> ফাইল
                                                    </a>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($sup->status == 'pending')
                                                    <span class="badge bg-warning text-dark"><i class="fa fa-clock-o"></i> পেন্ডিং (অ্যাডমিন অনুমোদনের অপেক্ষায়)</span>
                                                    <div class="small text-muted mt-1">অ্যাডমিন ভেরিফাই করে পয়েন্টে পাঠাবেন</div>
                                                @elseif($sup->status == 'dispatched_to_agent')
                                                    <span class="badge bg-info text-white"><i class="fa fa-truck"></i> এজেন্ট পয়েন্টে পাঠানো হয়েছে</span>
                                                    <div class="small mt-1">
                                                        <strong>গন্তব্য পয়েন্ট:</strong> {{ $sup->agentPoint->name ?? 'এজেন্ট পয়েন্ট' }}
                                                        <br>
                                                        <span class="text-muted"><i class="fa fa-calendar"></i> {{ $sup->dispatched_at ? \Carbon\Carbon::parse($sup->dispatched_at)->format('d M, Y') : '' }}</span>
                                                    </div>
                                                    <div class="badge bg-light text-primary border mt-1"><i class="fa fa-hourglass-half"></i> এজেন্টের মাল বুঝে পাওয়ার অপেক্ষায়</div>
                                                @elseif($sup->status == 'received_by_agent')
                                                    <span class="badge bg-success text-white"><i class="fa fa-check-circle"></i> এজেন্ট কর্তৃক গৃহীত ও নিশ্চিত</span>
                                                    @if($sup->agent_receive_note)
                                                        <div class="mt-2 p-2 rounded" style="background: #e8f5e9; border-left: 4px solid #2e7d32;">
                                                            <div class="text-success fw-bold" style="font-size: 11px;">
                                                                <i class="fa fa-commenting"></i> এজেন্টের প্রাপ্তি স্বীকার ও মন্তব্য:
                                                            </div>
                                                            <div class="text-dark fw-bold" style="font-size: 13px;">
                                                                "{{ $sup->agent_receive_note }}"
                                                            </div>
                                                            <div class="text-muted mt-1" style="font-size: 11px;">
                                                                <span><i class="fa fa-map-marker text-danger"></i> {{ $sup->agentPoint->name ?? 'এজেন্ট পয়েন্ট' }}</span> &bull;
                                                                <span>গৃহীত: <strong>{{ floatval($sup->received_quantity ?? $sup->quantity) }} {{ $sup->unit }}</strong></span>
                                                                @if($sup->agent_received_at)
                                                                    &bull; <span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($sup->agent_received_at)->format('d M, Y h:i A') }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                @elseif($sup->status == 'approved')
                                                    <span class="badge bg-success text-white"><i class="fa fa-check"></i> সেন্ট্রাল ওয়্যারহাউজে অনুমোদিত</span>
                                                @else
                                                    <span class="badge bg-danger text-white"><i class="fa fa-times"></i> বাতিল/প্রত্যাখ্যাত</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('supplier.invoice.print', $sup->id) }}" target="_blank" class="btn btn-xs btn-outline-secondary w-100 mb-1">
                                                    <i class="fa fa-print"></i> চালান প্রিন্ট
                                                </a>
                                                <button type="button" class="btn btn-xs btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#trackModal{{ $sup->id }}">
                                                    <i class="fa fa-road"></i> ট্র্যাকিং
                                                </button>
                                            </td>
                                        </tr>

                                        {{-- Tracking Modal --}}
                                        <div class="modal fade" id="trackModal{{ $sup->id }}" tabindex="-1" aria-labelledby="trackModalLabel{{ $sup->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-dark text-white">
                                                        <h5 class="modal-title" id="trackModalLabel{{ $sup->id }}">
                                                            <i class="fa fa-map-signs"></i> চালান ট্র্যাকিং: {{ $sup->invoice_no }}
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3 text-center border-bottom pb-2">
                                                            <h5>{{ $sup->product_name }}</h5>
                                                            <span class="badge bg-primary fs-6">{{ floatval($sup->quantity) }} {{ $sup->unit }} | ৳{{ number_format($sup->total_amount, 2) }}</span>
                                                        </div>

                                                        <div class="tracking-list p-2">
                                                            {{-- Step 1 --}}
                                                            <div class="d-flex align-items-start mb-3">
                                                                <div class="me-3">
                                                                    <span class="badge bg-success rounded-circle p-2"><i class="fa fa-check"></i></span>
                                                                </div>
                                                                <div>
                                                                    <strong class="text-success">১. চালান ও পণ্য এন্ট্রি সম্পন্ন</strong>
                                                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($sup->created_at)->format('d M, Y h:i A') }}</div>
                                                                    <div class="small">সাপ্লায়ার কর্তৃক চালান সাবমিট করা হয়েছে।</div>
                                                                </div>
                                                            </div>

                                                            {{-- Step 2 --}}
                                                            <div class="d-flex align-items-start mb-3">
                                                                <div class="me-3">
                                                                    @if(in_array($sup->status, ['dispatched_to_agent', 'received_by_agent', 'approved']))
                                                                        <span class="badge bg-success rounded-circle p-2"><i class="fa fa-check"></i></span>
                                                                    @else
                                                                        <span class="badge bg-secondary rounded-circle p-2"><i class="fa fa-clock-o"></i></span>
                                                                    @endif
                                                                </div>
                                                                <div>
                                                                    <strong class="{{ in_array($sup->status, ['dispatched_to_agent', 'received_by_agent', 'approved']) ? 'text-success' : 'text-muted' }}">
                                                                        ২. এডমিন অনুমোদন ও এজেন্ট পয়েন্টে প্রেরণ
                                                                    </strong>
                                                                    @if($sup->agentPoint)
                                                                        <div class="small text-dark fw-bold">বরাদ্দকৃত পয়েন্ট: {{ $sup->agentPoint->name }} ({{ $sup->agentPoint->district ?? '' }})</div>
                                                                        <div class="small text-muted">{{ $sup->dispatched_at ? \Carbon\Carbon::parse($sup->dispatched_at)->format('d M, Y h:i A') : '' }}</div>
                                                                    @else
                                                                        <div class="small text-muted">অ্যাডমিন পর্যালোচনার অপেক্ষায়...</div>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            {{-- Step 3 --}}
                                                            <div class="d-flex align-items-start">
                                                                <div class="me-3">
                                                                    @if($sup->status == 'received_by_agent')
                                                                        <span class="badge bg-success rounded-circle p-2"><i class="fa fa-check-double"></i></span>
                                                                    @else
                                                                        <span class="badge bg-secondary rounded-circle p-2"><i class="fa fa-hourglass-half"></i></span>
                                                                    @endif
                                                                </div>
                                                                <div>
                                                                    <strong class="{{ $sup->status == 'received_by_agent' ? 'text-success' : 'text-muted' }}">
                                                                        ৩. এজেন্ট কর্তৃক পণ্য গ্রহণ ও প্রাপ্তি স্বীকার
                                                                    </strong>
                                                                    @if($sup->status == 'received_by_agent')
                                                                        <div class="small text-success fw-bold">{{ $sup->agent_received_at ? \Carbon\Carbon::parse($sup->agent_received_at)->format('d M, Y h:i A') : '' }}</div>
                                                                        <div class="p-2 mt-1 rounded bg-light border text-dark">
                                                                            <strong>মন্তব্য:</strong> "{{ $sup->agent_receive_note }}"
                                                                            <br>
                                                                            <small class="text-muted">গৃহীত পরিমাণ: {{ floatval($sup->received_quantity ?? $sup->quantity) }} {{ $sup->unit }}</small>
                                                                        </div>
                                                                    @else
                                                                        <div class="small text-muted">এজেন্ট পয়েন্টে মাল পৌঁছার পর প্রাপ্তি স্বীকার কমেন্ট দেখা যাবে।</div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">বন্ধ করুন</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                <i class="fa fa-folder-open-o fa-3x mb-2 d-block text-secondary"></i>
                                                আপনি এখনও কোন পণ্য সরবরাহ পোস্টিং করেননি।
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
