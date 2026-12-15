@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title fw-bold text-dark mb-1">
                        <i class="fa fa-heart text-danger me-2"></i> সদস্য কল্যাণ ও সহায়তা আবেদনসমূহ (স্বাস্থ্য, শিক্ষা ও বিবাহ)
                    </h3>
                    <p class="text-muted small mb-0">সদস্য কার্ডধারীদের ওয়েবসাইট ও অ্যাপ থেকে প্রাপ্ত সকল সহায়তা আবেদন</p>
                </div>
                <span class="badge bg-warning text-dark px-3 py-2 font-size-14 rounded-pill">
                    অপেক্ষমান: {{ $counts['pending'] }} টি
                </span>
            </div>
        </div>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4 p-3">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- 3 Category Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <a href="{{ route('admin.welfare.index', ['category' => 'healthcare']) }}" class="text-decoration-none">
                        <div class="box mb-0 rounded-4 shadow-sm border {{ $category === 'healthcare' ? 'border-danger' : '' }}" style="border-left: 5px solid #dc2626 !important;">
                            <div class="box-body p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold">হাসপাতাল ও স্বাস্থ্যসেবা</div>
                                    <h3 class="fw-bold text-danger mb-0 mt-1">{{ $counts['healthcare'] }} টি</h3>
                                </div>
                                <i class="fa fa-hospital-o fa-2x text-danger"></i>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.welfare.index', ['category' => 'education']) }}" class="text-decoration-none">
                        <div class="box mb-0 rounded-4 shadow-sm border {{ $category === 'education' ? 'border-primary' : '' }}" style="border-left: 5px solid #2563eb !important;">
                            <div class="box-body p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold">স্কুল, কলেজ ও মাদ্রাসা</div>
                                    <h3 class="fw-bold text-primary mb-0 mt-1">{{ $counts['education'] }} টি</h3>
                                </div>
                                <i class="fa fa-graduation-cap fa-2x text-primary"></i>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.welfare.index', ['category' => 'social_marriage']) }}" class="text-decoration-none">
                        <div class="box mb-0 rounded-4 shadow-sm border {{ $category === 'social_marriage' ? 'border-success' : '' }}" style="border-left: 5px solid #059669 !important;">
                            <div class="box-body p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold">সামাজিক ও বিবাহ সহায়তা (CSR)</div>
                                    <h3 class="fw-bold text-success mb-0 mt-1">{{ $counts['social_marriage'] }} টি</h3>
                                </div>
                                <i class="fa fa-heart fa-2x text-success"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="box rounded-4 shadow-sm border-0">
                <div class="box-header with-border py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <ul class="nav nav-pills">
                        <li class="nav-item"><a class="nav-link rounded-pill px-3 {{ $category === 'all' ? 'active' : '' }}" href="{{ route('admin.welfare.index') }}">সব ({{ $counts['all'] }})</a></li>
                        <li class="nav-item"><a class="nav-link rounded-pill px-3 {{ $category === 'healthcare' ? 'active' : '' }}" href="{{ route('admin.welfare.index', ['category' => 'healthcare']) }}">স্বাস্থ্যসেবা</a></li>
                        <li class="nav-item"><a class="nav-link rounded-pill px-3 {{ $category === 'education' ? 'active' : '' }}" href="{{ route('admin.welfare.index', ['category' => 'education']) }}">শিক্ষা সহায়তা</a></li>
                        <li class="nav-item"><a class="nav-link rounded-pill px-3 {{ $category === 'social_marriage' ? 'active' : '' }}" href="{{ route('admin.welfare.index', ['category' => 'social_marriage']) }}">বিবাহ/সামাজিক</a></li>
                    </ul>

                    <form method="GET" action="{{ route('admin.welfare.index') }}" class="d-flex flex-wrap gap-2">
                        <input type="hidden" name="category" value="{{ $category }}">
                        <select name="source_platform" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 120px;">
                            <option value="">সোর্স</option>
                            <option value="website" {{ $source === 'website' ? 'selected' : '' }}>Website</option>
                            <option value="app" {{ $source === 'app' ? 'selected' : '' }}>App</option>
                        </select>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 145px;">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="under_review" {{ $status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="disbursed" {{ $status === 'disbursed' ? 'selected' : '' }}>Disbursed</option>
                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        <div class="input-group input-group-sm" style="width: 210px;">
                            <input type="text" name="search" class="form-control" placeholder="নাম, কার্ড নং, ফোন..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-size-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">কোড ও খাত</th>
                                    <th>সদস্য ও কার্ড নম্বর</th>
                                    <th>উপকারভোগী (ছেলে/সন্তান) ও প্রতিষ্ঠান</th>
                                    <th class="text-end">আবেদনকৃত / অনুমোদিত (৳)</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                    <th class="text-end pe-4">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge {{ $req->category === 'healthcare' ? 'bg-danger' : ($req->category === 'education' ? 'bg-primary' : 'bg-success') }} px-2 py-1">{{ $req->category_label }}</span>
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark border font-size-10">{{ $req->request_code }}</span>
                                                <span class="badge {{ $req->source_platform === 'app' ? 'bg-dark text-white' : 'bg-light text-dark border' }} font-size-10">{{ $req->source_platform === 'app' ? 'App' : 'Web' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $req->member_name }}</div>
                                            <small class="text-success fw-bold d-block"><i class="fa fa-id-card me-1"></i>{{ $req->card_number ?: 'N/A' }}</small>
                                            <small class="text-muted">{{ $req->member_phone }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $req->beneficiary_name }} <span class="badge bg-light text-dark border">{{ $req->beneficiary_relation }}</span></div>
                                            <small class="text-muted d-block">{{ $req->institution_name ?: '-' }}</small>
                                            @if($req->sub_purpose)
                                                <small class="text-primary d-block">{{ $req->sub_purpose }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="fw-bold text-dark">চাহিদা: ৳{{ number_format((float)$req->requested_amount, 0) }}</div>
                                            <div class="fw-bold text-success">অনুমোদিত: ৳{{ number_format((float)$req->approved_amount, 0) }}</div>
                                        </td>
                                        <td class="text-center">{!! $req->status_badge !!}</td>
                                        <td class="text-end pe-4" style="white-space: nowrap;">
                                            <button type="button" class="btn btn-xs btn-outline-primary me-1 view-wlf-btn"
                                                data-bs-toggle="modal" data-bs-target="#adminWelfareModal"
                                                data-req='@json($req)'>
                                                <i class="fa fa-eye"></i> যাচাই ও অনুমোদন
                                            </button>
                                            <form action="{{ route('admin.welfare.destroy', $req->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আবেদনটি মুছে ফেলতে চান?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-5 text-muted">কোনো সদস্য সহায়তা আবেদন পাওয়া যায়নি।</td></tr>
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

<!-- Admin Review & Approval Modal -->
<div class="modal fade" id="adminWelfareModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h5 class="modal-title fw-bold text-dark"><i class="fa fa-heart text-danger me-2"></i> সদস্য সহায়তা আবেদন যাচাই ও অনুমোদন</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="adminWlfDetails"></div>
                <form id="adminWlfStatusForm" method="POST" action="" class="mt-4 pt-3 border-top">
                    @csrf
                    <h6 class="fw-bold text-dark mb-2">অনুমোদিত সহায়তার পরিমাণ ও স্ট্যাটাস আপডেট:</h6>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">অনুমোদিত টাকা (৳)</label>
                            <input type="number" step="0.01" name="approved_amount" id="adminWlfApprovedAmount" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">স্ট্যাটাস</label>
                            <select name="status" id="adminWlfStatus" class="form-select">
                                <option value="pending">অপেক্ষমান (Pending)</option>
                                <option value="under_review">যাচাই চলছে (Under Review)</option>
                                <option value="approved">অনুমোদিত (Approved)</option>
                                <option value="disbursed">টাকা প্রদান সম্পন্ন (Disbursed)</option>
                                <option value="rejected">বাতিল (Rejected)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">অফিস নোট</label>
                            <input type="text" name="admin_notes" id="adminWlfNotes" class="form-control" placeholder="মন্তব্য...">
                        </div>
                        <div class="col-12 mt-2 text-end">
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">সংরক্ষণ করুন</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-wlf-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const r = JSON.parse(this.dataset.req);
            document.getElementById('adminWlfStatusForm').action = `{{ url('/admin/member-welfare-requests/status') }}/${r.id}`;
            document.getElementById('adminWlfApprovedAmount').value = r.approved_amount > 0 ? r.approved_amount : r.requested_amount;
            document.getElementById('adminWlfStatus').value = r.status || 'pending';
            document.getElementById('adminWlfNotes').value = r.admin_notes || '';

            document.getElementById('adminWlfDetails').innerHTML = `
                <div class="row g-3">
                    <div class="col-md-6"><small class="text-muted d-block">আবেদন কোড:</small><strong>${r.request_code}</strong> (${r.source_platform === 'app' ? 'Mobile App' : 'Website'})</div>
                    <div class="col-md-6"><small class="text-muted d-block">সদস্য ও কার্ড নং:</small><strong>${r.member_name}</strong> | <span class="text-success fw-bold">${r.card_number || 'N/A'}</span></div>
                    <div class="col-md-6"><small class="text-muted d-block">মোবাইল:</small><strong class="text-success">${r.member_phone}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">ঠিকানা:</small><strong>${r.member_address || 'N/A'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">উপকারভোগী (ছেলে-সন্তান):</small><strong>${r.beneficiary_name} (${r.beneficiary_relation})</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">প্রতিষ্ঠান / হাসপাতাল / স্থান:</small><strong>${r.institution_name || 'N/A'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">উদ্দেশ্য:</small><strong>${r.sub_purpose || 'N/A'}</strong></div>
                    <div class="col-md-6"><small class="text-muted d-block">আবেদনকৃত টাকার পরিমাণ:</small><strong class="text-danger fs-5">৳${Number(r.requested_amount).toLocaleString()}</strong></div>
                    ${r.description ? `<div class="col-12"><small class="text-muted d-block">বিস্তারিত বিবরণ:</small><div class="p-2 bg-light rounded">${r.description}</div></div>` : ''}
                    ${r.document_file ? `<div class="col-12"><small class="text-muted d-block mb-1">সংযুক্ত কাগজপত্র:</small><a href="/${r.document_file}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa fa-file me-1"></i> ডকুমেন্ট দেখুন</a></div>` : ''}
                </div>
            `;
        });
    });
});
</script>
@endsection
