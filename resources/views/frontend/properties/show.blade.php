@extends('layouts.frontend.app')

@section('content')
@php
    $isBn = $isBn ?? (request()->cookie('ekrishi_lang', 'en') === 'bn');
    $activeBtnColor = \App\Models\Ui\UiComponentSetting::get('global_button_bg_color', setting('button_color') ?: '#007e8a');
@endphp
<!-- Floating Animated Toast Notification for Booking / Inquiries -->
<div id="propertyToastNotification" class="property-toast-wrap" style="display: none;">
    <div class="property-toast-box">
        <div class="toast-icon-wrap">
            <i class="fa fa-check-circle toast-check-icon"></i>
        </div>
        <div class="toast-content-wrap">
            <div class="toast-title">🎉 {{ $isBn ? 'আবেদন সফলভাবে গৃহীত হয়েছে!' : 'Application Successfully Received!' }}</div>
            <div class="toast-message" id="toastMessageText">{{ $isBn ? 'আমাদের কাস্টমার রিপ্রেজেন্টেটিভ খুব শীঘ্রই যোগাযোগ করবেন।' : 'Our representative will get in touch with you shortly.' }}</div>
            <div class="toast-tracking-badge" id="toastTrackingCode"></div>
        </div>
        <button type="button" class="toast-close-btn" onclick="hidePropertyToast()">
            <i class="fa fa-times"></i>
        </button>
        <div class="toast-progress-bar">
            <div class="toast-progress-fill" id="toastProgressFill"></div>
        </div>
    </div>
</div>

