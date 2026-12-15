@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-map-signs text-success me-2"></i> জমি ক্রয়-বিক্রয় আবেদনসমূহ (ক্রেতা ও বিক্রেতা)
                    </h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> ড্যাশবোর্ড</a></li>
                                <li class="breadcrumb-item active" aria-current="page">জমি ক্রয়-বিক্রয় (ক্রেতা ও বিক্রেতা)</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <span class="badge bg-warning text-dark px-3 py-2 font-size-14 rounded-pill">
                    অপেক্ষমান আবেদন: {{ $counts['pending'] }} টি
                </span>
            </div>
        </div>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4 p-3" style="border-left: 4px solid #10b981 !important;">
                    <i class="fa fa-check-circle me-1 text-success"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Buyer vs Seller Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4 col-12">
                    <a href="{{ route('admin.land_trade.index', ['role' => 'all']) }}" class="text-decoration-none">
                        <div class="box mb-0 shadow-sm rounded-4 border {{ $role === 'all' ? 'border-dark' : '' }}" style="border-left: 5px solid #334155 !important;">
                            <div class="box-body p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold">মোট জমি ক্রয়-বিক্রয় আবেদন</div>
                                    <h3 class="fw-bold text-dark mb-0 mt-1">{{ $counts['all'] }}</h3>
                                </div>
                                <span class="avatar avatar-lg rounded-circle bg-light text-dark"><i class="fa fa-list font-size-20"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-12">
                    <a href="{{ route('admin.land_trade.index', ['role' => 'buyer']) }}" class="text-decoration-none">
                        <div class="box mb-0 shadow-sm rounded-4 border {{ $role === 'buyer' ? 'border-primary' : '' }}" style="border-left: 5px solid #2563eb !important;">
                            <div class="box-body p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold">ক্রেতা আবেদন (জমি কিনতে চায়)</div>
                                    <h3 class="fw-bold text-primary mb-0 mt-1">{{ $counts['buyer'] }}</h3>
                                </div>
                                <span class="avatar avatar-lg rounded-circle bg-primary-light text-primary"><i class="fa fa-shopping-bag font-size-20"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-12">
                    <a href="{{ route('admin.land_trade.index', ['role' => 'seller']) }}" class="text-decoration-none">
                        <div class="box mb-0 shadow-sm rounded-4 border {{ $role === 'seller' ? 'border-success' : '' }}" style="border-left: 5px solid #059669 !important;">
                            <div class="box-body p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold">বিক্রেতা আবেদন (কোম্পানির কাছে বিক্রি করবে)</div>
                                    <h3 class="fw-bold text-success mb-0 mt-1">{{ $counts['seller'] }}</h3>
                                </div>
                                <span class="avatar avatar-lg rounded-circle bg-success-light text-success"><i class="fa fa-handshake-o font-size-20"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="box rounded-4 shadow-sm border-0">
                <div class="box-header with-border py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $role === 'all' ? 'active' : '' }}" href="{{ route('admin.land_trade.index', ['role' => 'all']) }}">সব ({{ $counts['all'] }})</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $role === 'buyer' ? 'active' : '' }}" href="{{ route('admin.land_trade.index', ['role' => 'buyer']) }}">ক্রেতা — জমি ক্রয় ({{ $counts['buyer'] }})</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $role === 'seller' ? 'active' : '' }}" href="{{ route('admin.land_trade.index', ['role' => 'seller']) }}">বিক্রেতা — জমি বিক্রয় ({{ $counts['seller'] }})</a>
                        </li>
                    </ul>

                    <form action="{{ route('admin.land_trade.index') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
                        <input type="hidden" name="role" value="{{ $role }}">
                        <select name="source_platform" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 130px;">
                            <option value="">সকল সোর্স</option>
                            <option value="website" {{ $source === 'website' ? 'selected' : '' }}>Website</option>
                            <option value="app" {{ $source === 'app' ? 'selected' : '' }}>Mobile App</option>
                        </select>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 140px;">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>অপেক্ষমান</option>
                            <option value="contacted" {{ $status === 'contacted' ? 'selected' : '' }}>যোগাযোগ হয়েছে</option>
                            <option value="verified" {{ $status === 'verified' ? 'selected' : '' }}>যাচাইকৃত</option>
                            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>সম্পন্ন</option>
                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>বাতিল</option>
                        </select>
                        <div class="input-group input-group-sm" style="width: 220px;">
                            <input type="text" name="search" class="form-control" placeholder="নাম, ফোন, জেলা, দাগ..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-size-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ধরন ও কোড</th>
                                    <th>আবেদনকারী ও ফোন</th>
                                    <th>জমির ধরন ও অবস্থান</th>
                                    <th>পরিমাণ ও মূল্য/বাজেট</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>তারিখ</th>
                                    <th class="text-end pe-4">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $item)
                                    <tr>
                                        <td class="ps-4">
                                            @if($item->role_type === 'seller')
                                                <span class="badge bg-success px-2 py-1"><i class="fa fa-handshake-o me-1"></i> বিক্রেতা (বিক্রি)</span>
                                            @else
                                                <span class="badge bg-primary px-2 py-1"><i class="fa fa-shopping-bag me-1"></i> ক্রেতা (ক্রয়)</span>
                                            @endif
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark border font-size-10">{{ $item->request_code }}</span>
                                                @if($item->source_platform === 'app')
                                                    <span class="badge bg-dark text-white font-size-10"><i class="fa fa-mobile me-1"></i> App</span>
                                                @else
                                                    <span class="badge bg-light text-dark border font-size-10"><i class="fa fa-globe me-1"></i> Web</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item->name }}</div>
                                            <a href="tel:{{ $item->phone }}" class="text-success fw-bold text-decoration-none"><i class="fa fa-phone me-1"></i>{{ $item->phone }}</a>
                                            @if($item->address)
                                                <small class="text-muted d-block text-truncate" style="max-width: 180px;">{{ $item->address }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item->land_type ?: 'জমি / প্লট' }}</div>
                                            <small class="text-muted d-block">
                                                {{ collect([$item->district, $item->upazila, $item->mouza])->filter()->implode(', ') ?: ($item->land_location ?: 'N/A') }}
                                            </small>
                                            @if($item->dag_number || $item->khatian_number)
                                                <small class="text-primary d-block">দাগ: {{ $item->dag_number ?: '-' }} | খতিয়ান: {{ $item->khatian_number ?: '-' }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">জমি: {{ $item->land_area ?: 'N/A' }}</div>
                                            <div class="fw-bold text-success">{{ $item->role_type === 'seller' ? 'বিক্রয় মূল্য:' : 'বাজেট:' }} {{ $item->expected_price ?: 'আলোচনা সাপেক্ষে' }}</div>
                                        </td>
                                        <td>{!! $item->status_badge !!}</td>
                                        <td class="small text-muted">{{ $item->created_at->format('d M, Y h:i A') }}</td>
                                        <td class="text-end pe-4" style="white-space: nowrap;">
                                            <button type="button" class="btn btn-xs btn-outline-info me-1 view-land-btn"
                                                data-bs-toggle="modal" data-bs-target="#landTradeModal"
                                                data-item='@json($item)'>
                                                <i class="fa fa-eye"></i> বিস্তারিত
                                            </button>
                                            <form action="{{ route('admin.land_trade.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('এই আবেদনটি মুছে ফেলতে চান?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fa fa-map-o fs-2 mb-2"></i>
                                            <p class="mb-0">কোনো জমি ক্রয়-বিক্রয় আবেদন পাওয়া যায়নি।</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($requests->hasPages())
                    <div class="box-footer p-3">{{ $requests->links() }}</div>
                @endif
            </div>
        </section>
    </div>
</div>

<!-- Details & Status Modal -->
<div class="modal fade" id="landTradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h5 class="modal-title fw-bold text-dark"><i class="fa fa-map-marker text-success me-2"></i> জমি ক্রয়-বিক্রয় আবেদনের বিবরণী</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="landModalBody"></div>
                <form id="landStatusForm" method="POST" action="" class="mt-4 pt-3 border-top">
                    @csrf
                    <h6 class="fw-bold text-dark mb-2">স্ট্যাটাস ও অফিস নোট আপডেট:</h6>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="status" id="landStatusSelect" class="form-select">
                                <option value="pending">অপেক্ষমান (Pending)</option>
                                <option value="contacted">যোগাযোগ হয়েছে (Contacted)</option>
                                <option value="verified">যাচাইকৃত (Verified)</option>
                                <option value="completed">সম্পন্ন (Completed)</option>
                                <option value="rejected">বাতিল (Rejected)</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="admin_notes" id="landAdminNotes" class="form-control" placeholder="অফিস মন্তব্য লিখুন...">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">সংরক্ষণ</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bodyEl = document.getElementById('landModalBody');
    const formEl = document.getElementById('landStatusForm');
    const statusEl = document.getElementById('landStatusSelect');
    const notesEl = document.getElementById('landAdminNotes');

    document.querySelectorAll('.view-land-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const item = JSON.parse(this.dataset.item);
            formEl.action = `{{ url('/admin/land-trade-requests/status') }}/${item.id}`;
            statusEl.value = item.status || 'pending';
            notesEl.value = item.admin_notes || '';

            const roleBadge = item.role_type === 'seller'
                ? '<span class="badge bg-success">বিক্রেতা (কোম্পানির কাছে জমি বিক্রি)</span>'
                : '<span class="badge bg-primary">ক্রেতা (জমি ক্রয় আবেদন)</span>';

            bodyEl.innerHTML = `
                <div class="row g-3">
                    <div class="col-md-6"><small class="text-muted d-block">ধরন ও কোড:</small>${roleBadge} <strong class="ms-1">${item.request_code}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">প্ল্যাটফর্ম:</small><strong>${item.source_platform === 'app' ? 'Mobile App' : 'Website'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">আবেদনকারীর নাম:</small><strong>${item.name}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">মোবাইল:</small><strong class="text-success">${item.phone}</strong></div>
                    ${item.email ? `<div class="col-md-6"><small class="text-muted d-block">ইমেইল:</small><strong>${item.email}</strong></div>` : ''}
                    ${item.address ? `<div class="col-md-6"><small class="text-muted d-block">ঠিকানা:</small><strong>${item.address}</strong></div>` : ''}
                    <div class="col-md-6"><small class="text-muted d-block">জমির ধরন:</small><strong>${item.land_type || 'N/A'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">জমির পরিমাণ:</small><strong>${item.land_area || 'N/A'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">${item.role_type === 'seller' ? 'প্রত্যাশিত বিক্রয় মূল্য:' : 'প্রস্তাবিত বাজেট:'}</small><strong class="text-success">${item.expected_price || 'আলোচনা সাপেক্ষে'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">জেলা / উপজেলা / মৌজা:</small><strong>${[item.district, item.upazila, item.mouza].filter(Boolean).join(', ') || 'N/A'}</strong></div>
                    ${item.land_location ? `<div class="col-12"><small class="text-muted d-block">জমির লোকেশন:</small><div class="p-2 bg-light rounded">${item.land_location}</div></div>` : ''}
                    ${(item.dag_number || item.khatian_number) ? `<div class="col-12"><small class="text-muted d-block">দাগ ও খতিয়ান নম্বর:</small><strong>দাগ: ${item.dag_number || '-'} | খতিয়ান: ${item.khatian_number || '-'}</strong></div>` : ''}
                    ${item.description ? `<div class="col-12"><small class="text-muted d-block">বিস্তারিত বিবরণ:</small><div class="p-2 bg-light rounded">${item.description}</div></div>` : ''}
                    ${item.land_image ? `<div class="col-12"><small class="text-muted d-block mb-1">জমির ছবি / কাগজপত্র:</small><img src="/${item.land_image}" class="img-fluid rounded border" style="max-height: 240px;"></div>` : ''}
                </div>
            `;
        });
    });
});
</script>
@endsection
