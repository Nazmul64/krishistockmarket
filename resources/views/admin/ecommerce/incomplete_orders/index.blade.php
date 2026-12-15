@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h3 class="page-title text-dark fw-bold mb-1">
                        <i class="fa fa-phone-square text-danger me-2"></i>ইনকমপ্লিট অর্ডার (Incomplete Orders)
                    </h3>
                    <p class="text-muted mb-0">চেকআউট পেজে ফোন নম্বর দেওয়ার সাথে সাথে কাস্টমার ও পণ্যের তথ্য এখানে স্বয়ংক্রিয়ভাবে জমা হয়</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.ecommerce.orders') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-shopping-bag me-1"></i> অর্ডার হাব (Orders Hub)
                    </a>
                </div>
            </div>
        </div>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <i class="fa fa-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Status Filter Pills & Search -->
            <div class="box shadow-sm mb-3" style="border-radius: 12px;">
                <div class="box-body p-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.ecommerce.incomplete_orders', ['status' => 'incomplete']) }}"
                               class="btn btn-sm {{ $status === 'incomplete' ? 'btn-danger fw-bold' : 'btn-light border' }}">
                                Incomplete <span class="badge bg-white text-danger ms-1">{{ $counts['incomplete'] }}</span>
                            </a>
                            <a href="{{ route('admin.ecommerce.incomplete_orders', ['status' => 'contacted']) }}"
                               class="btn btn-sm {{ $status === 'contacted' ? 'btn-info text-white fw-bold' : 'btn-light border' }}">
                                Contacted <span class="badge bg-info text-white ms-1">{{ $counts['contacted'] }}</span>
                            </a>
                            <a href="{{ route('admin.ecommerce.incomplete_orders', ['status' => 'converted']) }}"
                               class="btn btn-sm {{ $status === 'converted' ? 'btn-success fw-bold' : 'btn-light border' }}">
                                Converted <span class="badge bg-success ms-1">{{ $counts['converted'] }}</span>
                            </a>
                            <a href="{{ route('admin.ecommerce.incomplete_orders', ['status' => 'all']) }}"
                               class="btn btn-sm {{ $status === 'all' ? 'btn-dark fw-bold' : 'btn-light border' }}">
                                All <span class="badge bg-secondary ms-1">{{ $counts['all'] }}</span>
                            </a>
                        </div>

                        <form method="GET" action="{{ route('admin.ecommerce.incomplete_orders') }}" class="d-flex gap-2">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="ফোন, নাম বা এলাকা খুঁজুন..." style="min-width: 210px;">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Incomplete Orders Table -->
            <div class="box shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background: #f8fafc; font-size: 12px; text-transform: uppercase;">
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th style="min-width: 190px;">কাস্টমার ও ফোন</th>
                                    <th style="min-width: 270px;">চেকআউটে থাকা পণ্যসমূহ</th>
                                    <th style="min-width: 160px;">জেলা / থানা ও ঠিকানা</th>
                                    <th>মোট মূল্য</th>
                                    <th>মাধ্যম ও সময়</th>
                                    <th>স্ট্যাটাস</th>
                                    <th class="text-end pe-3" style="min-width: 190px;">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $idx => $rec)
                                    @php
                                        $items = is_array($rec->items) ? $rec->items : [];
                                        $cleanPhone = preg_replace('/\D+/', '', (string) $rec->phone);
                                        $waPhone = str_starts_with($cleanPhone, '88') ? $cleanPhone : ('88' . $cleanPhone);
                                    @endphp
                                    <tr>
                                        <td class="ps-3 text-muted small">{{ $records->firstItem() + $idx }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $rec->name ?: 'নাম এখনো দেয়নি' }}</div>
                                            <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                                <a href="tel:{{ $rec->phone }}" class="fw-bold text-decoration-none font-monospace" style="color: #0f766e;">
                                                    <i class="fa fa-phone me-1"></i>{{ $rec->phone }}
                                                </a>
                                                <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="badge text-decoration-none" style="background: #25D366; color: #fff; font-size: 10px;">
                                                    <i class="fa fa-whatsapp"></i> WhatsApp
                                                </a>
                                            </div>
                                            @if($rec->email)
                                                <div class="small text-muted">{{ $rec->email }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @forelse($items as $it)
                                                <div class="d-flex align-items-center gap-2 mb-1 p-1 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                                    @if(!empty($it['image']))
                                                        <img src="{{ $it['image'] }}" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;" onerror="this.style.display='none'">
                                                    @else
                                                        <div class="d-flex align-items-center justify-content-center rounded" style="width: 40px; height: 40px; background: #e2e8f0; color: #64748b;">
                                                            <i class="fa fa-shopping-bag"></i>
                                                        </div>
                                                    @endif
                                                    <div class="small lh-sm">
                                                        <div class="fw-bold text-dark">{{ $it['name'] ?? 'Product' }}</div>
                                                        <div class="text-muted" style="font-size: 11px;">
                                                            ৳{{ number_format((float)($it['price'] ?? 0), 0) }} × {{ $it['qty'] ?? 1 }}
                                                            @if(!empty($it['size'])) <span class="badge bg-light text-dark border ms-1">{{ $it['size'] }}</span> @endif
                                                            @if(!empty($it['color'])) <span class="badge bg-light text-dark border ms-1">{{ $it['color'] }}</span> @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <span class="text-muted small">কার্টে পণ্যের তথ্য পাওয়া যায়নি</span>
                                            @endforelse
                                        </td>
                                        <td class="small">
                                            @if($rec->district || $rec->thana)
                                                <div class="fw-bold text-dark">
                                                    <i class="fa fa-map-marker text-danger me-1"></i>
                                                    {{ $rec->district ?: '-' }}@if($rec->thana), {{ $rec->thana }}@endif
                                                </div>
                                            @endif
                                            <div class="text-muted">{{ $rec->address ?: 'ঠিকানা এখনো দেয়নি' }}</div>
                                        </td>
                                        <td>
                                            <strong class="text-dark">৳ {{ number_format($rec->subtotal, 0) }}</strong>
                                        </td>
                                        <td class="small">
                                            <span class="badge" style="background: {{ $rec->source === 'app' ? '#2563eb' : '#0f766e' }}; color: #fff;">
                                                {{ $rec->source === 'app' ? 'MOBILE APP' : 'WEBSITE' }}
                                            </span>
                                            <div class="text-muted mt-1" style="font-size: 11px;">
                                                {{ $rec->updated_at->diffForHumans() }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($rec->status === 'converted')
                                                <span class="badge" style="background:#16a34a; color:#fff;">Converted</span>
                                                @if($rec->convertedOrder)
                                                    <div class="mt-1">
                                                        <a href="{{ route('admin.ecommerce.orders.show', $rec->converted_order_id) }}" class="small fw-bold">
                                                            {{ $rec->convertedOrder->order_number }}
                                                        </a>
                                                    </div>
                                                @endif
                                            @elseif($rec->status === 'contacted')
                                                <span class="badge" style="background:#0284c7; color:#fff;">Contacted</span>
                                            @elseif($rec->status === 'cancelled')
                                                <span class="badge" style="background:#64748b; color:#fff;">Cancelled</span>
                                            @else
                                                <span class="badge" style="background:#dc2626; color:#fff;">Incomplete</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end flex-wrap gap-1">
                                                @if($rec->status !== 'converted')
                                                    <form action="{{ route('admin.ecommerce.incomplete_orders.convert', $rec->id) }}" method="POST" onsubmit="return confirm('এই ইনকমপ্লিট অর্ডারটি মূল অর্ডারে কনভার্ট করতে চান?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-xs btn-success fw-bold" title="মূল অর্ডারে কনভার্ট করুন">
                                                            <i class="fa fa-check"></i> Convert
                                                        </button>
                                                    </form>
                                                    @if($rec->status !== 'contacted')
                                                        <form action="{{ route('admin.ecommerce.incomplete_orders.status', $rec->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="status" value="contacted">
                                                            <button type="submit" class="btn btn-xs btn-info text-white" title="কল করা হয়েছে চিহ্নিত করুন">
                                                                <i class="fa fa-phone"></i> Called
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                                <form action="{{ route('admin.ecommerce.incomplete_orders.destroy', $rec->id) }}" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-outline-danger" title="মুছে ফেলুন">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fa fa-check-circle fs-1 text-success d-block mb-2"></i>
                                            এই মুহূর্তে কোনো ইনকমপ্লিট অর্ডার নেই। কাস্টমার চেকআউট পেজে ফোন নম্বর দিলেই এখানে জমা হবে!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($records->hasPages())
                    <div class="box-footer bg-white">
                        {{ $records->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
