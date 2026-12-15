@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="fa fa-line-chart text-primary me-2"></i> Tracking &amp; DataLayer Settings
                    </h4>
                    <small class="text-muted">Google Tag Manager (GTM), GA4, Facebook Pixel, TikTok Pixel ও E-Commerce DataLayer Events</small>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.ecommerce.tracking.update') }}" method="POST">
                @csrf

                <!-- Master Tracking Switch -->
                <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #fff;">
                    <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h5 class="fw-bold text-white mb-1"><i class="fa fa-toggle-on me-2"></i> Master Tracking Switch</h5>
                            <p class="mb-0 text-white-50 small">এটি OFF করলে GTM, GA4, Facebook Pixel ও TikTok Pixel কিছুই ফ্রন্টএন্ডে লোড হবে না।</p>
                        </div>
                        <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                            <input class="form-check-input" type="checkbox" id="tracking_master_enabled" name="tracking_master_enabled" value="1"
                                   style="width: 48px; height: 24px; cursor: pointer;"
                                   {{ setting('tracking_master_enabled', '1') === '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-white mb-0" for="tracking_master_enabled">Enable Tracking</label>
                        </div>
                    </div>
                </div>

                <!-- 4 Tracking Providers -->
                <div class="row g-3 mb-4">
                    <!-- GTM -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-dark"><i class="fa fa-google text-danger me-1"></i> Google Tag Manager</span>
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="tracking_gtm_enabled" id="gtm_en" value="1" {{ setting('tracking_gtm_enabled') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold" for="gtm_en">Enable</label>
                                    </div>
                                </div>
                                <label class="small text-muted fw-semibold mb-1">GTM Container ID (e.g. GTM-XXXXXXX)</label>
                                <input type="text" name="tracking_gtm_id" class="form-control mb-2" placeholder="GTM-XXXXXXX" value="{{ setting('tracking_gtm_id') }}">
                                <div class="p-2 rounded-3 small" style="background: #e0f2fe; color: #0369a1;">
                                    <i class="fa fa-info-circle me-1"></i> GTM চালু থাকলে GA4 ও Pixel GTM দিয়ে লোড করা যাবে।
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GA4 -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-dark"><i class="fa fa-bar-chart text-primary me-1"></i> GA4 (Analytics)</span>
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="tracking_ga4_enabled" id="ga4_en" value="1" {{ setting('tracking_ga4_enabled') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold" for="ga4_en">Enable</label>
                                    </div>
                                </div>
                                <label class="small text-muted fw-semibold mb-1">Measurement ID (e.g. G-XXXXXXXXXX)</label>
                                <input type="text" name="tracking_ga4_id" class="form-control mb-2" placeholder="G-XXXXXXXXXX" value="{{ setting('tracking_ga4_id') }}">
                                <div class="p-2 rounded-3 small" style="background: #fef3c7; color: #92400e;">
                                    <i class="fa fa-exclamation-triangle me-1"></i> GTM চালু থাকলে GA4 সরাসরি ডুপ্লিকেট লোড হবে না।
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Facebook Pixel -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-dark"><i class="fa fa-facebook-square text-primary me-1"></i> Facebook Pixel</span>
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="tracking_fb_pixel_enabled" id="fb_en" value="1" {{ setting('tracking_fb_pixel_enabled') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold" for="fb_en">Enable</label>
                                    </div>
                                </div>
                                <label class="small text-muted fw-semibold mb-1">Pixel ID (numeric ID)</label>
                                <input type="text" name="tracking_fb_pixel_id" class="form-control mb-2" placeholder="123456789012345" value="{{ setting('tracking_fb_pixel_id') }}">
                                <div class="p-2 rounded-3 small" style="background: #e0f2fe; color: #0369a1;">
                                    <i class="fa fa-info-circle me-1"></i> Direct Pixel + GTM dataLayer ইভেন্ট সাপোর্ট করে।
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TikTok Pixel -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-dark"><i class="fa fa-music text-dark me-1"></i> TikTok Pixel</span>
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="tracking_tiktok_enabled" id="tt_en" value="1" {{ setting('tracking_tiktok_enabled') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold" for="tt_en">Enable</label>
                                    </div>
                                </div>
                                <label class="small text-muted fw-semibold mb-1">TikTok Pixel ID (alphanumeric ID)</label>
                                <input type="text" name="tracking_tiktok_id" class="form-control mb-2" placeholder="CTR1234567890" value="{{ setting('tracking_tiktok_id') }}">
                                <div class="p-2 rounded-3 small" style="background: #e0f2fe; color: #0369a1;">
                                    <i class="fa fa-info-circle me-1"></i> Direct script এবং dynamic DataLayer supported।
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DataLayer Events Configuration -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #fff;">
                        <h5 class="fw-bold text-white mb-0">DataLayer Events Configuration</h5>
                        <small class="text-white-50">কোন কোন ইভেন্ট DataLayer-এ push হবে তা এখান থেকে নিয়ন্ত্রণ করুন</small>
                    </div>
                    <div class="card-body p-4 bg-light">
                        <div class="row g-3">
                            <div class="col-xl-3 col-md-6">
                                <div class="bg-white p-3 rounded-3 border h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-home text-primary me-1"></i> Homepage</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_home_view_item_list" id="dl1" value="1" {{ setting('dl_home_view_item_list', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl1">view_item_list (Home)</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_home_select_item" id="dl2" value="1" {{ setting('dl_home_select_item', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl2">select_item (Home Card)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="dl_home_add_to_cart" id="dl3" value="1" {{ setting('dl_home_add_to_cart', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl3">add_to_cart (Home)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="bg-white p-3 rounded-3 border h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-list text-success me-1"></i> Category / Subcategory</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_cat_view_item_list" id="dl4" value="1" {{ setting('dl_cat_view_item_list', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl4">view_item_list (Category)</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_cat_select_item" id="dl5" value="1" {{ setting('dl_cat_select_item', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl5">select_item (Category)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="dl_cat_add_to_cart" id="dl6" value="1" {{ setting('dl_cat_add_to_cart', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl6">add_to_cart (Category)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="bg-white p-3 rounded-3 border h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-cube text-warning me-1"></i> Product Detail</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_detail_view_item" id="dl7" value="1" {{ setting('dl_detail_view_item', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl7">view_item</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_detail_add_to_cart" id="dl8" value="1" {{ setting('dl_detail_add_to_cart', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl8">add_to_cart (Detail)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="dl_detail_begin_checkout" id="dl9" value="1" {{ setting('dl_detail_begin_checkout', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl9">begin_checkout</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="bg-white p-3 rounded-3 border h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-shopping-cart text-danger me-1"></i> Cart / Order</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_cart_view_cart" id="dl10" value="1" {{ setting('dl_cart_view_cart', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl10">view_cart</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_cart_begin_checkout" id="dl11" value="1" {{ setting('dl_cart_begin_checkout', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl11">begin_checkout</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="dl_cart_purchase" id="dl12" value="1" {{ setting('dl_cart_purchase', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl12">purchase (Order Complete)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="dl_landing_order" id="dl13" value="1" {{ setting('dl_landing_order', '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="dl13">অর্ডার করুন (Landing)</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold">
                        <i class="fa fa-save me-1"></i> Save Tracking &amp; DataLayer Settings
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