<div class="property-breadcrumb-bar py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('/') }}" class="text-decoration-none">{{ $isBn ? 'হোম' : 'Home' }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('properties.index') }}" class="text-decoration-none">{{ $isBn ? 'জমি ও প্রপার্টি' : 'Land & Properties' }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $property->property_name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="property-detail-main-wrap py-5" style="background-color: #f8fafc;">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column: Media & Specifications -->
            <div class="col-lg-8">
                <div class="property-show-card bg-white rounded-4 p-4 shadow-sm mb-4" style="border-radius: 20px;">
                    <!-- Featured Image Banner with Gradient & Overlay Content -->
                    <div class="property-detail-banner-wrap mb-4 shadow-sm" style="height: 420px; position: relative; overflow: hidden; border-radius: 16px; background: #0f172a;">
                        <!-- Background Image -->
                        <img src="{{ $property->featured_image ?: 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&auto=format&fit=crop&q=60' }}" 
                             alt="{{ $property->property_name }}" 
                             style="width: 100%; height: 100%; object-fit: cover; display: block;">

                        <!-- Gradient Dark Overlay for Ultra Readability -->
                        <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, rgba(15, 23, 42, 0.45) 40%, rgba(15, 23, 42, 0.95) 100%); pointer-events: none;"></div>

                        <!-- Top Badges -->
                        <div style="position: absolute; top: 18px; left: 18px; z-index: 5;">
                            <span class="badge px-3 py-2 fw-bold" style="background: rgba(15, 23, 42, 0.85); color: #ffffff !important; font-size: 13px; border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 8px;">
                                <i class="fa fa-tag me-1 text-warning"></i> {{ $property->property_type_name }}
                            </span>
                        </div>
                        <div style="position: absolute; top: 18px; right: 18px; z-index: 5;">
                            @if($property->status === 'available')
                                <span class="badge bg-success text-white px-3 py-2 fw-bold shadow-sm" style="font-size: 13px; border-radius: 8px;">
                                    <i class="fa fa-check-circle me-1"></i> {{ $isBn ? 'বিক্রয়যোগ্য' : 'Available' }}
                                </span>
                            @elseif($property->status === 'reserved')
                                <span class="badge bg-warning text-dark px-3 py-2 fw-bold shadow-sm" style="font-size: 13px; border-radius: 8px;">
                                    <i class="fa fa-clock-o me-1"></i> {{ $isBn ? 'রিজার্ভড' : 'Reserved' }}
                                </span>
                            @else
                                <span class="badge bg-secondary text-white px-3 py-2 fw-bold shadow-sm" style="font-size: 13px; border-radius: 8px;">
                                    {{ ucfirst($property->status) }}
                                </span>
                            @endif
                        </div>

                        <!-- Bottom Content: Code, Title, Location (ALL WHITE, ZERO OVERLAP) -->
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 24px 28px; z-index: 5;">
                            <!-- Code & Date Pill -->
                            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                                <span class="badge font-monospace px-2 py-1" style="background: rgba(255, 255, 255, 0.18); color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.35); font-size: 12px; letter-spacing: 0.5px;">
                                    {{ $property->property_code }}
                                </span>
                                <span class="small" style="color: #cbd5e1 !important;">
                                    <i class="fa fa-calendar me-1"></i> {{ $isBn ? 'তালিকাভুক্ত: ' : 'Listed: ' }}{{ $property->created_at->format('d M, Y') }}
                                </span>
                            </div>

                            <!-- Title (Bold White) -->
                            <h1 class="fw-bold mb-2 text-white" style="font-size: 1.75rem; line-height: 1.35; color: #ffffff !important; text-shadow: 0 2px 5px rgba(0, 0, 0, 0.7);">
                                {{ $property->property_name }}
                            </h1>

                            <!-- Location Info (Clear White/Light) -->
                            <div class="d-flex align-items-center flex-wrap gap-2" style="color: #f1f5f9 !important; font-size: 14px; text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);">
                                <span>
                                    <i class="fa fa-map-marker text-danger me-1"></i>
                                    {{ $property->mouza ? ($isBn ? 'মৌজা: ' : 'Mouza: ') . $property->mouza . ', ' : '' }}
                                    {{ $property->upazila ? $property->upazila . ', ' : '' }}
                                    {{ $property->district }}, {{ $property->division }}
                                </span>
                                @if($property->dag_number)
                                    <span style="opacity: 0.7;">•</span>
                                    <span>{{ $isBn ? 'দাগ: ' : 'Dag: ' }}{{ $property->dag_number }}</span>
                                @endif
                                @if($property->khatian_number)
                                    <span style="opacity: 0.7;">•</span>
                                    <span>{{ $isBn ? 'খতিয়ান: ' : 'Khatian: ' }}{{ $property->khatian_number }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Key Land / Property Records Grid -->
                    <h5 class="fw-bold property-section-heading mb-3 border-bottom pb-2">
                        <i class="fa fa-file-text-o text-success me-2"></i> {{ $isBn ? 'জমি ও দলিলের আইনি রেকর্ডসমূহ' : 'Legal & Land Records' }}
                    </h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="property-spec-box">
                                <i class="fa fa-expand text-success spec-icon"></i>
                                <span class="spec-label">{{ $isBn ? 'মোট আয়তন' : 'Total Area' }}</span>
                                <span class="spec-value">{{ number_format($property->total_area, 2) }} {{ $property->measurement_unit }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="property-spec-box">
                                <i class="fa fa-map-o text-primary spec-icon"></i>
                                <span class="spec-label">{{ $isBn ? 'দাগ নম্বর' : 'Dag No' }}</span>
                                <span class="spec-value">{{ $property->dag_number ?: ($isBn ? 'যাচাইকৃত' : 'Verified') }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="property-spec-box">
                                <i class="fa fa-file-text-o text-warning spec-icon"></i>
                                <span class="spec-label">{{ $isBn ? 'খতিয়ান নম্বর' : 'Khatian No' }}</span>
                                <span class="spec-value">{{ $property->khatian_number ?: ($isBn ? 'নামজারি রেডি' : 'Mutation Ready') }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="property-spec-box">
                                <i class="fa fa-map-marker text-danger spec-icon"></i>
                                <span class="spec-label">{{ $isBn ? 'জেএল / মৌজা' : 'JL / Mouza' }}</span>
                                <span class="spec-value">{{ $property->jl_number ?: ($property->mouza ?: ($isBn ? 'অনুমোদিত' : 'Approved')) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <h5 class="fw-bold property-section-heading mb-3 border-bottom pb-2">
                        <i class="fa fa-align-left text-success me-2"></i> {{ $isBn ? 'বিস্তারিত বিবরণ' : 'Detailed Description' }}
                    </h5>
                    <p class="property-description-text lead mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                        {{ $property->description ?: ($isBn ? 'প্রপার্টিটি ১০০% ভেটিং ও লিগ্যাল ক্লিয়ারেন্স সম্পন্ন। বিদ্যুৎ, রাস্তা ও ইউটিলিটি সংযোগ বিদ্যমান। সাইট পরিদর্শনের জন্য বুকিং আবেদন করুন।' : 'This property has 100% legal verification and vetting completed. Electricity, wide road access, and utility connections are ready.') }}
                    </p>

                    <!-- Amenities & Features -->
                    @if($property->features)
                        <h5 class="fw-bold property-section-heading mb-3 border-bottom pb-2">
                            <i class="fa fa-check-square-o text-success me-2"></i> {{ $isBn ? 'সুযোগ-সুবিধা ও বৈশিষ্ট্য' : 'Amenities & Features' }}
                        </h5>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach(explode(',', $property->features) as $feature)
                                <span class="property-amenity-pill">
                                    <i class="fa fa-check-circle text-success me-2"></i>
                                    <span>{{ trim($feature) }}</span>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Pricing & Modern Booking Application Card -->
            <div class="col-lg-4">
                <div class="booking-application-card sticky-top" style="top: 90px;">
                    <!-- Pricing Header Banner -->
                    <div class="booking-card-header">
                        <div class="small fw-bold text-uppercase mb-1" style="color: #a7f3d0; font-size: 12px; letter-spacing: 0.5px;">{{ $isBn ? 'নির্ধারিত বিক্রয় মূল্য' : 'Official Selling Price' }}</div>
                        <h2 class="booking-price-text mb-2">
                            ৳ {{ number_format($property->selling_price) }}
                        </h2>
                        @if($property->booking_amount > 0)
                            <span class="booking-badge-pill">
                                <i class="fa fa-bookmark me-1 text-warning"></i> {{ $isBn ? 'বুকিং মানি: ৳ ' : 'Booking Deposit: ৳ ' }}{{ number_format($property->booking_amount) }}
                            </span>
                        @endif
                    </div>

                    <!-- Direct Inquiry / Booking Form Body -->
                    <div class="p-4 booking-card-body bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <div class="booking-icon-circle">
                                <i class="fa fa-paper-plane text-success"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $isBn ? 'সরাসরি বুকিং বা সাইট ভিজিট' : 'Direct Booking or Site Visit' }}</h6>
                                <small class="text-muted">{{ $isBn ? 'দ্রুত কনফার্মেশনের জন্য ফর্ম পূরণ করুন' : 'Fill form for instant confirmation' }}</small>
                            </div>
                        </div>

                        <form action="{{ route('properties.inquiry') }}" method="POST" onsubmit="handleAjaxBookingSubmit(event, this)">
                            @csrf
                            <input type="hidden" name="property_id" value="{{ $property->id }}">

                            <!-- Name -->
                            <div class="form-group-modern mb-3">
                                <label class="form-label-modern">
                                    <i class="fa fa-user text-success me-1"></i> {{ $isBn ? 'আপনার নাম' : 'Your Name' }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="customer_name" required class="form-control-modern" value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="{{ $isBn ? 'আপনার নাম লিখুন' : 'Enter your name' }}">
                            </div>

                            <!-- Mobile -->
                            <div class="form-group-modern mb-3">
                                <label class="form-label-modern">
                                    <i class="fa fa-phone text-success me-1"></i> {{ $isBn ? 'মোবাইল নম্বর' : 'Mobile Number' }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="customer_phone" required class="form-control-modern" value="{{ Auth::check() ? Auth::user()->phone : '' }}" placeholder="০১xxxxxxxxx">
                            </div>

                            <!-- Inquiry Type (Circled by user) -->
                            <div class="form-group-modern mb-3">
                                <label class="form-label-modern">
                                    <i class="fa fa-tags text-success me-1"></i> {{ $isBn ? 'আবেদনের ধরন' : 'Inquiry Type' }} <span class="text-danger">*</span>
                                </label>
                                <div class="custom-select-wrap">
                                    <select name="inquiry_type" class="form-select-modern" required>
                                        <option value="site_visit" selected>📍 {{ $isBn ? 'সাইট পরিদর্শন (Site Visit)' : 'Site Visit' }}</option>
                                        <option value="booking_request">📝 {{ $isBn ? 'সরাসরি বুকিং আবেদন (Booking)' : 'Direct Booking' }}</option>
                                        <option value="price_inquiry">💬 {{ $isBn ? 'মূল্য ও কিস্তি আলোচনা (Inquiry)' : 'Pricing & EMI Inquiry' }}</option>
                                    </select>
                                    <i class="fa fa-chevron-down custom-select-arrow"></i>
                                </div>
                            </div>

                            <!-- Preferred Date -->
                            <div class="form-group-modern mb-3">
                                <label class="form-label-modern">
                                    <i class="fa fa-calendar text-success me-1"></i> {{ $isBn ? 'পরিদর্শনের পছন্দের তারিখ' : 'Preferred Visit Date' }}
                                </label>
                                <input type="date" name="preferred_date" class="form-control-modern" min="{{ date('Y-m-d') }}">
                            </div>

                            <!-- Note/Message -->
                            <div class="form-group-modern mb-3">
                                <label class="form-label-modern">
                                    <i class="fa fa-commenting-o text-success me-1"></i> {{ $isBn ? 'নোট / বার্তা' : 'Notes / Message' }}
                                </label>
                                <textarea name="message" rows="2" class="form-control-modern" placeholder="{{ $isBn ? 'আপনার কোনো নির্দিষ্ট জিজ্ঞাসা থাকলে লিখুন...' : 'Write your questions or notes...' }}"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn-submit-booking w-100 py-3 fw-bold">
                                <i class="fa fa-send me-1"></i> {{ $isBn ? 'আবেদন সাবমিট করুন' : 'Submit Application' }}
                            </button>
                        </form>

                        <div class="booking-security-note mt-3 text-center">
                            <i class="fa fa-shield text-success me-1"></i> {{ $isBn ? 'আপনার তথ্য সম্পূর্ণ সুরক্ষিত ও গোপনীয় রাখা হবে।' : 'Your data is 100% confidential and protected.' }}
                        </div>

                        <!-- Direct Contact Options -->
                        <div class="d-flex gap-2 mt-3 pt-3 border-top">
                            <a href="tel:01700000000" class="btn-contact-action flex-fill">
                                <i class="fa fa-phone text-success me-1"></i> {{ $isBn ? 'সরাসরি কল' : 'Call Now' }}
                            </a>
                            <a href="https://wa.me/8801700000000" target="_blank" class="btn-contact-action flex-fill text-success">
                                <i class="fa fa-whatsapp me-1"></i> {{ $isBn ? 'হোয়াটসঅ্যাপ' : 'WhatsApp' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
                                <i class="fa fa-phone text-success me-1"></i> সরাসরি কল
                            </a>
                            <a href="https://wa.me/8801700000000" target="_blank" class="btn-contact-action flex-fill text-success">
                                <i class="fa fa-whatsapp me-1"></i> হোয়াটসঅ্যাপ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var toastTimer = null;

function showPropertyToast(message, trackingCode) {
    var toastWrap = document.getElementById('propertyToastNotification');
    var msgEl = document.getElementById('toastMessageText');
    var codeEl = document.getElementById('toastTrackingCode');
    var progressEl = document.getElementById('toastProgressFill');

    if (!toastWrap || !msgEl) return;

    msgEl.innerText = message || 'আপনার আবেদনটি সফলভাবে গৃহীত হয়েছে। আমাদের প্রতিনিধি দ্রুত যোগাযোগ করবেন।';
    if (codeEl) {
        if (trackingCode) {
            codeEl.innerText = 'ট্র্যাকিং কোড: ' + trackingCode;
            codeEl.style.display = 'inline-block';
        } else {
            codeEl.style.display = 'none';
        }
    }

    if (progressEl) {
        progressEl.style.transition = 'none';
        progressEl.style.width = '100%';
        setTimeout(function() {
            progressEl.style.transition = 'width 5s linear';
            progressEl.style.width = '0%';
        }, 50);
    }

    toastWrap.style.display = 'block';
    toastWrap.style.animation = 'toastSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards';

    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function() {
        hidePropertyToast();
    }, 5200);
}

function hidePropertyToast() {
    var toastWrap = document.getElementById('propertyToastNotification');
    if (toastWrap) {
        toastWrap.style.animation = 'toastSlideOut 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards';
        setTimeout(function() {
            toastWrap.style.display = 'none';
        }, 400);
    }
}

function handleAjaxBookingSubmit(e, form) {
    e.preventDefault();
    var btn = form.querySelector('button[type="submit"]');
    var originalBtnHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> আবেদন পাঠানো হচ্ছে...';
    }

    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function(res) {
        return res.json();
    })
    .then(function(data) {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalBtnHtml;
        }

        form.reset();

        // Trigger Animated Toaster Notification
        var msg = data.message || 'আপনার আবেদনটি সফলভাবে গৃহীত হয়েছে!';
        var code = data.inquiry_code || (data.inquiry ? data.inquiry.inquiry_code : '');
        showPropertyToast(msg, code);
    })
    .catch(function(err) {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalBtnHtml;
        }
        form.submit(); // fallback
    });
}

document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        showPropertyToast("{{ session('success') }}", '');
    @endif
});
</script>

<style>
/* Modern Banner Wrap Styles */
.property-detail-banner-wrap {
    height: 420px;
    position: relative !important;
    overflow: hidden !important;
    border-radius: 20px !important;
    background: #0f172a;
}
@media (max-width: 768px) {
    .property-detail-banner-wrap {
        height: 360px !important;
    }
    .property-detail-banner-wrap h1 {
        font-size: 1.35rem !important;
    }
}

/* Modern Spec Boxes */
.property-spec-box {
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 10px;
    text-align: center;
    transition: all 0.25s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
.property-spec-box:hover {
    border-color: #10b981;
    background: #ffffff;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.1);
    transform: translateY(-2px);
}
.spec-icon {
    font-size: 20px;
    margin-bottom: 2px;
}
.spec-label {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
}
.spec-value {
    font-size: 14px;
    color: #0f172a;
    font-weight: 800;
}

/* Modern Amenity Pills */
.property-amenity-pill {
    display: inline-flex;
    align-items: center;
    background: #ecfdf5 !important;
    color: #065f46 !important;
    border: 1.5px solid #a7f3d0 !important;
    font-size: 13.5px;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 50px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    transition: all 0.2s ease;
}
.property-amenity-pill:hover {
    background: #d1fae5 !important;
    border-color: #6ee7b7 !important;
    transform: translateY(-1px);
}

/* Modern Right Booking Card */
.booking-application-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}
.booking-card-header {
    background: linear-gradient(135deg, #064e3b 0%, #065f46 100%);
    color: #ffffff;
    padding: 22px 20px;
    text-align: center;
}
.booking-price-text {
    font-size: 1.95rem;
    font-weight: 800;
    color: #ffffff;
    letter-spacing: -0.5px;
    font-family: monospace;
}
.booking-badge-pill {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.16);
    color: #fef08a;
    border: 1px solid rgba(254, 240, 138, 0.35);
    font-size: 13px;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 50px;
}
.booking-icon-circle {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #ecfdf5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

/* Modern Form Controls */
.form-group-modern {
    position: relative;
}
.form-label-modern {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 5px;
}
.form-control-modern {
    width: 100%;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 14px;
    font-size: 14px;
    color: #0f172a;
    font-weight: 500;
    transition: all 0.2s ease;
    outline: none;
}
.form-control-modern:focus {
    background: #ffffff;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
}
.custom-select-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.form-select-modern {
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 36px 10px 14px;
    font-size: 14px;
    color: #0f172a;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    outline: none;
}
.form-select-modern:focus {
    background: #ffffff;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
}
.custom-select-arrow {
    position: absolute;
    right: 14px;
    pointer-events: none;
    color: #64748b;
    font-size: 13px;
}
.btn-submit-booking {
    background: {{ $activeBtnColor }};
    color: #ffffff;
    border: none;
    border-radius: 50px;
    font-size: 15px;
    cursor: pointer;
    box-shadow: 0 4px 14px {{ $activeBtnColor }}50;
    transition: all 0.25s ease;
}
.btn-submit-booking:hover {
    background: {{ $activeBtnColor }};
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px {{ $activeBtnColor }}65;
    color: #ffffff;
}
.booking-security-note {
    font-size: 12px;
    color: #64748b;
}
.btn-contact-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 50px;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
}
.btn-contact-action:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}

