@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <h4 class="fw-bold text-dark mb-3">
                <i class="fa fa-shield text-primary me-2"></i> Fraud Checker &amp; Courier Delivery Ratio
            </h4>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Live Mobile Number Checker -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <label class="fw-bold text-dark mb-2 d-block">Check a mobile number</label>
                    <div class="d-flex flex-wrap gap-2" style="max-width: 520px;">
                        <input type="text" id="fraudPhoneInput" class="form-control flex-grow-1" placeholder="01XXXXXXXXX">
                        <button type="button" id="fraudCheckBtn" class="btn btn-dark px-4 fw-bold" onclick="runFraudCheck()">
                            <i class="fa fa-search me-1"></i> Check
                        </button>
                    </div>
                    <div id="fraudCheckResult" class="mt-3" style="display: none;"></div>
                </div>
            </div>

            <!-- Fraud Settings & APIs -->
            <form action="{{ route('admin.ecommerce.fraud_checker.update') }}" method="POST">
                @csrf
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap gap-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fraud_checker_enabled" id="fc_en" value="1" {{ setting('fraud_checker_enabled', '1') === '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="fc_en">Enable Fraud Checker</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fraud_auto_check_orders" id="fc_auto" value="1" {{ setting('fraud_auto_check_orders', '1') === '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="fc_auto">Check new orders automatically</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="fraud_block_repeat_orders" id="fc_repeat" value="1" {{ setting('fraud_block_repeat_orders') === '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="fc_repeat">Block repeat orders (same IP / phone)</label>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-3 col-6">
                                <label class="form-label small fw-bold">Good from (%)</label>
                                <input type="number" name="fraud_good_from" class="form-control" value="{{ setting('fraud_good_from', '80') }}">
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small fw-bold">High risk below (%)</label>
                                <input type="number" name="fraud_high_risk_below" class="form-control" value="{{ setting('fraud_high_risk_below', '50') }}">
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small fw-bold">Large order (BDT)</label>
                                <input type="number" name="fraud_large_order_bdt" class="form-control" value="{{ setting('fraud_large_order_bdt', '5000') }}">
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small fw-bold">Order cooldown (hours)</label>
                                <input type="number" name="fraud_cooldown_hours" class="form-control" value="{{ setting('fraud_cooldown_hours', '24') }}">
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-3"><i class="fa fa-key text-primary me-1"></i> Manage Fraud APIs</h6>
                        @php $activeProvider = setting('fraud_api_provider', 'bdcourier'); @endphp
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>API URL</th>
                                        <th>API Key</th>
                                        <th class="text-center">Active</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="badge bg-info">Free (BDCourier)</span></td>
                                        <td><input type="text" name="fraud_bdcourier_url" class="form-control form-control-sm" value="{{ setting('fraud_bdcourier_url', 'https://bdcourier.com/api/courier-check') }}"></td>
                                        <td><input type="password" name="fraud_bdcourier_key" class="form-control form-control-sm" placeholder="BDCourier API Key..." value="{{ setting('fraud_bdcourier_key') }}"></td>
                                        <td class="text-center">
                                            <input type="radio" name="fraud_api_provider" value="bdcourier" {{ $activeProvider === 'bdcourier' ? 'checked' : '' }} style="position:static; opacity:1; width:18px; height:18px;">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="badge bg-primary">Paid (SMSoft)</span></td>
                                        <td><input type="text" name="fraud_smsoft_url" class="form-control form-control-sm" value="{{ setting('fraud_smsoft_url', 'https://smsoft.net/fraud/api/v1/check') }}"></td>
                                        <td><input type="password" name="fraud_smsoft_key" class="form-control form-control-sm" placeholder="SMSoft Fraud API Key..." value="{{ setting('fraud_smsoft_key') }}"></td>
                                        <td class="text-center">
                                            <input type="radio" name="fraud_api_provider" value="smsoft" {{ $activeProvider === 'smsoft' ? 'checked' : '' }} style="position:static; opacity:1; width:18px; height:18px;">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                                <i class="fa fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
async function runFraudCheck() {
    const phone = document.getElementById('fraudPhoneInput').value.trim();
    const box = document.getElementById('fraudCheckResult');
    if (!phone) return;
    box.style.display = 'block';
    box.innerHTML = '<div class="alert alert-info py-2 mb-0">কুরিয়ার হিস্ট্রি যাচাই হচ্ছে...</div>';
    try {
        const res = await fetch('{{ route("admin.ecommerce.fraud_checker.check") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ phone })
        });
        const data = await res.json();
        if (!data.success) {
            box.innerHTML = `<div class="alert alert-danger py-2 mb-0">${data.message || 'যাচাই করা যায়নি'}</div>`;
            return;
        }
        const color = data.risk_label === 'High Risk' ? 'danger' : (data.risk_label === 'Moderate' ? 'warning' : 'success');
        let rows = '';
        if (data.couriers && data.couriers.length) {
            rows = data.couriers.map(c => `<div class="d-flex justify-content-between small border-bottom py-1"><span>${c.name}</span><span>Delivered: ${c.delivered} / Total: ${c.total}</span></div>`).join('');
        }
        box.innerHTML = `
            <div class="p-3 rounded-3 border border-${color} bg-light">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <div>
                        <span class="badge bg-${color} fs-6 me-2">${data.success_ratio}% Success</span>
                        <strong class="text-${color}">${data.risk_label}</strong>
                    </div>
                    <small class="text-muted">Phone: ${data.phone} (${data.source})</small>
                </div>
                <div class="small text-dark mb-2">
                    মোট পার্সেল: <strong>${data.total_parcels}</strong> | ডেলিভার্ড: <strong class="text-success">${data.delivered}</strong> | ক্যানসেল্ড: <strong class="text-danger">${data.cancelled}</strong>
                </div>
                ${rows}
            </div>
        `;
    } catch (e) {
        box.innerHTML = '<div class="alert alert-danger py-2 mb-0">সার্ভার এরর হয়েছে।</div>';
    }
}
</script>
@endsection
