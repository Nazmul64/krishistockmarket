@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="fa fa-credit-card me-2" style="color: #e2136e;"></i> bKash Payment Gateway (Tokenized Checkout)
                    </h4>
                    <small class="text-muted">বিকাশ অনলাইন পেমেন্ট গেটওয়ে ক্রেডেনশিয়াল, ডিসকাউন্ট (%) ও টোকেন হেলথ মনিটরিং</small>
                </div>
                <a href="{{ route('admin.ecommerce.orders') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa fa-arrow-left me-1"></i> অর্ডার লিস্টে ফিরুন
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-uppercase" style="color:#e2136e; letter-spacing:0.5px;">bKash Gateway Configuration</span>
                            <span class="badge rounded-pill px-3 py-2" style="background: {{ setting('bkash_enabled') === '1' ? '#e2136e' : '#94a3b8' }};">
                                {{ setting('bkash_enabled') === '1' ? 'ON (Active)' : 'OFF (Inactive)' }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('admin.ecommerce.bkash.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3 mb-4" style="background:#fdf2f8; border:1.5px solid #f472b6;">
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size:15px;">bKash অনলাইন পেমেন্ট স্ট্যাটাস (ON / OFF)</div>
                                        <small class="text-muted">ON করে সেভ করলে ওয়েবসাইট ও অ্যাপের চেকআউট পেজে bKash অনলাইন পেমেন্ট শো করবে; OFF করলে হাইড থাকবে।</small>
                                    </div>
                                    <div style="min-width: 190px;">
                                        <select name="bkash_enabled" class="form-select fw-bold" style="border-color:#e2136e; color: {{ setting('bkash_enabled') === '1' ? '#059669' : '#dc2626' }};">
                                            <option value="1" {{ setting('bkash_enabled') === '1' ? 'selected' : '' }}>✅ ON (চালু / Active)</option>
                                            <option value="0" {{ setting('bkash_enabled') !== '1' ? 'selected' : '' }}>⛔ OFF (বন্ধ / Inactive)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Mode *</label>
                                        <select name="bkash_mode" id="bkashModeSelect" class="form-select" onchange="autoFillBkashUrl(this.value)">
                                            <option value="sandbox" {{ setting('bkash_mode', 'sandbox') === 'sandbox' ? 'selected' : '' }}>Test (Sandbox)</option>
                                            <option value="live" {{ setting('bkash_mode') === 'live' ? 'selected' : '' }}>Live (Production)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Payment Gateway Title *</label>
                                        <input type="text" name="bkash_title" class="form-control" value="{{ setting('bkash_title', 'bKash') }}" required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Base URL *</label>
                                        <input type="url" name="bkash_base_url" id="bkashBaseUrl" class="form-control"
                                               value="{{ setting('bkash_base_url', 'https://tokenized.pay.bka.sh/v1.2.0-beta') }}" required>
                                        <small class="text-muted">
                                            Sandbox: <code>https://tokenized.sandbox.bka.sh/v1.2.0-beta</code> | Live: <code>https://tokenized.pay.bka.sh/v1.2.0-beta</code> (or <code>/v2</code>)
                                        </small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">App Key *</label>
                                        <input type="text" name="bkash_app_key" class="form-control" placeholder="Enter bKash App Key" value="{{ setting('bkash_app_key') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">App Secret Key *</label>
                                        <input type="password" name="bkash_app_secret" class="form-control" placeholder="Enter bKash App Secret" value="{{ setting('bkash_app_secret') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Username *</label>
                                        <input type="text" name="bkash_username" class="form-control" placeholder="bKash Merchant Username" value="{{ setting('bkash_username') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Password *</label>
                                        <input type="password" name="bkash_password" class="form-control" placeholder="bKash Merchant Password" value="{{ setting('bkash_password') }}">
                                    </div>

                                    <!-- bKash Instant Discount % -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small" style="color:#e2136e;">
                                            <i class="fa fa-percent me-1"></i> বিকাশ ইনস্ট্যান্ট পেমেন্ট ছাড় (Discount %)
                                        </label>
                                        <div class="input-group">
                                            <input type="number" step="0.5" min="0" max="50" name="bkash_discount_percent" class="form-control fw-bold"
                                                   value="{{ setting('bkash_discount_percent', '0') }}">
                                            <span class="input-group-text fw-bold">%</span>
                                        </div>
                                        <small class="text-muted">যেমন: 5 দিলে বিকাশে পেমেন্ট করলে কাস্টমার পণ্যের মূল্যে ৫% অটো ছাড় পাবে।</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Choose Logo (ঐচ্ছিক)</label>
                                        <input type="file" name="bkash_logo" class="form-control" accept="image/*">
                                        @if(setting('bkash_logo'))
                                            <div class="mt-2">
                                                <img src="{{ asset(setting('bkash_logo')) }}" alt="bKash" style="height:32px;object-fit:contain;">
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn text-white rounded-pill px-5 py-2 fw-bold shadow-sm" style="background:#e2136e;">
                                        <i class="fa fa-save me-1"></i> Save And Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Token Compliance & Health Monitor -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa fa-shield text-success me-1"></i> bKash Token Compliance</h6>
                            <ul class="small text-muted ps-3 mb-3" style="line-height:1.7;">
                                <li><strong>Token Reuse:</strong> Valid <code>id_token</code> ডাটাবেজে সংরক্ষিত হয়ে ১ ঘণ্টা (3600s) পুনর্ব্যবহৃত হয়।</li>
                                <li><strong>Auto Refresh:</strong> মেয়াদ শেষ হলে নতুন Grant Token না ডেকে আগে <code>Refresh Token API</code> কল করা হয়।</li>
                                <li><strong>Strict Limit:</strong> ঘণ্টায় সর্বোচ্চ <strong>২ বার</strong> Grant Token রিকোয়েস্ট হার্ড-লিমিট করা আছে।</li>
                            </ul>
                            <div class="p-3 rounded-3 bg-light border small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Mode:</span>
                                    <strong class="text-uppercase">{{ $tokenHealth['mode'] }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Cached Token:</span>
                                    <span class="badge {{ $tokenHealth['has_valid_token'] ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $tokenHealth['has_valid_token'] ? 'Active & Reusing' : 'None Yet' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Grant Calls (Last 1hr):</span>
                                    <strong>{{ $tokenHealth['grant_calls_hr'] }} / 2</strong>
                                </div>
                                @if($tokenHealth['expires_at'])
                                    <div class="d-flex justify-content-between">
                                        <span>Expires At:</span>
                                        <strong>{{ $tokenHealth['expires_at'] }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
function autoFillBkashUrl(mode) {
    const input = document.getElementById('bkashBaseUrl');
    if (!input) return;
    if (mode === 'sandbox' && input.value.includes('tokenized.pay.bka.sh')) {
        input.value = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta';
    } else if (mode === 'live' && input.value.includes('sandbox')) {
        input.value = 'https://tokenized.pay.bka.sh/v1.2.0-beta';
    }
}
</script>
@endsection
