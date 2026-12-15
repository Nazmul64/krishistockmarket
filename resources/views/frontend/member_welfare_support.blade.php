@extends('layouts.frontend.app')

@section('content')
<div style="background: #f4f7f9; min-height: 80vh;">
    <!-- Top Banner matching Screenshot Layout -->
    <section class="py-5 text-white text-center" style="background: linear-gradient(135deg, #003580 0%, #0052cc 55%, #007e8a 100%);">
        <div class="container py-3">
            <h1 class="fw-bold text-white mb-2" style="font-size: 2.1rem;">সদস্য কল্যাণ, স্বাস্থ্য, শিক্ষা ও সামাজিক সহায়তা</h1>
            <p class="mb-4 mx-auto" style="max-width: 740px; color: #dbeafe; font-size: 15.5px;">
                সদস্য কার্ডধারী ও তাঁদের ছেলে-সন্তানদের জন্য হাসপাতাল ও স্বাস্থ্যসেবা, স্কুল-কলেজ-মাদ্রাসা ভর্তি ও পড়াশোনা এবং সামাজিক/বিবাহ সহায়তার জন্য সরাসরি আবেদন করুন।
            </p>
            @auth
                <span class="badge bg-warning text-dark px-4 py-2 rounded-pill fw-bold" style="font-size: 13.5px;">
                    <i class="fa fa-id-card me-1"></i> সদস্য কার্ড নং: {{ $cardNumber ?: 'N/A' }} ({{ $user->name }})
                </span>
            @else
                <a href="{{ route('login') }}" class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill shadow-sm me-2">
                    <i class="fa fa-sign-in me-1"></i> সদস্য লগইন করে আবেদন করুন
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light fw-bold px-4 py-2 rounded-pill">
                    <i class="fa fa-id-card me-1"></i> কার্ড দিয়ে রেজিস্ট্রেশন করুন
                </a>
            @endauth
        </div>
    </section>

    <div class="container py-5">
        @if(session('success'))
            <div class="alert alert-success rounded-3 shadow-sm fw-bold mb-4">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm fw-bold mb-4">
                <i class="fa fa-exclamation-triangle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <!-- 3 Support Category Cards -->
        <div class="row g-4 mb-5">
            <!-- 1. Hospital & Healthcare -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4 bg-white">
                    <div class="mb-3"><i class="fa fa-hospital-o fa-3x text-danger"></i></div>
                    <h4 class="fw-bold text-dark mb-2">হাসপাতাল ও স্বাস্থ্যসেবা</h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        সদস্য কার্ডধারী ও তাঁদের ছেলে-সন্তানদের চিকিৎসা, অপারেশন, ডায়াগনস্টিক ও জরুরি স্বাস্থ্যসেবা আর্থিক সহায়তার জন্য আবেদন করুন।
                    </p>
                    @auth
                        <button type="button" class="btn btn-danger rounded-pill fw-bold w-100 py-2" onclick="openWelfareModal('healthcare')">
                            <i class="fa fa-heartbeat me-1"></i> স্বাস্থ্য সহায়তার আবেদন করুন
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-danger rounded-pill fw-bold w-100 py-2">লগইন করে আবেদন করুন</a>
                    @endauth
                </div>
            </div>

            <!-- 2. School, College & Madrasa -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4 bg-white">
                    <div class="mb-3"><i class="fa fa-graduation-cap fa-3x text-primary"></i></div>
                    <h4 class="fw-bold text-dark mb-2">স্কুল, কলেজ ও মাদ্রাসা</h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        সদস্যদের ছেলে-সন্তানদের স্কুল, কলেজ বা মাদ্রাসায় ভর্তি, বেতন ও পড়াশোনা চালিয়ে যাওয়ার জন্য শিক্ষা সহায়তার আবেদন করুন।
                    </p>
                    @auth
                        <button type="button" class="btn btn-primary rounded-pill fw-bold w-100 py-2" onclick="openWelfareModal('education')">
                            <i class="fa fa-book me-1"></i> শিক্ষা সহায়তার আবেদন করুন
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill fw-bold w-100 py-2">লগইন করে আবেদন করুন</a>
                    @endauth
                </div>
            </div>

            <!-- 3. Social & Marriage Support (CSR) -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4 bg-white">
                    <div class="mb-3"><i class="fa fa-heart fa-3x text-success"></i></div>
                    <h4 class="fw-bold text-dark mb-2">সামাজিক ও বিবাহ সহায়তা (CSR)</h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        সদস্যদের ছেলে-সন্তানদের বিবাহ অনুষ্ঠান আয়োজন ও জরুরি সামাজিক প্রয়োজনে আর্থিক সহায়তার জন্য সরাসরি আবেদন করুন।
                    </p>
                    @auth
                        <button type="button" class="btn btn-success rounded-pill fw-bold w-100 py-2" onclick="openWelfareModal('social_marriage')">
                            <i class="fa fa-handshake-o me-1"></i> বিবাহ/সামাজিক সহায়তা আবেদন
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill fw-bold w-100 py-2">লগইন করে আবেদন করুন</a>
                    @endauth
                </div>
            </div>
        </div>

        @auth
            <!-- Logged-in Member's Own Application History -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fa fa-list-alt text-success me-2"></i> আমার সহায়তা আবেদনসমূহ</h5>
                    <a href="{{ route('user.welfare.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">ড্যাশবোর্ডে দেখুন</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 font-size-13">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">কোড ও খাত</th>
                                <th>উপকারভোগী (সন্তান/সদস্য)</th>
                                <th class="text-end">আবেদনকৃত টাকা</th>
                                <th class="text-end">অনুমোদিত টাকা</th>
                                <th class="text-center">স্ট্যাটাস</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myRequests as $req)
                                <tr>
                                    <td class="ps-4">
                                        <strong>{{ $req->request_code }}</strong>
                                        <small class="text-muted d-block">{{ $req->category_label }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $req->beneficiary_name }}</strong> ({{ $req->beneficiary_relation }})
                                        @if($req->institution_name)
                                            <small class="text-muted d-block">{{ $req->institution_name }}</small>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">৳{{ number_format((float)$req->requested_amount, 0) }}</td>
                                    <td class="text-end fw-bold text-success">৳{{ number_format((float)$req->approved_amount, 0) }}</td>
                                    <td class="text-center">{!! $req->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">আপনি এখনো কোনো সহায়তার আবেদন করেননি।</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endauth
    </div>
</div>

@auth
<!-- Member Welfare Application Modal (Works independently of Bootstrap JS version) -->
<div id="welfareApplyModal" style="display: none; position: fixed; inset: 0; z-index: 10050; background: rgba(15, 23, 42, 0.65); overflow-y: auto; padding: 24px 12px;" onclick="if(event.target === this) closeWelfareModal()">
    <div style="max-width: 720px; margin: 24px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,0.35);">
        <div class="d-flex justify-content-between align-items-center text-white py-3 px-4" id="wlfModalHeader" style="background: #007e8a;">
            <h5 class="fw-bold mb-0 text-white" id="wlfModalTitle">সদস্য সহায়তার আবেদন ফর্ম</h5>
            <button type="button" onclick="closeWelfareModal()" style="background: rgba(255,255,255,0.2); border: none; color: #fff; width: 32px; height: 32px; border-radius: 50%; font-size: 18px; line-height: 1; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('welfare.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="category" id="wlf_category" value="healthcare">
            <div class="p-4">
                <div class="alert alert-light border small mb-3">
                    <strong>সদস্য:</strong> {{ $user->name }} | <strong>কার্ড নং:</strong> {{ $cardNumber ?: 'N/A' }}
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small" id="wlfBeneficiaryLabel">ছেলে-সন্তান / উপকারভোগীর নাম <span class="text-danger">*</span></label>
                        <input type="text" name="beneficiary_name" class="form-control" required placeholder="পূর্ণ নাম লিখুন">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">সদস্যের সাথে সম্পর্ক <span class="text-danger">*</span></label>
                        <select name="beneficiary_relation" class="form-select" required>
                            <option value="ছেলে">ছেলে (Son)</option>
                            <option value="মেয়ে">মেয়ে (Daughter)</option>
                            <option value="নিজে">নিজে (Self)</option>
                            <option value="স্ত্রী / স্বামী">স্ত্রী / স্বামী</option>
                            <option value="পিতা / মাতা">পিতা / মাতা</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small" id="wlfInstitutionLabel">হাসপাতাল / প্রতিষ্ঠানের নাম</label>
                        <input type="text" name="institution_name" class="form-control" placeholder="নাম লিখুন">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small" id="wlfPurposeLabel">সহায়তার ধরন / উদ্দেশ্য</label>
                        <input type="text" name="sub_purpose" id="wlf_sub_purpose" class="form-control" placeholder="উদাঃ ভর্তি / চিকিৎসা / বিবাহ">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">কত টাকা সহায়তা প্রয়োজন (৳) <span class="text-danger">*</span></label>
                        <input type="number" name="requested_amount" class="form-control fw-bold" min="500" required placeholder="উদাঃ 25000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">যোগাযোগের মোবাইল নম্বর</label>
                        <input type="text" name="member_phone" class="form-control" value="{{ $user->phone ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">সম্ভাব্য তারিখ (ঐচ্ছিক)</label>
                        <input type="date" name="event_or_admission_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">বর্তমান ঠিকানা</label>
                        <input type="text" name="member_address" class="form-control" placeholder="গ্রাম/এলাকা, থানা, জেলা">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">প্রমাণপত্র / প্রেসক্রিপশন / ভর্তি রশিদ (ঐচ্ছিক)</label>
                        <input type="file" name="document_file" class="form-control" accept="image/*,application/pdf">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">বিস্তারিত কারণ ও বিবরণ</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="কেন সহায়তা প্রয়োজন বিস্তারিত লিখুন..."></textarea>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 bg-light px-4 py-3 border-top">
                <button type="button" class="btn btn-secondary rounded-pill px-4" onclick="closeWelfareModal()">বন্ধ করুন</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="fa fa-check-circle me-1"></i> সহায়তার আবেদন জমা দিন
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function closeWelfareModal() {
    const modalEl = document.getElementById('welfareApplyModal');
    if (modalEl) {
        modalEl.style.display = 'none';
        document.body.style.overflow = '';
    }
}

function openWelfareModal(cat) {
    document.getElementById('wlf_category').value = cat;
    const header = document.getElementById('wlfModalHeader');
    const title = document.getElementById('wlfModalTitle');
    const instLabel = document.getElementById('wlfInstitutionLabel');
    const purposeInput = document.getElementById('wlf_sub_purpose');

    if (cat === 'healthcare') {
        header.style.background = '#dc2626';
        title.textContent = 'হাসপাতাল ও স্বাস্থ্যসেবা সহায়তার আবেদন';
        instLabel.textContent = 'হাসপাতাল / ক্লিনিকের নাম';
        purposeInput.placeholder = 'উদাঃ চিকিৎসা / অপারেশন / ঔষধ';
    } else if (cat === 'education') {
        header.style.background = '#2563eb';
        title.textContent = 'স্কুল, কলেজ ও মাদ্রাসা শিক্ষা সহায়তার আবেদন';
        instLabel.textContent = 'স্কুল / কলেজ / মাদ্রাসার নাম ও শ্রেণি';
        purposeInput.placeholder = 'উদাঃ ভর্তি ফি / মাসিক বেতন / পড়াশোনা চালানো';
    } else {
        header.style.background = '#059669';
        title.textContent = 'সামাজিক ও ছেলে-সন্তানের বিবাহ সহায়তার আবেদন';
        instLabel.textContent = 'বিবাহের স্থান / এলাকা';
        purposeInput.placeholder = 'উদাঃ ছেলে/মেয়ের বিবাহ সহায়তা / জরুরি সামাজিক সহায়তা';
    }

    const modalEl = document.getElementById('welfareApplyModal');
    if (modalEl) {
        modalEl.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeWelfareModal();
});

document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);
    const applyCat = params.get('apply');
    if (applyCat && ['healthcare', 'education', 'social_marriage'].includes(applyCat)) {
        openWelfareModal(applyCat);
    }
});
</script>
@endauth
@endsection
