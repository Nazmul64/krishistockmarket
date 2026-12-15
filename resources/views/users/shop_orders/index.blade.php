@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-shopping-bag text-success me-2"></i> আমার সুপার শপ অর্ডার হিস্ট্রি (My SuperShop Orders)
                    </h3>
                    <p class="text-muted mb-0 small">শুধুমাত্র আপনার নিজের ই-কমার্স / সুপার শপ অর্ডারের সম্পূর্ণ তালিকা</p>
                </div>
                <a href="{{ url('/our-products') }}" class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="fa fa-shopping-cart me-1"></i> নতুন কেনাকাটা করুন
                </a>
            </div>
        </div>

        <section class="content">
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #2563eb !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট অর্ডার</div>
                            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $summary['total_orders'] }} টি</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #059669 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">মোট কেনাকাটা</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">৳{{ number_format($summary['total_spent'], 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #16a34a !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">ডেলিভারি সম্পন্ন</div>
                            <h3 class="fw-bold text-success mb-0 mt-1">{{ $summary['delivered'] }} টি</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="box mb-0 rounded-4 shadow-sm border-0" style="border-left: 4px solid #d97706 !important;">
                        <div class="box-body p-3">
                            <div class="text-muted small fw-bold">চলমান অর্ডার</div>
                            <h3 class="fw-bold text-warning mb-0 mt-1">{{ $summary['pending'] }} টি</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box rounded-4 shadow-sm border-0">
                <div class="box-header with-border py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0 fw-bold">অর্ডার তালিকা</h4>
                    <form method="GET" action="{{ route('user.shop_orders.index') }}">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 170px;">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                </div>
                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-size-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">অর্ডার নম্বর ও তারিখ</th>
                                    <th>পণ্যসমূহ (Items)</th>
                                    <th>পেমেন্ট মাধ্যম</th>
                                    <th class="text-end">মোট মূল্য (৳)</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-primary">{{ $order->order_number }}</div>
                                            <small class="text-muted">{{ optional($order->created_at)->format('d M, Y h:i A') }}</small>
                                        </td>
                                        <td>
                                            @foreach($order->items as $it)
                                                <div class="small">
                                                    <strong>{{ $it->product_name ?? 'Product' }}</strong> × {{ $it->quantity ?? 1 }}
                                                    <span class="text-muted">(৳{{ number_format((float)($it->total_price ?? $it->subtotal ?? 0), 0) }})</span>
                                                </div>
                                            @endforeach
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border text-uppercase">{{ $order->payment_method ?: 'COD' }}</span>
                                            <small class="text-muted d-block">{{ ucfirst((string)$order->payment_status) }}</small>
                                        </td>
                                        <td class="text-end fw-bold text-success">৳{{ number_format((float)$order->total_amount, 0) }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $order->order_status === 'delivered' ? 'bg-success' : ($order->order_status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                {{ ucfirst((string)$order->order_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa fa-shopping-bag fs-2 mb-2"></i>
                                            <p class="mb-0">আপনার এখনো কোনো সুপার শপ অর্ডার নেই।</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($orders->hasPages())
                    <div class="box-footer p-3">{{ $orders->links() }}</div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
