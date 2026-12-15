@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <h4 class="fw-bold text-dark mb-3"><i class="fa fa-paint-brush text-primary me-2"></i> Product Colors (প্রোডাক্ট কালার)</h4>

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">নতুন কালার যোগ করুন</h6>
                            <form action="{{ route('admin.ecommerce.colors.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">কালারের নাম (যেমন: Red, Black, Navy) *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">কালার কোড (Color Picker) *</label>
                                    <input type="color" name="hex_code" class="form-control form-control-color w-100" value="#007e8a" style="height: 44px;">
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
                                    <tr><th>ক্রম</th><th>কালার</th><th>নাম</th><th>Hex</th><th class="text-end">অ্যাকশন</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($colors as $cl)
                                        <tr>
                                            <td>#{{ $cl->order_num }}</td>
                                            <td><span class="d-inline-block rounded-circle border" style="width:26px;height:26px;background:{{ $cl->hex_code }};"></span></td>
                                            <td class="fw-bold">{{ $cl->name }}</td>
                                            <td><code>{{ $cl->hex_code }}</code></td>
                                            <td class="text-end">
                                                <form action="{{ route('admin.ecommerce.colors.destroy', $cl->id) }}" method="POST" class="d-inline" onsubmit="return confirm('মুছে ফেলবেন?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center py-4 text-muted">কোনো কালার নেই।</td></tr>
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