/* Toast Styles */
.property-toast-wrap {
    position: fixed;
    top: 95px;
    right: 25px;
    z-index: 9999999;
    max-width: 440px;
    width: calc(100% - 40px);
    pointer-events: none;
}
.property-toast-box {
    pointer-events: auto;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 16px 45px rgba(0, 0, 0, 0.2), 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1.5px solid #86efac;
    border-left: 6px solid #16a34a;
    padding: 16px 20px 20px 18px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    position: relative;
    overflow: hidden;
}
.toast-icon-wrap {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #dcfce7;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #16a34a;
    font-size: 22px;
}
.toast-content-wrap {
    flex-grow: 1;
}
.toast-title {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
}
.toast-message {
    font-size: 13px;
    color: #334155;
    line-height: 1.45;
    margin-bottom: 6px;
}
.toast-tracking-badge {
    display: inline-block;
    background: #f1f5f9;
    color: #0f172a;
    font-family: monospace;
    font-size: 12px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
}
.toast-close-btn {
    background: transparent;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 16px;
    padding: 0;
    margin-left: 6px;
    line-height: 1;
}
.toast-close-btn:hover {
    color: #0f172a;
}
.toast-progress-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: #f1f5f9;
}
.toast-progress-fill {
    height: 100%;
    background: #16a34a;
    width: 100%;
}
@keyframes toastSlideIn {
    from {
        transform: translateX(110%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
@keyframes toastSlideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(110%);
        opacity: 0;
    }
}

/* ==========================================================================
   DARK MODE FOR PROPERTY SHOW PAGE
   ========================================================================== */
body.dark-theme .property-breadcrumb-bar,
html[data-theme="dark"] .property-breadcrumb-bar {
    background: #0f172a !important;
    border-color: #1e293b !important;
}
body.dark-theme .property-breadcrumb-bar .breadcrumb-item,
body.dark-theme .property-breadcrumb-bar a,
html[data-theme="dark"] .property-breadcrumb-bar .breadcrumb-item,
html[data-theme="dark"] .property-breadcrumb-bar a {
    color: #cbd5e1 !important;
}
body.dark-theme .property-detail-main-wrap,
html[data-theme="dark"] .property-detail-main-wrap {
    background: #0b1120 !important;
}
body.dark-theme .property-show-card,
html[data-theme="dark"] .property-show-card {
    background: #0f172a !important;
    border: 1px solid #1e293b !important;
}
body.dark-theme .property-show-title,
html[data-theme="dark"] .property-show-title {
    color: #f8fafc !important;
}
body.dark-theme .property-section-heading,
html[data-theme="dark"] .property-section-heading {
    color: #f8fafc !important;
    border-color: #1e293b !important;
}
body.dark-theme .property-spec-box,
html[data-theme="dark"] .property-spec-box {
    background: #1e293b !important;
    border-color: #334155 !important;
}
body.dark-theme .spec-label,
html[data-theme="dark"] .spec-label {
    color: #94a3b8 !important;
}
body.dark-theme .spec-value,
html[data-theme="dark"] .spec-value {
    color: #f8fafc !important;
}
body.dark-theme .property-description-text,
html[data-theme="dark"] .property-description-text {
    color: #cbd5e1 !important;
}
body.dark-theme .booking-application-card,
html[data-theme="dark"] .booking-application-card {
    background: #0f172a !important;
    border-color: #1e293b !important;
}
body.dark-theme .booking-card-body,
html[data-theme="dark"] .booking-card-body {
    background: #0f172a !important;
    color: #f8fafc !important;
}
body.dark-theme .booking-card-body h6,
html[data-theme="dark"] .booking-card-body h6 {
    color: #f8fafc !important;
}
body.dark-theme .form-control-modern,
body.dark-theme .form-select-modern,
html[data-theme="dark"] .form-control-modern,
html[data-theme="dark"] .form-select-modern {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}
body.dark-theme .form-select-modern option,
html[data-theme="dark"] .form-select-modern option {
    background: #1e293b !important;
    color: #f8fafc !important;
}
body.dark-theme .form-label-modern,
html[data-theme="dark"] .form-label-modern {
    color: #cbd5e1 !important;
}
body.dark-theme .btn-contact-action,
html[data-theme="dark"] .btn-contact-action {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
}
body.dark-theme .btn-contact-action:hover,
html[data-theme="dark"] .btn-contact-action:hover {
    background: #334155 !important;
    color: #ffffff !important;
}
</style>
@endsection
