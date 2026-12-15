@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <h4 class="fw-bold text-dark mb-3"><i class="fa fa-arrows-alt text-primary me-2"></i> Product Sizes (প্রোডাক্ট সাইজ)</h4>

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">নতুন সাইজ যোগ করুন</h6>
                            <form action="{{ route('admin.ecommerce.sizes.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">সাইজের নাম (যেমন: S, M, L, XL, 42, 1kg) *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">শর্ট কোড</label>
                                    <input type="text" name="code" class="form-control" placeholder="যেমন: XL">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">ক্রম (Order)</label>
                                    <input type="number" name="order_num" class="form-control" value="0">
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">সংরক্ষণ করুন</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr><th>ক্রম</th><th>সাইজের নাম</th><th>কোড</th><th class="text-end">অ্যাকশন</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($sizes as $sz)
                                        <tr>
                                            <td>#{{ $sz->order_num }}</td>
                                            <td class="fw-bold">{{ $sz->name }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ $sz->code }}</span></td>
                                            <td class="text-end">
                                                <form action="{{ route('admin.ecommerce.sizes.destroy', $sz->id) }}" method="POST" class="d-inline" onsubmit="return confirm('মুছে ফেলবেন?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-4 text-muted">কোনো সাইজ নেই।</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
