@php
    $siteTheme = request()->cookie('ekrishi_theme', 'light');
    $siteLang = request()->cookie('ekrishi_lang', 'en');
    $isBn = ($siteLang === 'bn');
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="{{ $siteTheme }}">

<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>ই-কৃষি সেবা</title>

    <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('upload/images/backend/logo') }}/{{ setting('favicon') }}" />

    <!-- For iPhone 4 Retina display: -->
    <link rel="apple-touch-icon-precomposed"
        href="{{ asset('frontend/assets') }}/images/apple-touch-icon-114x114-precomposed.png">

    <!-- For iPad: -->
    <link rel="apple-touch-icon-precomposed"
        href="{{ asset('frontend/assets') }}/images/apple-touch-icon-72x72-precomposed.html">

    <!-- For iPhone: -->
    <link rel="apple-touch-icon-precomposed"
        href="{{ asset('frontend/assets') }}/images/apple-touch-icon-57x57-precomposed.png">

    <!-- Dynamic Google Font Family loaded from Admin Settings -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ getGoogleFontUrl() }}" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets') }}/revolution/css/settings.css">

    <!-- Library -->
    <link href="{{ asset('frontend/assets') }}/css/lib.css" rel="stylesheet">
    <link href="{{ asset('frontend/assets') }}/css/flags.css" rel="stylesheet">

    <!-- Custom - Common CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets') }}/css/rtl.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets') }}/css/style.css">
    <link id="color" href="{{ asset('frontend/assets') }}/css/color-schemes/default.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/react-frontend.css') }}?v={{ file_exists(public_path('css/react-frontend.css')) ? filemtime(public_path('css/react-frontend.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('css/dynamic-templates.css') }}?v={{ file_exists(public_path('css/dynamic-templates.css')) ? filemtime(public_path('css/dynamic-templates.css')) : time() }}">
    <style>
        @php
            $activeFont = getActiveFontConfig();
            $fontFamilyCss = "'" . $activeFont['name'] . "', 'Hind Siliguri', " . $activeFont['fallback'];
            $customHeaderColor = setting('header_bg_color') ?: (setting('header_color') ?: '#ea580c');
            $customButtonColor = \App\Models\Ui\UiComponentSetting::get('global_button_bg_color', setting('button_color') ?: '#007e8a');
            $btnAnimationActive = \App\Models\Ui\UiComponentSetting::get('global_button_animation', true);
            $preloaderEnabled = \App\Models\Ui\UiComponentSetting::get('preloader_enabled', true);
            $preloaderType = \App\Models\Ui\UiComponentSetting::get('preloader_type', 'cinematic_orbital');
            $contactSectionEnabled = \App\Models\Ui\UiComponentSetting::get('contact_section_enabled', true);
            $chatButtonEnabled = \App\Models\Ui\UiComponentSetting::get('chat_button_enabled', true);
            $scrollButtonEnabled = \App\Models\Ui\UiComponentSetting::get('scroll_button_enabled', true);
        @endphp

        {!! \App\Models\Ui\UiComponentSetting::getCssVariables() !!}

        :root {
            --site-font-family: {!! $fontFamilyCss !!};
            --header-bg-custom: {{ $customHeaderColor }};
            --golden-nav-bg: {{ $customHeaderColor }};
        }
        body, html, h1, h2, h3, h4, h5, h6, p, a, span, button, input, select, textarea {
            font-family: var(--site-font-family) !important;
        }

        /* Dynamic Header Background Color for Website & Navbar */
        html:not([data-theme="dark"]) .react-main-header.golden-navbar,
        html:not([data-theme="dark"]) header.golden-navbar,
        html:not([data-theme="dark"]) header.react-main-header,
        html:not([data-theme="dark"]) header.sticky-top,
        .golden-navbar:not(.dark-mode-override) {
            background: {{ $customHeaderColor }} !important;
        }

        /* Dynamic Primary Action / All Buttons Across System */
        .btn-theme-custom,
        .btn-order-now,
        .product-order-btn,
        .btn-golden-action,
        .monthly-bazar-home-showcase .card a.btn,
        .stock-market-card a.btn,
        .btn-primary-theme,
        .btn-view-all {
            background-color: var(--btn-theme-color) !important;
            border-color: var(--btn-theme-color) !important;
            color: var(--btn-theme-text-color, #ffffff) !important;
            border-radius: var(--btn-theme-radius, 50px) !important;
        }

        .btn-theme-custom:hover,
        .btn-order-now:hover,
        .product-order-btn:hover,
        .btn-golden-action:hover,
        .monthly-bazar-home-showcase .card a.btn:hover {
            background-color: var(--btn-theme-hover, #005f69) !important;
            border-color: var(--btn-theme-hover, #005f69) !important;
            color: var(--btn-theme-text-color, #ffffff) !important;
        }

        /* Dynamic Product Card Typography & Dimensions (Desktop & Mobile) */
        .product-title,
        .monthly-bazar-home-showcase .card a.text-dark {
            font-size: var(--product-title-size) !important;
            color: var(--product-title-color) !important;
            font-weight: var(--product-title-weight) !important;
        }

        .product-price,
        .monthly-bazar-home-showcase .card .product-price,
        .monthly-bazar-home-showcase .card .text-success {
            font-size: var(--product-price-size) !important;
            color: var(--product-price-color) !important;
            font-weight: var(--product-price-weight) !important;
        }

        .product-order-btn,
        .monthly-bazar-home-showcase .card a.product-order-btn,
        .monthly-bazar-home-showcase .card a.btn {
            font-size: var(--product-btn-size) !important;
            border-radius: var(--btn-theme-radius, 50px) !important;
            background-color: var(--btn-theme-color, #007e8a) !important;
            border-color: var(--btn-theme-color, #007e8a) !important;
            color: var(--btn-theme-text-color, #ffffff) !important;
            transition: all 0.25s ease !important;
        }

        @media (max-width: 767.98px) {
            html, body {
                overflow-x: hidden !important;
                max-width: 100vw !important;
            }
            .monthly-bazar-home-showcase {
                padding-top: 14px !important;
                padding-bottom: 18px !important;
            }
            .monthly-bazar-home-showcase .container {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            .monthly-bazar-home-showcase .row {
                --bs-gutter-x: 10px !important;
                --bs-gutter-y: 10px !important;
            }
            .monthly-bazar-home-showcase .card {
                border-radius: 12px !important;
            }
            .monthly-bazar-home-showcase .product-img-wrap,
            .monthly-bazar-home-showcase .card a.bg-light {
                height: 118px !important;
                padding: 8px !important;
            }
            .monthly-bazar-home-showcase .card .card-body {
                padding: 9px !important;
            }
            .monthly-bazar-home-showcase .card .product-delivery-meta {
                font-size: 10.5px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                line-height: 1.3 !important;
            }
            .monthly-bazar-home-showcase .card .product-title {
                font-size: 13px !important;
                line-height: 1.32 !important;
                white-space: normal !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                min-height: 34px !important;
            }
            .monthly-bazar-home-showcase .card .product-price,
            .monthly-bazar-home-showcase .card .text-success {
                font-size: 15px !important;
                line-height: 1.2 !important;
            }
            .monthly-bazar-home-showcase .card .product-price-unit {
                font-size: 11px !important;
                white-space: nowrap !important;
            }
            .product-order-btn,
            .monthly-bazar-home-showcase .card a.product-order-btn,
            .monthly-bazar-home-showcase .card a.btn {
                font-size: 12px !important;
                padding: 7px 8px !important;
                min-height: 34px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 5px !important;
                line-height: 1.15 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
            .product-order-btn i,
            .monthly-bazar-home-showcase .card a.product-order-btn i,
            .monthly-bazar-home-showcase .card a.btn i {
                font-size: 11.5px !important;
                margin-right: 0 !important;
                flex-shrink: 0 !important;
            }
        }

        .product-img-wrap,
        .monthly-bazar-home-showcase .card a.bg-light {
            height: var(--product-img-height) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .product-img-wrap img,
        .monthly-bazar-home-showcase .card img {
            width: var(--product-img-width) !important;
            height: 100% !important;
            object-fit: var(--product-img-fit) !important;
        }

        /* Dynamic Search Bar & Submit Button */
        .header-search-bar-unified {
            background-color: var(--search-bar-bg, #ffffff) !important;
            border: 1.5px solid var(--search-bar-border, #e2e8f0) !important;
        }

        .header-search-bar-unified .unified-search-input {
            background-color: transparent !important;
        }

        .unified-search-submit-btn,
        .header-search-bar-unified .unified-search-submit-btn {
            background: var(--search-btn-bg, #ea580c) !important;
            color: var(--search-btn-text, #ffffff) !important;
            border-color: var(--search-btn-bg, #ea580c) !important;
        }

        /* Floating Triggers: Live Chat & Scroll-to-Top Button */
        #krishi-chat-trigger {
            background: var(--chat-trigger-bg, #ea580c) !important;
            color: var(--chat-trigger-icon, #ffffff) !important;
        }
        #krishi-chat-trigger i {
            color: var(--chat-trigger-icon, #ffffff) !important;
        }

        .scroll-to-top-btn {
            background: var(--scroll-trigger-bg, #ea580c) !important;
            color: var(--scroll-trigger-icon, #ffffff) !important;
        }
        .scroll-to-top-btn i {
            color: var(--scroll-trigger-icon, #ffffff) !important;
        }

        @if(!$chatButtonEnabled)
        #krishi-chat-widget-wrapper {
            display: none !important;
        }
        @endif

        @if(!$scrollButtonEnabled)
        .scroll-to-top-btn {
            display: none !important;
        }
        @endif

        @if(!$contactSectionEnabled)
        #contact,
        .contact-modern-section,
        section#contact {
            display: none !important;
        }
        @endif

        /* Preloader Styles for Multiple Types */
        .spinner-dual-ring {
            display: inline-block;
            width: 64px;
            height: 64px;
        }
        .spinner-dual-ring:after {
            content: " ";
            display: block;
            width: 50px;
            height: 50px;
            margin: 8px;
            border-radius: 50%;
            border: 5px solid var(--preloader-accent, #ea580c);
            border-color: var(--preloader-accent, #ea580c) transparent var(--preloader-accent, #ea580c) transparent;
            animation: spinner-dual-ring 1.2s linear infinite;
        }
        @keyframes spinner-dual-ring {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .pulse-wave-ring {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid var(--preloader-accent, #ea580c);
            animation: pulseWave 1.8s ease-out infinite;
            opacity: 0.8;
        }
        .pulse-wave-ring.wave-delay {
            animation-delay: 0.9s;
        }
        @keyframes pulseWave {
            0% { transform: translate(-50%, -50%) scale(0.6); opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(1.6); opacity: 0; }
        }

        .eco-leaf-spin {
            animation: leafSway 1.5s ease-in-out infinite alternate;
        }
        @keyframes leafSway {
            0% { transform: rotate(-15deg) scale(0.95); }
            100% { transform: rotate(15deg) scale(1.1); }
        }
        .eco-dots-loader span {
            width: 10px;
            height: 10px;
            background: var(--preloader-accent, #10b981);
            border-radius: 50%;
            display: inline-block;
            animation: ecoBounce 1.4s infinite ease-in-out both;
        }
        .eco-dots-loader span:nth-child(1) { animation-delay: -0.32s; }
        .eco-dots-loader span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes ecoBounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        .top-progress-preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 5px;
            background: rgba(0,0,0,0.05);
            z-index: 99999999;
        }
        .top-progress-bar-flow {
            height: 100%;
            background: var(--preloader-accent, #ea580c);
            animation: progressFlow 1.6s infinite ease-in-out;
        }
        @keyframes progressFlow {
            0% { width: 0%; left: 0; }
            50% { width: 70%; left: 20%; }
            100% { width: 100%; left: 100%; }
        }

        @if($btnAnimationActive)
        /* Button Pulse & Shimmer Keyframes */
        @keyframes dynamicBtnPulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 126, 138, 0.65);
            }
            70% {
                transform: scale(1.035);
                box-shadow: 0 0 0 8px rgba(0, 126, 138, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 126, 138, 0);
            }
        }
        .btn-animated-pulse,
        .btn-order-pulse,
        .btn-pulse-active {
            animation: dynamicBtnPulse 2.2s infinite ease-in-out !important;
            transition: all 0.3s ease !important;
        }
        @endif
        .rev_slider > ul li.slider-shape .slotholder::before {
            display: none !important;
            background: transparent !important;
            opacity: 0 !important;
        }
        .top-header-bar {
            background: #0f172a;
            color: #cbd5e1;
            padding: 8px 0;
            font-size: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .top-header-bar a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s;
        }
        .top-header-bar a:hover {
            color: #38bdf8;
        }
        @media (min-width: 1200px) {
            .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
                max-width: 1480px !important;
            }
        }
        .ownavigation a.navbar-brand {
            display: inline-flex !important;
            align-items: center !important;
            height: auto !important;
            padding: 0 !important;
            margin: 0 15px 0 0 !important;
            position: relative !important;
            z-index: 10 !important;
        }
        .ownavigation a.navbar-brand img {
            height: 75px !important;
            max-height: 75px !important;
            width: auto !important;
            min-width: 75px !important;
            display: block !important;
            position: static !important;
            background: transparent !important;
            padding: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }
        .ownavigation .navbar-nav .nav-link {
            font-family: 'Hind Siliguri', 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px !important;
            white-space: nowrap !important;
            color: #334155 !important;
            padding: 10px 10px !important;
            transition: all 0.2s ease;
        }
        .ownavigation .navbar-nav .nav-link:hover,
        .ownavigation .navbar-nav li.active .nav-link {
            color: #1b88ce !important;
        }
        .ownavigation .navbar-nav .btn-nav-register {
            background: linear-gradient(135deg, #1b88ce, #1469a0) !important;
            color: #ffffff !important;
            border-radius: 25px;
            padding: 8px 20px !important;
            box-shadow: 0 4px 12px rgba(27,136,206,0.3);
            margin-left: 6px;
        }
        .ownavigation .navbar-nav .btn-nav-register,
        .ownavigation .navbar-nav .btn-nav-register:hover,
        .ownavigation .navbar-nav .btn-nav-register:focus,
        .ownavigation .navbar-nav .btn-nav-register i {
            color: #ffffff !important;
        }
        .ownavigation .navbar-nav .btn-nav-register:hover {
            box-shadow: 0 6px 16px rgba(27,136,206,0.45);
            transform: translateY(-1px);
        }

        /* Hide slider arrows & overlay caption boxes as requested */
        .tparrows, .tp-bullets, .tp-caption {
            display: none !important;
        }

        /* Mobile responsive fix for gallery box - 2 items per row */
        @media (max-width: 575.98px) {
            .gallery-list {
                display: flex !important;
                flex-wrap: wrap !important;
                margin-left: -6px !important;
                margin-right: -6px !important;
            }
            .gallery-list .gallery-box,
            .portfolio-section .gallery-box {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
                padding-left: 6px !important;
                padding-right: 6px !important;
                margin-bottom: 12px !important;
                float: left !important;
            }
            .gallery-box .gallery-content {
                position: relative !important;
                overflow: hidden !important;
                border-radius: 8px !important;
                width: 100% !important;
            }
            .gallery-box .gallery-content img,
            .gallery-box .gallery-content i img {
                width: 100% !important;
                height: 160px !important;
                object-fit: cover !important;
                border-radius: 8px !important;
                display: block !important;
            }
        }

        @media (min-width: 576px) and (max-width: 767.98px) {
            .gallery-list {
                display: flex !important;
                flex-wrap: wrap !important;
                margin-left: -8px !important;
                margin-right: -8px !important;
            }
            .gallery-list .gallery-box,
            .portfolio-section .gallery-box {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
                padding-left: 8px !important;
                padding-right: 8px !important;
                margin-bottom: 16px !important;
                float: left !important;
            }
            .gallery-box .gallery-content img,
            .gallery-box .gallery-content i img {
                width: 100% !important;
                height: 200px !important;
                object-fit: cover !important;
                border-radius: 8px !important;
                display: block !important;
            }
        }
        /* ==========================================================================
           Seamless Cinematic ekrishisheba Preloader (Card-Free / Organic Floating)
           ========================================================================== */
        #loader.ekrishi-preloader-wrap,
        #site-preloader.ekrishi-preloader-wrap,
        .ekrishi-preloader-wrap {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            background: radial-gradient(circle at 50% 45%, #ffffff 0%, #f8fafc 65%, #f1f5f9 100%) !important;
            z-index: 99999999 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            overflow: hidden !important;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.5s ease !important;
            pointer-events: all;
        }

        #loader.ekrishi-preloader-wrap.loaded,
        #site-preloader.ekrishi-preloader-wrap.loaded,
        .ekrishi-preloader-wrap.loaded {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        #loader.ekrishi-preloader-wrap.loaded .ekrishi-preloader-stage,
        #site-preloader.ekrishi-preloader-wrap.loaded .ekrishi-preloader-stage,
        .ekrishi-preloader-wrap.loaded .ekrishi-preloader-stage {
            transform: scale(0.96) translateY(-10px) !important;
            opacity: 0 !important;
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.45s ease !important;
        }

        .ekrishi-preloader-stage {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            max-width: 440px;
            padding: 20px;
            animation: ekrishiStageEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes ekrishiStageEntrance {
            0% {
                opacity: 0;
                transform: scale(0.92) translateY(14px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .preloader-brand-core {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 130px;
            width: 100%;
            margin-bottom: 24px;
        }

        .preloader-ambient-glow {
            position: absolute;
            width: 270px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(245, 158, 11, 0.28) 0%, rgba(16, 185, 129, 0.12) 45%, transparent 75%);
            filter: blur(28px);
            animation: ekrishiCoreBreath 3.5s ease-in-out infinite alternate;
            pointer-events: none;
        }

        @keyframes ekrishiCoreBreath {
            0% { transform: scale(0.88); opacity: 0.6; }
            100% { transform: scale(1.18); opacity: 1; }
        }

        .preloader-orbital-ring {
            position: absolute;
            width: 250px;
            height: 105px;
            border-radius: 50%;
            border: 1.5px dashed rgba(245, 158, 11, 0.35);
            animation: ekrishiOrbitRotate 12s linear infinite;
            pointer-events: none;
        }

        .preloader-orbital-ring.ring-reverse {
            width: 270px;
            height: 115px;
            border: 1px solid rgba(16, 185, 129, 0.28);
            border-top-color: #10b981;
            border-bottom-color: #f59e0b;
            border-left-color: transparent;
            border-right-color: transparent;
            animation: ekrishiOrbitRotateReverse 8s linear infinite;
        }

        @keyframes ekrishiOrbitRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes ekrishiOrbitRotateReverse {
            0% { transform: rotate(360deg); }
            100% { transform: rotate(0deg); }
        }

        .preloader-logo-frame {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            overflow: hidden;
            border-radius: 12px;
        }

        .preloader-brand-img {
            height: 56px;
            max-height: 60px;
            width: auto;
            max-width: 230px;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.06));
            animation: ekrishiLogoFloatPhysics 3.2s ease-in-out infinite;
        }

        @keyframes ekrishiLogoFloatPhysics {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }

        .preloader-light-glint {
            position: absolute;
            top: 0;
            left: -130%;
            width: 50%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(255, 255, 255, 0.65) 50%,
                transparent 100%
            );
            transform: skewX(-25deg);
            animation: ekrishiGlintPass 3s infinite;
            pointer-events: none;
        }

        @keyframes ekrishiGlintPass {
            0% { left: -130%; }
            40%, 100% { left: 160%; }
        }

        .preloader-meta-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .preloader-meta-subtitle {
            font-family: 'Hind Siliguri', 'Poppins', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
            letter-spacing: 0.04em;
            margin: 0 0 16px 0;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
        }

        .preloader-line-track {
            width: 180px;
            height: 3px;
            background: rgba(148, 163, 184, 0.22);
            border-radius: 999px;
            overflow: hidden;
            position: relative;
            margin-bottom: 14px;
        }

        .preloader-line-flow {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 40%;
            border-radius: 999px;
            background: linear-gradient(90deg, #10b981 0%, #f59e0b 50%, #ea580c 100%);
            box-shadow: 0 0 10px rgba(245, 158, 11, 0.7);
            animation: ekrishiLineFlowMotion 1.5s cubic-bezier(0.65, 0, 0.35, 1) infinite;
        }

        @keyframes ekrishiLineFlowMotion {
            0% {
                left: -40%;
                width: 25%;
            }
            50% {
                width: 50%;
            }
            100% {
                left: 100%;
                width: 25%;
            }
        }

        .preloader-status-meta {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .preloader-live-beacon {
            width: 6.5px;
            height: 6.5px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.85);
            animation: ekrishiBeaconBlink 1.4s ease-in-out infinite;
        }

        @keyframes ekrishiBeaconBlink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(0.8); }
        }

        .preloader-status-caption {
            font-family: 'Hind Siliguri', 'Poppins', sans-serif;
            font-size: 12.5px;
            font-weight: 500;
            color: #64748b;
            letter-spacing: 0.03em;
        }

        /* Seamless Preloader Dark Theme System */
        body.dark-theme #loader.ekrishi-preloader-wrap,
        body.dark-theme #site-preloader.ekrishi-preloader-wrap,
        body.dark-theme .ekrishi-preloader-wrap,
        body.dark-skin #loader.ekrishi-preloader-wrap,
        html[data-theme="dark"] #loader.ekrishi-preloader-wrap,
        html[data-theme="dark"] #site-preloader.ekrishi-preloader-wrap,
        html[data-theme="dark"] .ekrishi-preloader-wrap {
            background: radial-gradient(circle at 50% 45%, #0f172a 0%, #0a0f1d 60%, #060911 100%) !important;
        }

        body.dark-theme .preloader-ambient-glow,
        body.dark-skin .preloader-ambient-glow,
        html[data-theme="dark"] .preloader-ambient-glow {
            background: radial-gradient(ellipse at center, rgba(245, 158, 11, 0.22) 0%, rgba(16, 185, 129, 0.1) 45%, transparent 75%) !important;
            filter: blur(34px);
        }

        body.dark-theme .preloader-meta-subtitle,
        body.dark-skin .preloader-meta-subtitle,
        html[data-theme="dark"] .preloader-meta-subtitle {
            color: #cbd5e1 !important;
            text-shadow: none !important;
        }

        body.dark-theme .preloader-line-track,
        body.dark-skin .preloader-line-track,
        html[data-theme="dark"] .preloader-line-track {
            background: rgba(255, 255, 255, 0.1) !important;
        }

        body.dark-theme .preloader-status-caption,
        body.dark-skin .preloader-status-caption,
        html[data-theme="dark"] .preloader-status-caption {
            color: #94a3b8 !important;
        }

        body.dark-theme .preloader-light-glint,
        body.dark-skin .preloader-light-glint,
        html[data-theme="dark"] .preloader-light-glint {
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(255, 255, 255, 0.35) 50%,
                transparent 100%
            ) !important;
        }

        /* ==========================================================================
           GLOBAL DARK MODE THEME SYSTEM
           ========================================================================== */
        html[data-theme="dark"], body.dark-theme {
            background-color: #0b1120 !important;
            color: #f1f5f9 !important;
        }
        body.dark-theme .header-sub-nav-bar,
        html[data-theme="dark"] .header-sub-nav-bar {
            background: #0f172a !important;
            border-color: #1e293b !important;
        }
        body.dark-theme .sub-nav-link-item,
        html[data-theme="dark"] .sub-nav-link-item {
            color: #cbd5e1 !important;
        }
        body.dark-theme .sub-nav-link-item:hover,
        body.dark-theme .sub-nav-link-item.active,
        html[data-theme="dark"] .sub-nav-link-item:hover,
        html[data-theme="dark"] .sub-nav-link-item.active {
            color: #f59e0b !important;
        }
        body.dark-theme .header-theme-toggle-btn,
        html[data-theme="dark"] .header-theme-toggle-btn {
            background: rgba(255, 255, 255, 0.25) !important;
            color: #fbbf24 !important;
            border-color: rgba(251, 191, 36, 0.6) !important;
        }
        body.dark-theme .mobile-nav-drawer,
        html[data-theme="dark"] .mobile-nav-drawer {
            background: #0f172a !important;
            color: #f1f5f9 !important;
        }
        body.dark-theme .mobile-nav-link,
        html[data-theme="dark"] .mobile-nav-link {
            color: #cbd5e1 !important;
            border-color: #1e293b !important;
        }
        body.dark-theme .site-main,
        html[data-theme="dark"] .site-main {
            background: #0b1120 !important;
        }
        body.dark-theme .bg-white,
        html[data-theme="dark"] .bg-white {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
        }
        body.dark-theme .bg-light,
        html[data-theme="dark"] .bg-light {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
        }
        body.dark-theme .text-dark,
        html[data-theme="dark"] .text-dark {
            color: #f8fafc !important;
        }
        body.dark-theme .border,
        html[data-theme="dark"] .border {
            border-color: #1e293b !important;
        }
        body.dark-theme .footer-main-container,
        html[data-theme="dark"] .footer-main-container {
            background: #050b14 !important;
            border-top: 1px solid #1e293b !important;
        }
    </style>
</head>

<body class="{{ $siteTheme === 'dark' ? 'dark-theme' : '' }}" data-offset="200" data-spy="scroll" data-target=".ownavigation">
    @if($preloaderEnabled)
    <!-- Dynamic Multi-Style Preloader System (Enabled / Controlled from Admin) -->
    <div id="site-preloader" class="ekrishi-preloader-wrap preloader-type-{{ $preloaderType }}">
        @if($preloaderType === 'cinematic_orbital')
            <!-- 1. Cinematic Orbital Ring -->
            <div class="ekrishi-preloader-stage">
                <div class="preloader-brand-core">
                    <div class="preloader-ambient-glow"></div>
                    <div class="preloader-orbital-ring"></div>
                    <div class="preloader-orbital-ring ring-reverse"></div>
                    <div class="preloader-logo-frame">
                        <img src="{{ asset('upload/images/backend/logo') }}/{{ setting('logo') }}" 
                             alt="{{ setting('site_title', 'ekrishisheba') }}" 
                             class="preloader-brand-img"
                             onerror="this.onerror=null;this.src='{{ asset('upload/images/backend/logo/1794574025FD2hX.png') }}';">
                        <div class="preloader-light-glint"></div>
                    </div>
                </div>

                <div class="preloader-meta-wrap">
                    <p class="preloader-meta-subtitle">{{ $isBn ? 'স্মার্ট ডিজিটাল কৃষি সেবা প্ল্যাটফর্ম' : 'Smart Digital Agriculture Platform' }}</p>
                    <div class="preloader-line-track">
                        <div class="preloader-line-flow"></div>
                    </div>
                    <div class="preloader-status-meta">
                        <span class="preloader-live-beacon"></span>
                        <span class="preloader-status-caption">{{ $isBn ? 'লোড হচ্ছে...' : 'Loading...' }}</span>
                    </div>
                </div>
            </div>
        @elseif($preloaderType === 'spinner_circular')
            <!-- 2. Circular Dual Spinner -->
            <div class="text-center p-4">
                <div class="spinner-dual-ring mb-3"></div>
                <h5 class="fw-bold text-dark mt-2">{{ setting('title') ?: 'ekrishisheba' }}</h5>
                <small class="text-muted">{{ $isBn ? 'অনুগ্রহ করে অপেক্ষা করুন...' : 'Please wait...' }}</small>
            </div>
        @elseif($preloaderType === 'pulse_logo')
            <!-- 3. Pulse Logo Wave -->
            <div class="text-center p-4">
                <div class="pulse-logo-container mb-3 position-relative d-inline-block" style="width: 100px; height: 100px; display: inline-flex; align-items: center; justify-content: center;">
                    <div class="pulse-wave-ring"></div>
                    <div class="pulse-wave-ring wave-delay"></div>
                    <img src="{{ asset('upload/images/backend/logo') }}/{{ setting('logo') }}" style="max-height: 52px; position: relative; z-index: 2;" onerror="this.onerror=null;this.src='{{ asset('upload/images/backend/logo/1794574025FD2hX.png') }}';">
                </div>
                <h6 class="fw-bold text-success mt-2">{{ $isBn ? 'লোড হচ্ছে...' : 'Loading...' }}</h6>
            </div>
        @elseif($preloaderType === 'leaf_agriculture')
            <!-- 4. Eco Leaf & Dot Loader -->
            <div class="text-center p-4">
                <div class="eco-leaf-spin mb-3">
                    <i class="fa fa-leaf fa-3x" style="color: var(--preloader-accent, #10b981);"></i>
                </div>
                <div class="eco-dots-loader d-flex justify-content-center gap-2 mt-2">
                    <span></span><span></span><span></span>
                </div>
                <p class="fw-bold text-dark mt-2 small">{{ $isBn ? 'ডিজিটাল কৃষি সেবা লোড হচ্ছে...' : 'Loading Agriculture Services...' }}</p>
            </div>
        @elseif($preloaderType === 'progress_bar')
            <!-- 5. Minimal Top Bar -->
            <div class="top-progress-preloader">
                <div class="top-progress-bar-flow"></div>
            </div>
        @endif
    </div>
    @endif

    @if(!Route::is('/'))
    @php
        $siteLang = request()->cookie('ekrishi_lang', 'en');
        $isBn = ($siteLang === 'bn');
    @endphp
    <!-- Dynamic Marquee Notice Top Header Bar - Inside Container -->
    <div class="top-marquee-notice-bar">
        <div class="container">
            <div class="d-flex align-items-center w-100">
                <!-- Notice Badge -->
                <div class="marquee-badge-wrap d-flex align-items-center flex-shrink-0" style="background: var(--btn-theme-color, #007e8a) !important; margin-right: 14px !important;">
                    <span class="marquee-live-dot" style="margin-right: 6px !important;"></span>
                    <i class="fa fa-bullhorn marquee-icon" style="margin-right: 6px !important;"></i>
                    <span class="marquee-badge-title">{{ $isBn ? 'নোটিশ:' : 'Notice:' }}</span>
                </div>

                <!-- Scrolling Marquee Area -->
                <div class="marquee-ticker-wrap flex-grow-1 overflow-hidden" style="overflow: hidden; width: 100%; min-width: 0;">
                    <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" class="marquee-ticker-content" width="100%" style="width: 100%; display: block;">
                        {{ setting('top_notice') ?: (setting('notice') ?: ($isBn ? 'ekrishisheba-তে স্বাগতম! আধুনিক ও নিরাপদ কৃষি প্ল্যাটফর্ম।' : 'Welcome to ekrishisheba! Modern, safe & reliable digital agro platform.')) }}
                    </marquee>
                </div>
            </div>
        </div>
    </div>

    <!-- Golden Sticky Navbar Header -->
    <header class="react-main-header golden-navbar sticky-top">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between header-inner-row">
                <!-- Brand Logo -->
                <a href="{{ route('/') }}" class="react-brand-logo flex-shrink-0">
                    <img src="{{ asset('upload/images/backend/logo') }}/{{ setting('logo') }}" alt="{{ setting('title') }}" />
                </a>

                <!-- Prominent Search Bar (Taking Full Space on Desktop) -->
                <div class="d-none d-lg-flex flex-grow-1 search-container-col" id="bladeSearchWrap" style="margin: 0 18px !important;">
                    <form class="header-search-bar-unified w-100" id="bladeSearchForm" onsubmit="event.preventDefault();">
                        <input
                            type="text"
                            id="bladeSearchInput"
                            class="unified-search-input"
                            placeholder="{{ $isBn ? 'জমি, ফ্ল্যাট, পণ্য, প্যাকেজ বা সেবা খুঁজুন...' : 'Search land, properties, packages, stocks...' }}"
                            autocomplete="off"
                        />
                        <button type="button" id="bladeSearchClear" class="search-clear-inline-btn" style="display: none;">
                            <i class="fa fa-times-circle"></i>
                        </button>
                        <button type="submit" class="unified-search-submit-btn">
                            <i class="fa fa-search me-1"></i>
                            <span>Search</span>
                        </button>
                    </form>
                    <div id="bladeSearchResults" class="header-search-dropdown-menu" style="display: none;"></div>
                </div>

                <!-- Right Action Icons: Language Pill + Dark Mode Moon/Sun + Auth Buttons (Generous Spacing) -->
                <div class="d-none d-lg-flex align-items-center header-right-actions flex-shrink-0">
                    <!-- Language Switcher Pill [ EN | বাংলা ] -->
                    <div class="header-lang-switcher-pill" style="margin-right: 16px !important;">
                        <button
                            type="button"
                            class="lang-btn {{ !$isBn ? 'active' : '' }}"
                            onclick="switchSiteLang('en')"
                            title="English"
                        >
                            EN
                        </button>
                        <span class="lang-divider">|</span>
                        <button
                            type="button"
                            class="lang-btn {{ $isBn ? 'active' : '' }}"
                            onclick="switchSiteLang('bn')"
                            title="বাংলা"
                        >
                            বাংলা
                        </button>
                    </div>

                    <!-- Dark / Black Mode Toggle Button -->
                    <button
                        type="button"
                        class="header-theme-toggle-btn {{ $siteTheme === 'dark' ? 'is-dark' : '' }}"
                        onclick="switchSiteTheme('{{ $siteTheme === 'dark' ? 'light' : 'dark' }}')"
                        title="{{ $siteTheme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode / ব্ল্যাক মোড' }}"
                        aria-label="Toggle Theme"
                        style="margin-right: 16px !important;"
                    >
                        @if($siteTheme === 'dark')
                            <i class="fa fa-sun-o theme-icon-sun"></i>
                        @else
                            <i class="fa fa-moon-o theme-icon-moon"></i>
                        @endif
                    </button>

                    <!-- Auth / Dashboard Buttons with Portal Dropdowns -->
                    <div class="header-auth-buttons">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-golden-action">
                                <i class="fa fa-tachometer me-2"></i> {{ $isBn ? 'ড্যাশবোর্ড' : 'Dashboard' }}
                            </a>
                        @else
                            <div class="d-flex align-items-center">
                                <!-- Login Dropdown -->
                                <div class="position-relative auth-dropdown-wrapper">
                                    <button
                                        type="button"
                                        class="btn-golden-action-outline d-inline-flex align-items-center"
                                        onclick="toggleBladeAuthDropdown('bladeLoginMenu')"
                                        style="margin-right: 14px !important; cursor: pointer;"
                                    >
                                        <i class="fa fa-sign-in me-1"></i>
                                        <span>{{ $isBn ? 'লগইন' : 'Login' }}</span>
                                        <i class="fa fa-chevron-down ms-2" style="font-size: 10px;"></i>
                                    </button>

                                    <div id="bladeLoginMenu" class="auth-portal-dropdown-menu shadow-lg" style="display: none;">
                                        <div class="auth-dropdown-header">
                                            <span class="auth-dropdown-title">
                                                <i class="fa fa-lock text-warning me-1"></i>
                                                {{ $isBn ? 'লগইন ও প্রবেশ পোর্টাল' : 'Portal Login Access' }}
                                            </span>
                                        </div>

                                        <a href="{{ route('login') }}" class="auth-dropdown-item">
                                            <div class="auth-icon-badge bg-emerald">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <div class="auth-item-info">
                                                <div class="auth-item-title">{{ $isBn ? 'কাস্টমার লগইন' : 'Customer Login' }}</div>
                                                <div class="auth-item-sub">{{ $isBn ? 'কেনাকাটা ও সাধারণ গ্রাহক একাউন্ট' : 'Shopper & Customer Account' }}</div>
                                            </div>
                                            <i class="fa fa-angle-right auth-arrow"></i>
                                        </a>

                                        <a href="{{ route('agent.login') }}" class="auth-dropdown-item">
                                            <div class="auth-icon-badge bg-amber">
                                                <i class="fa fa-handshake-o"></i>
                                            </div>
                                            <div class="auth-item-info">
                                                <div class="auth-item-title">{{ $isBn ? 'এজেন্ট পয়েন্ট লগইন' : 'Agent Point Login' }}</div>
                                                <div class="auth-item-sub">{{ $isBn ? 'মাসিক বাজার ডেলিভারি হাব ও পয়েন্ট' : 'Delivery Hub & Cash Collection' }}</div>
                                            </div>
                                            <i class="fa fa-angle-right auth-arrow"></i>
                                        </a>

                                        <a href="{{ route('supplier.login') }}" class="auth-dropdown-item">
                                            <div class="auth-icon-badge bg-orange">
                                                <i class="fa fa-truck"></i>
                                            </div>
                                            <div class="auth-item-info">
                                                <div class="auth-item-title">{{ $isBn ? 'সাপ্লায়ার লগইন' : 'Supplier Login' }}</div>
                                                <div class="auth-item-sub">{{ $isBn ? 'পণ্য সরবরাহ, চালান ও লেজার পোর্টাল' : 'Product Supply & Invoices' }}</div>
                                            </div>
                                            <i class="fa fa-angle-right auth-arrow"></i>
                                        </a>

                                        <div class="auth-dropdown-divider"></div>

                                        <a href="{{ route('admin.login') }}" class="auth-dropdown-item admin-item">
                                            <div class="auth-icon-badge bg-indigo">
                                                <i class="fa fa-shield"></i>
                                            </div>
                                            <div class="auth-item-info">
                                                <div class="auth-item-title">{{ $isBn ? 'অ্যাডমিন ও স্টাফ লগইন' : 'Admin & Staff Portal' }}</div>
                                                <div class="auth-item-sub">{{ $isBn ? 'সিস্টেম সেন্ট্রাল কন্ট্রোল প্যানেল' : 'System Administration & ERP' }}</div>
                                            </div>
                                            <i class="fa fa-angle-right auth-arrow"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Register Dropdown -->
                                <div class="position-relative auth-dropdown-wrapper">
                                    <button
                                        type="button"
                                        class="btn-golden-action d-inline-flex align-items-center"
                                        onclick="toggleBladeAuthDropdown('bladeRegisterMenu')"
                                        style="cursor: pointer;"
                                    >
                                        <i class="fa fa-user-plus me-1"></i>
                                        <span>{{ $isBn ? 'রেজিস্ট্রেশন' : 'Register' }}</span>
                                        <i class="fa fa-chevron-down ms-2" style="font-size: 10px;"></i>
                                    </button>

                                    <div id="bladeRegisterMenu" class="auth-portal-dropdown-menu shadow-lg" style="display: none;">
                                        <div class="auth-dropdown-header">
                                            <span class="auth-dropdown-title">
                                                <i class="fa fa-user-plus text-success me-1"></i>
                                                {{ $isBn ? 'নতুন একাউন্ট নিবন্ধন' : 'Create New Account' }}
                                            </span>
                                        </div>

                                        <a href="{{ route('register.referlink') }}" class="auth-dropdown-item">
                                            <div class="auth-icon-badge bg-emerald">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <div class="auth-item-info">
                                                <div class="auth-item-title">{{ $isBn ? 'কাস্টমার রেজিস্ট্রেশন' : 'Customer Registration' }}</div>
                                                <div class="auth-item-sub">{{ $isBn ? 'নতুন গ্রাহক ও সাধারণ মেম্বারশিপ' : 'New Shopper & Member Account' }}</div>
                                            </div>
                                            <i class="fa fa-angle-right auth-arrow"></i>
                                        </a>

                                        <a href="{{ route('supplier.register') }}" class="auth-dropdown-item">
                                            <div class="auth-icon-badge bg-orange">
                                                <i class="fa fa-truck"></i>
                                            </div>
                                            <div class="auth-item-info">
                                                <div class="auth-item-title">{{ $isBn ? 'সাপ্লায়ার রেজিস্ট্রেশন' : 'Supplier Registration' }}</div>
                                                <div class="auth-item-sub">{{ $isBn ? 'পাইকারি মার্চেন্ট ও ভেন্ডর পার্টনার' : 'Vendor & Supply Partner Signup' }}</div>
                                            </div>
                                            <i class="fa fa-angle-right auth-arrow"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>

                <!-- Mobile Header Controls - Clean Hamburger Toggle Only -->
                <div class="mobile-header-controls d-flex d-lg-none align-items-center">
                    <button
                        type="button"
                        class="mobile-nav-toggle-btn-golden"
                        onclick="document.getElementById('bladeMobileDrawer').classList.toggle('open'); document.getElementById('bladeDrawerOverlay').classList.toggle('show');"
                        aria-label="Toggle Navigation Menu"
                    >
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sub-Navigation Strip (Desktop Menu below Main Header) -->
        <div class="header-sub-nav-bar d-none d-lg-block">
            <div class="container">
                <nav class="d-flex align-items-center sub-nav-links-row" style="flex-wrap: nowrap; white-space: nowrap; gap: 12px;">
                    <a href="{{ route('/') }}" class="sub-nav-link-item {{ Route::is('/') ? 'active' : '' }}">{{ $isBn ? 'হোম' : 'Home' }}</a>
                    <a href="{{ route('products.index') }}" class="sub-nav-link-item {{ Route::is('products.*') || Route::is('shop.*') ? 'active' : '' }}" style="background: rgba(30, 64, 175, 0.08); border-radius: 20px; padding: 4px 12px; border: 1px solid rgba(30, 64, 175, 0.25); color: #0284c7; font-weight: 700;">
                        <i class="fa fa-shopping-bag text-primary me-1"></i>
                        <span>{{ $isBn ? 'আমাদের পণ্য' : 'Our Products' }}</span>
                        <span class="badge bg-success ms-1 small" style="font-size: 10px; vertical-align: middle;">Shop</span>
                    </a>
                    @if(setting('menu_stock_status', '1') !== '0')
                    <a href="{{ route('stock.index') }}" class="sub-nav-link-item {{ Route::is('stock.*') ? 'active' : '' }}">{{ setting('menu_stock_name_' . ($isBn ? 'bn' : 'en')) ?: ($isBn ? 'স্টক মার্কেট' : 'Stock Market') }}</a>
                    @endif
                    <a href="{{ route('properties.index') }}" class="sub-nav-link-item {{ Route::is('properties.*') ? 'active' : '' }}" style="background: rgba(22, 163, 74, 0.1); border-radius: 20px; padding: 4px 12px; border: 1px solid rgba(22, 163, 74, 0.3);">
                        <i class="fa fa-map-marker text-success me-1"></i>
                        <span class="fw-bold">{{ $isBn ? 'জমি ও প্রপার্টি' : 'Land & Properties' }}</span>
                        <span class="badge bg-danger ms-1 small" style="font-size: 10px; vertical-align: middle;">New</span>
                    </a>
                    @if(setting('menu_packages_status', '1') !== '0')
                    <a href="{{ route('/') }}#packages" class="sub-nav-link-item">{{ setting('menu_packages_name_' . ($isBn ? 'bn' : 'en')) ?: ($isBn ? 'প্যাকেজসমূহ' : 'Our Packages') }}</a>
                    @endif
                    @if(setting('menu_membership_status', '1') !== '0')
                    <a href="{{ route('/') }}#card-benefits" class="sub-nav-link-item">{{ setting('menu_membership_name_' . ($isBn ? 'bn' : 'en')) ?: ($isBn ? 'মেম্বারশিপ কার্ড' : 'Membership Cards') }}</a>
                    @endif
                    <a href="{{ route('gallery') }}" class="sub-nav-link-item {{ Route::is('gallery') ? 'active' : '' }}">{{ $isBn ? 'গ্যালারি' : 'Gallery' }}</a>
                    <a href="{{ route('career') }}" class="sub-nav-link-item {{ Route::is('career') ? 'active' : '' }}">{{ $isBn ? 'ক্যারিয়ার' : 'Career' }}</a>
                    <a href="{{ route('contact') }}" class="sub-nav-link-item {{ Route::is('contact') ? 'active' : '' }}">{{ $isBn ? 'যোগাযোগ' : 'Contact' }}</a>
                    <a href="{{ route('blogs.index') }}" class="sub-nav-link-item {{ Route::is('blogs.*') ? 'active' : '' }}">{{ $isBn ? 'আওয়ার ব্লগ পার্ট' : 'Our Blog Part' }}</a>

                    <!-- Investments Dropdown (Exact 9 Sectors Dark Emerald Style) -->
                    <div class="blade-nav-dd">
                        <a href="{{ route('investments.showcase') }}" class="sub-nav-link-item {{ Route::is('investments.*') ? 'active' : '' }}">
                            <span>{{ $isBn ? 'বিনিয়োগসমূহ' : 'Investments' }}</span>
                            <i class="fa fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
                        </a>
                        <div class="blade-nav-dd-menu blade-dd-dark9">
                            <a href="{{ route('investments.showcase') }}"><i class="fa fa-th-large" style="color:#facc15;"></i> {{ $isBn ? '৯টি সেক্টর ওভারভিউ' : 'Overview of 9 Sectors' }}</a>
                            <a href="{{ route('investments.sector.detail', 'consumer-goods') }}"><i class="fa fa-shopping-basket" style="color:#4ade80;"></i> {{ $isBn ? '০১. ভোগ্যপণ্য (FMCG)' : '01. Consumer Goods (FMCG)' }}</a>
                            <a href="{{ route('investments.sector.detail', 'housing-real-estate') }}"><i class="fa fa-building" style="color:#60a5fa;"></i> {{ $isBn ? '০২. আবাসন ও রিয়েল এস্টেট' : '02. Housing / Real Estate' }}</a>
                            <a href="{{ route('investments.sector.detail', 'fisheries') }}"><i class="fa fa-tint" style="color:#38bdf8;"></i> {{ $isBn ? '০৩. মৎস্য খামার ও মাছ চাষ' : '03. Fisheries' }}</a>
                            <a href="{{ route('investments.sector.detail', 'livestock-farming') }}"><i class="fa fa-paw" style="color:#facc15;"></i> {{ $isBn ? '০৪. গবাদিপশু ও পশুপালন' : '04. Livestock Farming' }}</a>
                            <a href="{{ route('investments.sector.detail', 'farmhouse') }}"><i class="fa fa-home" style="color:#4ade80;"></i> {{ $isBn ? '০৫. খামারবাড়ি প্রকল্প' : '05. Farmhouse' }}</a>
                            <a href="{{ route('investments.sector.detail', 'plot-buying-selling') }}"><i class="fa fa-map-marker" style="color:#fb923c;"></i> {{ $isBn ? '০৬. জমি ক্রয়-বিক্রয়' : '06. Plot Buying & Selling' }}</a>
                            <a href="{{ route('investments.sector.detail', 'resort') }}"><i class="fa fa-tree" style="color:#34d399;"></i> {{ $isBn ? '০৭. রিসোর্ট ও পর্যটন' : '07. Resort' }}</a>
                            <a href="{{ route('investments.sector.detail', 'priority-based-investment') }}"><i class="fa fa-star" style="color:#facc15;"></i> {{ $isBn ? '০৮. অগ্রাধিকারভিত্তিক বিনিয়োগ' : '08. Priority-Based Investment' }}</a>
                            <a href="{{ route('investments.sector.detail', 'import-export') }}"><i class="fa fa-ship" style="color:#60a5fa;"></i> {{ $isBn ? '০৯. আমদানি ও রপ্তানি' : '09. Import & Export' }}</a>
                        </div>
                    </div>

                    <!-- Member Welfare & CSR Support Dropdown (Healthcare, Education, Social/Marriage) -->
                    <div class="blade-nav-dd">
                        <a href="{{ route('welfare.index') }}" class="sub-nav-link-item {{ Route::is('welfare.*') ? 'active' : '' }}">
                            <i class="fa fa-heart" style="color:#dc2626; margin-right: 4px;"></i>
                            <span>{{ $isBn ? 'সদস্য সহায়তা (CSR)' : 'Member Support' }}</span>
                            <i class="fa fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
                        </a>
                        <div class="blade-nav-dd-menu blade-dd-dark9">
                            <a href="{{ route('welfare.index') }}"><i class="fa fa-th-large" style="color:#facc15;"></i> {{ $isBn ? 'সকল সদস্য সহায়তা ওভারভিউ' : 'All Member Welfare Support' }}</a>
                            <a href="{{ route('welfare.index', ['apply' => 'healthcare']) }}"><i class="fa fa-hospital-o" style="color:#fca5a5;"></i> {{ $isBn ? 'হাসপাতাল ও স্বাস্থ্যসেবা সহায়তা' : 'Hospital & Healthcare Support' }}</a>
                            <a href="{{ route('welfare.index', ['apply' => 'education']) }}"><i class="fa fa-graduation-cap" style="color:#93c5fd;"></i> {{ $isBn ? 'স্কুল, কলেজ ও মাদ্রাসা সহায়তা' : 'School, College & Madrasa' }}</a>
                            <a href="{{ route('welfare.index', ['apply' => 'social_marriage']) }}"><i class="fa fa-heart" style="color:#86efac;"></i> {{ $isBn ? 'সামাজিক ও বিবাহ সহায়তা (CSR)' : 'Social & Marriage Support (CSR)' }}</a>
                        </div>
                    </div>

                    <!-- Investor Relations Dropdown (Jamuna Stock Style) -->
                    <div class="blade-nav-dd blade-dd-right">
                        <a href="{{ route('corporate.sectors') }}" class="sub-nav-link-item {{ Route::is('corporate.*') || Route::is('business.investor') ? 'active' : '' }}">
                            <span>{{ $isBn ? 'ইনভেস্টর রিলেশনস' : 'Investor Relations' }}</span>
                            <i class="fa fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i>
                        </a>
                        <div class="blade-nav-dd-menu blade-dd-list">
                            <a href="{{ route('investments.showcase') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-th-large"></i></span>
                                <span><strong>{{ $isBn ? 'ইনভেস্টমেন্ট শোকেস' : 'Investment Showcase' }}</strong><small>{{ $isBn ? 'সকল খাত ও প্রকল্পের শোকেস' : 'All sectors & live projects' }}</small></span>
                            </a>
                            <a href="{{ route('corporate.sectors') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-line-chart"></i></span>
                                <span><strong>{{ $isBn ? 'শীর্ষ ১০ বিনিয়োগ খাত' : 'Top 10 Investment Sectors' }}</strong><small>{{ $isBn ? 'খাতভিত্তিক বিস্তারিত তথ্য' : 'Detailed sector overview' }}</small></span>
                            </a>
                            <a href="{{ route('corporate.activities') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-briefcase"></i></span>
                                <span><strong>{{ $isBn ? 'চলমান বিনিয়োগ প্রকল্প' : 'Active Investment Projects' }}</strong><small>{{ $isBn ? 'উন্মুক্ত ও চলমান প্রজেক্ট' : 'Ongoing enterprise operations' }}</small></span>
                            </a>
                            <a href="{{ route('corporate.investment_policy') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-file-text-o"></i></span>
                                <span><strong>{{ $isBn ? 'বিনিয়োগ নীতিমালা ও শর্তাবলী' : 'Shareholder Rules & Policy' }}</strong><small>{{ $isBn ? 'আইনি চুক্তি ও কমপ্লায়েন্স' : 'Legal agreement & governance' }}</small></span>
                            </a>
                            <a href="{{ route('corporate.profile') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-university"></i></span>
                                <span><strong>{{ $isBn ? 'কর্পোরেট প্রোফাইল' : 'Corporate Profile' }}</strong><small>{{ $isBn ? 'প্রতিষ্ঠানের পরিচিতি ও লক্ষ্য' : 'Company mission & structure' }}</small></span>
                            </a>
                            <a href="{{ route('corporate.board') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-users"></i></span>
                                <span><strong>{{ $isBn ? 'পরিচালনা পর্ষদ' : 'Board of Directors' }}</strong><small>{{ $isBn ? 'নেতৃত্ব ও ব্যবস্থাপনা পর্ষদ' : 'Leadership & directors' }}</small></span>
                            </a>
                            <a href="{{ route('business.investor') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-user-plus"></i></span>
                                <span><strong>{{ $isBn ? 'বিনিয়োগকারী হিসেবে আবেদন' : 'Become an Investor' }}</strong><small>{{ $isBn ? 'অনলাইন ইনভেস্টর রেজিস্ট্রেশন' : 'Apply for investment plans' }}</small></span>
                            </a>
                            <a href="{{ route('business.franchise') }}" class="blade-rel-link">
                                <span class="blade-rel-ic"><i class="fa fa-handshake-o"></i></span>
                                <span><strong>{{ $isBn ? 'প্রাতিষ্ঠানিক পার্টনারশিপ' : 'Institutional Partnerships' }}</strong><small>{{ $isBn ? 'ফ্র্যাঞ্চাইজি ও যৌথ উদ্যোগ' : 'Franchise & joint ventures' }}</small></span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('our.team') }}" class="sub-nav-link-item {{ Route::is('our.team') ? 'active' : '' }}">
                        <i class="fa fa-users me-1" style="color: #007e8a;"></i>{{ $isBn ? 'টিম মেম্বার' : 'Team Member' }}
                    </a>

                    <a href="{{ route('our_videos') }}" class="sub-nav-link-item {{ Route::is('our_videos') ? 'active' : '' }}">
                        <i class="fa fa-play-circle text-danger me-1"></i>{{ $isBn ? 'আমাদের ভিডিও' : 'Our Videos' }}
                    </a>
                </nav>
            </div>
        </div>
        <style>
            .header-sub-nav-bar, .sub-nav-links-row { overflow: visible !important; flex-wrap: nowrap !important; white-space: nowrap !important; }
            .sub-nav-links-row .sub-nav-link-item { font-size: 13px !important; white-space: nowrap !important; padding-left: 6px !important; padding-right: 6px !important; }
            .blade-nav-dd { position: relative; display: inline-flex; align-items: center; }
            .blade-nav-dd-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                background: #ffffff;
                border-radius: 14px;
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
                border: 1px solid #e2e8f0;
                padding: 12px;
                z-index: 9999;
            }
            .blade-nav-dd.blade-dd-right .blade-nav-dd-menu { left: auto; right: 0; }
            .blade-nav-dd:hover .blade-nav-dd-menu { display: block; }
            .blade-dd-wide { width: 520px; }
            .blade-dd-dark9 {
                width: 295px;
                background: var(--header-bg-custom, var(--golden-nav-bg, #007e8a)) !important;
                border: none !important;
                border-top: 3px solid #d4af37 !important;
                border-radius: 0 0 12px 12px !important;
                padding: 6px 0 !important;
            }
            .blade-dd-dark9 a {
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 10px 16px;
                color: #ffffff !important;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.14);
                transition: background 0.18s ease;
            }
            .blade-dd-dark9 a:last-child { border-bottom: none; }
            .blade-dd-dark9 a:hover { background: rgba(255, 255, 255, 0.14); color: #fde68a !important; }
            .blade-dd-dark9 a i { width: 18px; text-align: center; font-size: 14px; }
            .blade-dd-list { width: 330px; }
            .blade-dd-banner {
                display: flex; align-items: center; justify-content: space-between;
                padding: 10px 14px; border-radius: 10px;
                background: linear-gradient(135deg, #007e8a 0%, #065f46 100%);
                color: #ffffff !important; text-decoration: none !important;
                font-weight: 700; font-size: 13.5px; margin-bottom: 10px;
            }
            .blade-dd-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px; }
            .blade-dd-grid a {
                display: flex; align-items: center; gap: 8px;
                padding: 8px 10px; border-radius: 8px;
                background: #f8fafc; color: #1e293b !important;
                font-size: 12.5px; font-weight: 600; text-decoration: none !important;
            }
            .blade-dd-grid a:hover { background: #f0fdfa; color: #007e8a !important; }
            .blade-dd-grid a i { color: #007e8a; width: 16px; text-align: center; }
            .blade-rel-link {
                display: flex; align-items: center; gap: 10px;
                padding: 8px 10px; border-radius: 10px;
                color: #0f172a !important; text-decoration: none !important;
            }
            .blade-rel-link:hover { background: #f0fdfa; }
            .blade-rel-ic {
                width: 32px; height: 32px; border-radius: 8px;
                background: #f0fdfa; color: #007e8a;
                display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            }
            .blade-rel-link strong { display: block; font-size: 13px; line-height: 1.25; }
            .blade-rel-link small { display: block; font-size: 11.5px; color: #64748b; }
        </style>
    </header>

    <!-- Mobile Slide-out Drawer for Blade Pages -->
    <div id="bladeDrawerOverlay" class="mobile-drawer-overlay" onclick="document.getElementById('bladeMobileDrawer').classList.remove('open'); this.classList.remove('show');"></div>
    <div id="bladeMobileDrawer" class="mobile-nav-drawer">
        <div class="mobile-drawer-header golden-drawer-head">
            <img src="{{ asset('upload/images/backend/logo') }}/{{ setting('logo') }}" alt="Logo" class="mobile-drawer-logo" />
            <button class="mobile-drawer-close" onclick="document.getElementById('bladeMobileDrawer').classList.remove('open'); document.getElementById('bladeDrawerOverlay').classList.remove('show');">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="mobile-drawer-body">
            <!-- 1. Login & Registration / Dashboard in Mobile Drawer -->
            <div class="mobile-user-card mb-3 p-3 rounded-3" style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); border: 1px solid #fed7aa;">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-golden-action w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="fa fa-tachometer"></i> {{ $isBn ? 'ড্যাশবোর্ডে প্রবেশ করুন' : 'Go to Dashboard' }}
                    </a>
                @else
                    <div class="small text-muted mb-2 fw-bold text-center">
                        <i class="fa fa-users text-warning me-1"></i>
                        {{ $isBn ? 'পোর্টাল নির্বাচন করুন (লগইন ও রেজিস্ট্রেশন)' : 'Select Portal (Login & Register)' }}
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <!-- Customer Portal Card -->
                        <div class="p-2 bg-white rounded-3 shadow-sm border">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-circle p-1 bg-success text-white"><i class="fa fa-user"></i></span>
                                    <span class="small fw-bold text-dark">{{ $isBn ? 'কাস্টমার পোর্টাল' : 'Customer Portal' }}</span>
                                </div>
                                <small class="text-muted">{{ $isBn ? 'গ্রাহক' : 'Shopper' }}</small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-dark flex-fill fw-bold py-1 text-decoration-none" style="font-size: 12px;">
                                    <i class="fa fa-sign-in me-1"></i> {{ $isBn ? 'লগইন' : 'Login' }}
                                </a>
                                <a href="{{ route('register.referlink') }}" class="btn btn-sm btn-success flex-fill fw-bold py-1 text-decoration-none text-white" style="font-size: 12px;">
                                    <i class="fa fa-user-plus me-1"></i> {{ $isBn ? 'রেজিস্টার' : 'Register' }}
                                </a>
                            </div>
                        </div>

                        <!-- Agent Point Portal Card -->
                        <div class="p-2 bg-white rounded-3 shadow-sm border">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-circle p-1 bg-warning text-dark"><i class="fa fa-handshake-o"></i></span>
                                    <span class="small fw-bold text-dark">{{ $isBn ? 'এজেন্ট পয়েন্ট হাব' : 'Agent Point Hub' }}</span>
                                </div>
                                <small class="text-muted">{{ $isBn ? 'ডেলিভারি' : 'Delivery' }}</small>
                            </div>
                            <a href="{{ route('agent.login') }}" class="btn btn-sm btn-outline-warning w-100 fw-bold py-1 text-decoration-none text-dark" style="font-size: 12px; background: #fffbeb;">
                                <i class="fa fa-sign-in me-1"></i> {{ $isBn ? 'এজেন্ট পয়েন্ট লগইন' : 'Agent Login' }}
                            </a>
                        </div>

                        <!-- Supplier Portal Card -->
                        <div class="p-2 bg-white rounded-3 shadow-sm border">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-circle p-1 bg-info text-white"><i class="fa fa-truck"></i></span>
                                    <span class="small fw-bold text-dark">{{ $isBn ? 'সাপ্লায়ার পোর্টাল' : 'Supplier Portal' }}</span>
                                </div>
                                <small class="text-muted">{{ $isBn ? 'ভেন্ডর' : 'Vendor' }}</small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('supplier.login') }}" class="btn btn-sm btn-outline-primary flex-fill fw-bold py-1 text-decoration-none" style="font-size: 12px;">
                                    <i class="fa fa-sign-in me-1"></i> {{ $isBn ? 'লগইন' : 'Login' }}
                                </a>
                                <a href="{{ route('supplier.register') }}" class="btn btn-sm btn-primary flex-fill fw-bold py-1 text-decoration-none text-white" style="font-size: 12px;">
                                    <i class="fa fa-user-plus me-1"></i> {{ $isBn ? 'রেজিস্টার' : 'Register' }}
                                </a>
                            </div>
                        </div>

                        <!-- Admin & Staff Portal Card -->
                        <div class="p-2 bg-white rounded-3 shadow-sm border">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-circle p-1 bg-secondary text-white"><i class="fa fa-shield"></i></span>
                                    <span class="small fw-bold text-dark">{{ $isBn ? 'অ্যাডমিন ও স্টাফ' : 'Admin & Staff' }}</span>
                                </div>
                                <small class="text-muted">{{ $isBn ? 'কন্ট্রোল' : 'Control' }}</small>
                            </div>
                            <a href="{{ route('admin.login') }}" class="btn btn-sm btn-outline-secondary w-100 fw-bold py-1 text-decoration-none text-dark" style="font-size: 12px;">
                                <i class="fa fa-lock me-1"></i> {{ $isBn ? 'অ্যাডমিন লগইন' : 'Admin Portal Login' }}
                            </a>
                        </div>
                    </div>
                @endauth
            </div>

            <!-- 2. Dark Mode & Language Switcher inside Mobile Drawer -->
            <div class="d-flex align-items-center justify-content-between mb-3 p-2 bg-slate-100 rounded mobile-pref-card" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="d-flex align-items-center">
                    <span class="small text-muted fw-bold me-2" style="margin-right: 8px;">
                        {{ $isBn ? 'থিম:' : 'Theme:' }}
                    </span>
                    <button
                        type="button"
                        class="btn btn-sm {{ $siteTheme === 'dark' ? 'btn-dark text-warning' : 'btn-light text-dark' }} border fw-bold px-3 py-1"
                        onclick="switchSiteTheme('{{ $siteTheme === 'dark' ? 'light' : 'dark' }}')"
                        style="border-radius: 20px;"
                    >
                        @if($siteTheme === 'dark')
                            <span><i class="fa fa-sun-o text-warning me-1"></i> Light</span>
                        @else
                            <span><i class="fa fa-moon-o text-warning me-1"></i> Dark</span>
                        @endif
                    </button>
                </div>

                <div class="d-flex align-items-center">
                    <span class="small text-muted fw-bold me-2" style="margin-right: 8px;">
                        {{ $isBn ? 'ভাষা:' : 'Lang:' }}
                    </span>
                    <div class="header-lang-switcher-pill d-inline-flex">
                        <button
                            type="button"
                            class="lang-btn {{ !$isBn ? 'active' : '' }}"
                            onclick="switchSiteLang('en')"
                        >
                            EN
                        </button>
                        <span class="lang-divider">|</span>
                        <button
                            type="button"
                            class="lang-btn {{ $isBn ? 'active' : '' }}"
                            onclick="switchSiteLang('bn')"
                        >
                            বাংলা
                        </button>
                    </div>
                </div>
            </div>

            <!-- 3. Mobile Search Box with Integrated Search Button -->
            <div class="mobile-search-holder mb-3 position-relative" id="bladeMobileSearchWrap">
                <form class="header-search-bar-unified w-100" onsubmit="event.preventDefault();">
                    <input
                        type="text"
                        id="bladeMobileSearchInput"
                        class="unified-search-input"
                        placeholder="{{ $isBn ? 'জমি, ফ্ল্যাট, পণ্য, প্যাকেজ বা সেবা খুঁজুন...' : 'Search land, properties, packages, stocks...' }}"
                        autocomplete="off"
                    />
                    <button type="submit" class="unified-search-submit-btn px-3">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
                <div id="bladeMobileSearchResults" class="header-search-dropdown-menu" style="display: none;"></div>
            </div>

            <ul class="mobile-nav-list">
                <li class="mobile-nav-item">
                    <a href="{{ route('/') }}" class="mobile-nav-link {{ Route::is('/') ? 'active' : '' }}">
                        <span>{{ $isBn ? 'হোম' : 'Home' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('about') }}" class="mobile-nav-link {{ Route::is('about') ? 'active' : '' }}">
                        <span>{{ $isBn ? 'আমাদের সম্পর্কে' : 'About Us' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('products.index') }}" class="mobile-nav-link {{ Route::is('products.*') || Route::is('shop.*') ? 'active' : '' }}">
                        <span><i class="fa fa-shopping-bag text-primary me-2"></i>{{ $isBn ? 'আমাদের পণ্য' : 'Our Products' }} <span class="badge bg-success ms-1">Shop</span></span>
                        <i class="fa fa-angle-right"></i>
                    </a>
                </li>
                @if(setting('menu_stock_status', '1') !== '0')
                <li class="mobile-nav-item">
                    <a href="{{ route('stock.index') }}" class="mobile-nav-link {{ Route::is('stock.*') ? 'active' : '' }}">
                        <span>{{ setting('menu_stock_name_' . ($isBn ? 'bn' : 'en')) ?: ($isBn ? 'স্টক মার্কেট' : 'Stock Market') }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                @endif
                <li class="mobile-nav-item">
                    <a href="{{ route('properties.index') }}" class="mobile-nav-link {{ Route::is('properties.*') ? 'active' : '' }}">
                        <span><i class="fa fa-map-marker text-success me-2"></i>{{ $isBn ? 'জমি ও প্রপার্টি' : 'Land & Properties' }} <span class="badge bg-danger ms-1">New</span></span>
                        <i class="fa fa-angle-right"></i>
                    </a>
                </li>
                @if(setting('menu_packages_status', '1') !== '0')
                <li class="mobile-nav-item">
                    <a href="{{ route('/') }}#packages" class="mobile-nav-link">
                        <span>{{ setting('menu_packages_name_' . ($isBn ? 'bn' : 'en')) ?: ($isBn ? 'প্যাকেজসমূহ' : 'Our Packages') }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                @endif
                @if(setting('menu_membership_status', '1') !== '0')
                <li class="mobile-nav-item">
                    <a href="{{ route('/') }}#card-benefits" class="mobile-nav-link">
                        <span>{{ setting('menu_membership_name_' . ($isBn ? 'bn' : 'en')) ?: ($isBn ? 'মেম্বারশিপ কার্ড' : 'Membership Cards') }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                @endif
                <li class="mobile-nav-item">
                    <a href="{{ route('gallery') }}" class="mobile-nav-link {{ Route::is('gallery') ? 'active' : '' }}">
                        <span>{{ $isBn ? 'গ্যালারি' : 'Gallery' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('career') }}" class="mobile-nav-link {{ Route::is('career') ? 'active' : '' }}">
                        <span>{{ $isBn ? 'ক্যারিয়ার' : 'Career' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('contact') }}" class="mobile-nav-link {{ Route::is('contact') ? 'active' : '' }}">
                        <span>{{ $isBn ? 'যোগাযোগ' : 'Contact' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('blogs.index') }}" class="mobile-nav-link {{ Route::is('blogs.*') ? 'active' : '' }}">
                        <span>{{ $isBn ? 'আওয়ার ব্লগ পার্ট' : 'Our Blog Part' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('investments.showcase') }}" class="mobile-nav-link {{ Route::is('investments.*') ? 'active' : '' }}">
                        <span><i class="fa fa-line-chart text-success me-2"></i>{{ $isBn ? 'বিনিয়োগসমূহ (Investments)' : 'Investments Showcase' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('corporate.sectors') }}" class="mobile-nav-link {{ Route::is('corporate.*') ? 'active' : '' }}">
                        <span><i class="fa fa-briefcase text-primary me-2"></i>{{ $isBn ? 'ইনভেস্টর রিলেশনস' : 'Investor Relations' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
                <li class="mobile-nav-item">
                    <a href="{{ route('our_videos') }}" class="mobile-nav-link {{ Route::is('our_videos') ? 'active' : '' }}">
                        <span><i class="fa fa-play-circle text-danger me-2"></i>{{ $isBn ? 'আমাদের ভিডিও' : 'Our Videos' }}</span><i class="fa fa-angle-right"></i>
                    </a>
                </li>
            </ul>

            <div class="mobile-drawer-contact mt-4 pt-3 border-top">
                <div class="small text-muted mb-2 fw-bold">{{ $isBn ? 'জরুরী হেল্পলাইন:' : 'Helpline:' }}</div>
                @if(setting('phone1'))
                    <a href="tel:{{ setting('phone1') }}" class="d-block text-dark mb-2 small text-decoration-none">
                        <i class="fa fa-phone text-warning me-2"></i> {{ setting('phone1') }}
                    </a>
                @endif
                @if(setting('email1'))
                    <a href="mailto:{{ setting('email1') }}" class="d-block text-dark small text-decoration-none" style="word-break: break-all;">
                        <i class="fa fa-envelope text-warning me-2"></i> {{ setting('email1') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
    @endif

    @yield("content")

    @if(!Route::is('/'))
    <!-- Unified Modern Colorful Footer Matching Homepage -->
    <footer class="react-main-footer-modern">
        <div class="footer-top-accent-line"></div>

        <div class="footer-main-grid-wrap py-5">
            <div class="container">
                <div class="row g-4">
                    <!-- Col 1: Brand & About -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="footer-modern-col pe-lg-2">
                            <a href="{{ route('/') }}" class="footer-brand-logo-modern d-inline-block mb-3">
                                <img src="{{ asset('upload/images/backend/logo') }}/{{ setting('logo') }}" alt="{{ setting('title') }}" />
                            </a>
                            <p class="footer-brand-bio">
                                {{ setting('footer_about') ?: (setting('about_us_text') ?: ($isBn 
                                    ? 'ই-কৃষি সেবা – দেশের কৃষক, খামারি, উদ্যোক্তা ও সাধারণ পরিবারের জন্য সাশ্রয়ী মূল্যে পুষ্টিকর খাদ্যপণ্য ও আধুনিক কৃষিপণ্য সরবরাহের বিশ্বস্ত ডিজিটাল প্ল্যাটফর্ম।'
                                    : 'ekrishisheba - Your trusted agro investment, real-time commodity trading, and essential grocery distribution digital platform.'
                                )) }}
                            </p>
                        </div>
                    </div>

                    <!-- Col 2: Services & Market -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="footer-modern-col">
                            <h4 class="footer-modern-title">
                                <span>{{ $isBn ? 'সেবাসমূহ' : 'Our Services' }}</span>
                            </h4>
                            <ul class="footer-modern-links">
                                <li>
                                    <a href="{{ route('/') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'হোম পেজ' : 'Home' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('shop.index') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'মাসিক বাজার শপ' : 'Monthly Bazaar' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('gallery') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'কৃষি গ্যালারি' : 'Gallery' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('our_videos') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'ভিডিও ও টিউটোরিয়াল' : 'Our Videos' }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Col 3: Business Ecosystem -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="footer-modern-col">
                            <h4 class="footer-modern-title">
                                <span>{{ $isBn ? 'বিজনেস' : 'Business' }}</span>
                            </h4>
                            <ul class="footer-modern-links">
                                <li>
                                    <a href="{{ route('business.investor') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'ইনভেস্টর' : 'Investor' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('business.wholesale') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'হোলসেল' : 'Wholesale' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('business.franchise') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'ফ্র্যাঞ্চাইজি' : 'Franchise' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('business.umrah_haj') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'উমরাহ/হজ' : 'Umrah Haj' }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Col 4: Info & Policies -->
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="footer-modern-col">
                            <h4 class="footer-modern-title">
                                <span>{{ $isBn ? 'তথ্য ও পলিসি' : 'Info & Policies' }}</span>
                            </h4>
                            <ul class="footer-modern-links">
                                <li>
                                    <a href="{{ route('about') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'আমাদের সম্পর্কে' : 'About Us' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('business.outlets') }}">
                                        <i class="fa fa-angle-right"></i> <strong class="text-warning">{{ $isBn ? 'আমাদের আউটলেট' : 'Our Outlets' }}</strong>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('privacy') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'প্রাইভেসি পলিসি' : 'Privacy Policy' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('terms') }}">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'শর্তাবলী ও নিয়মাবলী' : 'Terms & Conditions' }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('corporate.support.pdf') }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa fa-angle-right"></i> {{ $isBn ? 'অ্যাবাউট কর্পোরেট সাপোর্ট' : 'About Corporate Support' }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Col 5: Contact & Connect -->
                    <div class="col-12 col-md-8 col-lg-3">
                        <div class="footer-modern-col">
                            <h4 class="footer-modern-title">
                                <span>{{ $isBn ? 'যোগাযোগ ও সোশ্যাল মিডিয়া' : 'Contact & Connect' }}</span>
                            </h4>
                            <ul class="footer-contact-modern-list mb-3">
                                <li>
                                    <i class="fa fa-map-marker text-warning mt-1"></i>
                                    <span>{{ setting('address1') ?: 'Plot #45, Probal Tower, Ring Road, Mohammadpur, Dhaka- 1207' }}</span>
                                </li>
                                <li>
                                    <i class="fa fa-phone text-success mt-1"></i>
                                    <a href="tel:{{ setting('phone1') ?: '+880183256897' }}">{{ setting('phone1') ?: '+880183256897' }}</a>
                                </li>
                                <li>
                                    <i class="fa fa-envelope text-info mt-1"></i>
                                    <a href="mailto:{{ setting('email1') ?: 'ekrishisheba@gmail.com' }}">{{ setting('email1') ?: 'ekrishisheba@gmail.com' }}</a>
                                </li>
                            </ul>

                            <!-- Social Links with Colorful 3D Gradient Buttons -->
                            <div class="footer-social-modern-wrap">
                                <div class="footer-social-modern-title">
                                    {{ $isBn ? 'যুক্ত থাকুন আমাদের সাথে:' : 'Follow Us:' }}
                                </div>
                                <div class="footer-social-modern-icons d-flex align-items-center flex-wrap gap-2">
                                    @if(setting('facbook_link'))
                                        <a href="{{ setting('facbook_link') }}" target="_blank" rel="noopener noreferrer" class="modern-social-btn fb" title="Facebook">
                                            <i class="fa fa-facebook"></i>
                                        </a>
                                    @endif
                                    @if(setting('youtube_link'))
                                        <a href="{{ setting('youtube_link') }}" target="_blank" rel="noopener noreferrer" class="modern-social-btn yt" title="YouTube">
                                            <i class="fa fa-youtube-play"></i>
                                        </a>
                                    @endif
                                    @if(setting('linkedin_link'))
                                        <a href="{{ setting('linkedin_link') }}" target="_blank" rel="noopener noreferrer" class="modern-social-btn in" title="LinkedIn">
                                            <i class="fa fa-linkedin"></i>
                                        </a>
                                    @endif
                                    @if(setting('instagram_link'))
                                        <a href="{{ setting('instagram_link') }}" target="_blank" rel="noopener noreferrer" class="modern-social-btn ig" title="Instagram">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    @endif
                                    @if(setting('twitter_link'))
                                        <a href="{{ setting('twitter_link') }}" target="_blank" rel="noopener noreferrer" class="modern-social-btn tw" title="Twitter / X">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Accepted Payment Methods & Full SSL Security Banner -->
        <div class="footer-payment-security-ribbon py-2 text-center" style="background: rgba(0,0,0,0.25); border-top: 1px solid rgba(255,255,255,0.06);">
            <div class="container text-center">
                @php
                    $sslLogo = setting('ssl_payment_logo');
                    $sslImgUrl = $sslLogo ? asset('upload/images/backend/logo/' . $sslLogo) : 'https://securepay.sslcommerz.com/public/image/SSLCommerz-Pay-With-logo-All-Size-01.png';
                @endphp
                <img src="{{ $sslImgUrl }}" alt="SSLCommerz Verified Payment Gateways" class="img-fluid" style="max-height: 70px; width: auto; max-width: 100%; object-fit: contain;">
            </div>
        </div>

        <!-- 5. Bottom Copyright & Credits Strip -->
        <div class="footer-bottom-bar-modern py-3">
            <div class="container">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 text-center text-md-start">
                    <div class="footer-copyright-text">
                        {{ setting('footer_copyright', '© '.date('Y').' ekrishisheba. All Rights Reserved.') }}
                    </div>
                    <div class="footer-legal-quick-links d-none d-md-flex align-items-center gap-3 font-size-12">
                        <a href="{{ route('privacy') }}">{{ $isBn ? 'গোপনীয়তা' : 'Privacy' }}</a>
                        <span class="text-muted">•</span>
                        <a href="{{ route('terms') }}">{{ $isBn ? 'শর্তাবলী' : 'Terms' }}</a>
                        <span class="text-muted">•</span>
                        <a href="{{ route('about') }}">{{ $isBn ? 'পরিচিতি' : 'About' }}</a>
                    </div>
                    <div class="footer-developer-credit">
                        {{ $isBn ? 'কারিগরি সহায়তায়:' : 'Developed by:' }}
                        @if(setting('footer_developed_by_url'))
                            <a href="{{ setting('footer_developed_by_url') }}" target="_blank" rel="noreferrer" class="dev-brand-link">
                                {{ setting('footer_developed_by', 'ekrishisheba') }}
                            </a>
                        @else
                            <span class="dev-brand-link">{{ setting('footer_developed_by', 'ekrishisheba') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Scroll to Top -->
        <button type="button" class="scroll-to-top-btn-modern" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Scroll to top" title="উপরে যান">
            <i class="fa fa-arrow-up"></i>
        </button>
    </footer>
    @endif


    <!-- JQuery v1.12.4 -->
    <script src="{{ asset('frontend/assets') }}/js/jquery-1.12.4.min.js"></script>

    <!-- Library - Js -->
    <script src="{{ asset('frontend/assets') }}/js/popper.min.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/lib.js"></script>
    <script src="{{ asset('frontend/assets') }}/js/jquery.flagstrap.min.js"></script>

    <!-- REVOLUTION JS FILES -->
    <script type="text/javascript" src="{{ asset('frontend/assets') }}/revolution/js/jquery.themepunch.tools.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/jquery.themepunch.revolution.min.js"></script>

    <!-- SLIDER REVOLUTION 5.0 EXTENSIONS -->
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.actions.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.layeranimation.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.migration.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.navigation.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.slideanims.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('frontend/assets') }}/revolution/js/extensions/revolution.extension.video.min.js"></script>

    <!-- Library - Theme JS -->
    <script src="{{ asset('frontend/assets') }}/js/functions.js"></script>

    <!-- React Application Bundle -->
    <script src="{{ asset('js/app.js') }}"></script>

    @include('components.chat-widget')

    <!-- Preloader Auto-dismiss Script -->
    <script>
        (function () {
            function dismissSitePreloader() {
                var pl = document.getElementById('site-preloader');
                if (pl && !pl.classList.contains('loaded')) {
                    pl.classList.add('loaded');
                    setTimeout(function () {
                        if (pl && pl.parentNode) {
                            pl.style.display = 'none';
                        }
                    }, 500);
                }
            }
            if (document.readyState === 'complete') {
                setTimeout(dismissSitePreloader, 100);
            } else {
                window.addEventListener('load', function () {
                    setTimeout(dismissSitePreloader, 150);
                });
                // Fallback timeout so preloader never stays stuck
                setTimeout(dismissSitePreloader, 3000);
            }
        })();

        // Bilingual Language Switcher Function
        function switchSiteLang(lang) {
            try {
                localStorage.setItem('ekrishi_lang', lang);
                document.cookie = 'ekrishi_lang=' + encodeURIComponent(lang) + ';path=/;max-age=31536000';
            } catch (e) {}
            window.location.reload();
        }

        // Dark / Black Mode Theme Switcher Function
        function switchSiteTheme(theme) {
            try {
                localStorage.setItem('ekrishi_theme', theme);
                document.cookie = 'ekrishi_theme=' + encodeURIComponent(theme) + ';path=/;max-age=31536000';
            } catch (e) {}
            window.location.reload();
        }

        // Blade Pages Live Search Handler
        (function () {
            function bindBladeSearch(inputId, resultsId, clearId) {
                var input = document.getElementById(inputId);
                var results = document.getElementById(resultsId);
                var clear = clearId ? document.getElementById(clearId) : null;
                if (!input || !results) return;

                var timer = null;

                function doSearch(q) {
                    if (!q || q.trim().length === 0) {
                        results.style.display = 'none';
                        results.innerHTML = '';
                        if (clear) clear.style.display = 'none';
                        return;
                    }
                    if (clear) clear.style.display = 'block';

                    if (timer) clearTimeout(timer);
                    timer = setTimeout(function () {
                        fetch('/api/live-search?q=' + encodeURIComponent(q.trim()))
                            .then(function (res) { return res.json(); })
                            .then(function (data) {
                                if (!data || data.total === 0) {
                                    results.innerHTML = '<div class="p-4 text-center text-muted"><p class="mb-0 small">No matching results for "' + q + '"</p></div>';
                                    results.style.display = 'block';
                                    return;
                                }
                                var html = '<div class="search-dropdown-body">';
                                if (data.stocks && data.stocks.length) {
                                    html += '<div class="search-group-section"><div class="search-group-title">Stocks & Products</div>';
                                    data.stocks.forEach(function (s) {
                                        html += '<a href="' + s.url + '" class="search-result-row text-decoration-none">';
                                        html += '<div class="result-thumb-box"><img src="' + s.image + '" alt="' + s.title + '" /></div>';
                                        html += '<div class="result-info-box flex-grow-1"><div class="result-title">' + s.title + '</div><div class="result-sub text-muted">' + s.subtitle + '</div></div>';
                                        if (s.price) html += '<div class="result-price-badge">' + s.price + '</div>';
                                        html += '</a>';
                                    });
                                    html += '</div>';
                                }
                                if (data.packages && data.packages.length) {
                                    html += '<div class="search-group-section"><div class="search-group-title">Packages</div>';
                                    data.packages.forEach(function (p) {
                                        html += '<a href="' + p.url + '" class="search-result-row text-decoration-none">';
                                        html += '<div class="result-thumb-box"><img src="' + p.image + '" alt="' + p.title + '" /></div>';
                                        html += '<div class="result-info-box flex-grow-1"><div class="result-title">' + p.title + '</div><div class="result-sub text-muted">' + p.subtitle + '</div></div>';
                                        html += '</a>';
                                    });
                                    html += '</div>';
                                }
                                if (data.cards && data.cards.length) {
                                    html += '<div class="search-group-section"><div class="search-group-title">Membership Cards</div>';
                                    data.cards.forEach(function (c) {
                                        html += '<a href="' + c.url + '" class="search-result-row text-decoration-none">';
                                        html += '<div class="result-thumb-box"><i class="fa fa-id-card text-muted"></i></div>';
                                        html += '<div class="result-info-box flex-grow-1"><div class="result-title">' + c.title + '</div><div class="result-sub text-muted">' + c.subtitle + '</div></div>';
                                        html += '</a>';
                                    });
                                    html += '</div>';
                                }
                                if (data.pages && data.pages.length) {
                                    html += '<div class="search-group-section"><div class="search-group-title">Pages & Links</div>';
                                    data.pages.forEach(function (pg) {
                                        html += '<a href="' + pg.url + '" class="search-result-row text-decoration-none">';
                                        html += '<div class="result-icon-circle"><i class="fa fa-link"></i></div>';
                                        html += '<div class="result-info-box flex-grow-1"><div class="result-title">' + pg.title + '</div><div class="result-sub text-muted">' + pg.subtitle + '</div></div>';
                                        html += '</a>';
                                    });
                                    html += '</div>';
                                }
                                html += '</div>';
                                results.innerHTML = html;
                                results.style.display = 'block';
                            })
                            .catch(function () {});
                    }, 250);
                }

                input.addEventListener('input', function () { doSearch(input.value); });
                input.addEventListener('focus', function () { if (input.value.trim().length > 0) doSearch(input.value); });

                if (clear) {
                    clear.addEventListener('click', function () {
                        input.value = '';
                        results.style.display = 'none';
                        clear.style.display = 'none';
                    });
                }
            }

            // Dynamic Typewriter Animation for Blade Search Inputs (Synchronized with App)
            (function initSearchTypewriter() {
                var isBn = {{ (app()->getLocale() === 'bn' || session('locale') === 'bn' || (isset($isBn) && $isBn)) ? 'true' : 'false' }};
                var phrases = isBn ? [
                    'সার্চ করুন স্টক, প্যাকেজ, পণ্য ও কার্ড...',
                    'মাসিক বাজার ও নিত্যপ্রয়োজনীয় সুপারশপ অফার খুঁজুন...',
                    'কৃষি প্যাকেজ, স্টোর ও স্পেশাল ডিসকাউন্ট খুঁজুন...',
                    'লাইভ স্টক মার্কেট রেট ও বাজারদর যাচাই করুন...',
                    'জমি, প্লট, ফ্ল্যাট ও প্রোপার্টি লিস্ট খুঁজুন...',
                    'মেম্বারশিপ কার্ড ও বিশেষ ক্যাশব্যাক অফার খুঁজুন...'
                ] : [
                    'Search stocks, packages, products & cards...',
                    'Search monthly bazar & daily supermarket items...',
                    'Search agri packages, store items & cart deals...',
                    'Search live stock market & commodity rates...',
                    'Search land, plots, flats & properties...',
                    'Search membership cards & exclusive bonus...'
                ];

                var pIdx = 0, cIdx = 0, isDeleting = false;

                function stepTypewriter() {
                    var deskInp = document.getElementById('bladeSearchInput');
                    var mobInp = document.getElementById('bladeMobileSearchInput');
                    var current = phrases[pIdx % phrases.length];
                    var text = isDeleting ? current.substring(0, cIdx - 1) : current.substring(0, cIdx + 1);
                    if (isDeleting) cIdx--; else cIdx++;

                    if (deskInp && document.activeElement !== deskInp && !deskInp.value) {
                        deskInp.setAttribute('placeholder', text);
                    }
                    if (mobInp && document.activeElement !== mobInp && !mobInp.value) {
                        mobInp.setAttribute('placeholder', text);
                    }

                    var delay = isDeleting ? 35 : 75;
                    if (!isDeleting && cIdx === current.length) {
                        delay = 2200;
                        isDeleting = true;
                    } else if (isDeleting && cIdx === 0) {
                        isDeleting = false;
                        pIdx++;
                        delay = 400;
                    }
                    setTimeout(stepTypewriter, delay);
                }

                document.addEventListener('DOMContentLoaded', function () {
                    setTimeout(stepTypewriter, 600);
                });
            })();

            document.addEventListener('DOMContentLoaded', function () {
                bindBladeSearch('bladeSearchInput', 'bladeSearchResults', 'bladeSearchClear');
                bindBladeSearch('bladeMobileSearchInput', 'bladeMobileSearchResults', null);

                document.addEventListener('click', function (e) {
                    var deskWrap = document.getElementById('bladeSearchWrap');
                    var deskRes = document.getElementById('bladeSearchResults');
                    if (deskRes && deskWrap && !deskWrap.contains(e.target)) {
                        deskRes.style.display = 'none';
                    }
                    var mobWrap = document.getElementById('bladeMobileSearchWrap');
                    var mobRes = document.getElementById('bladeMobileSearchResults');
                    if (mobRes && mobWrap && !mobWrap.contains(e.target)) {
                        mobRes.style.display = 'none';
                    }
                });
                // Global Auth Dropdown Toggle for Blade Layout
                window.toggleBladeAuthDropdown = function (id) {
                    var menu = document.getElementById(id);
                    var otherId = (id === 'bladeLoginMenu') ? 'bladeRegisterMenu' : 'bladeLoginMenu';
                    var otherMenu = document.getElementById(otherId);
                    if (otherMenu) otherMenu.style.display = 'none';
                    if (menu) {
                        menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
                    }
                };

                document.addEventListener('click', function (e) {
                    if (!e.target.closest('.auth-dropdown-wrapper')) {
                        var lm = document.getElementById('bladeLoginMenu');
                        var rm = document.getElementById('bladeRegisterMenu');
                        if (lm) lm.style.display = 'none';
                        if (rm) rm.style.display = 'none';
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        var lm = document.getElementById('bladeLoginMenu');
                        var rm = document.getElementById('bladeRegisterMenu');
                        if (lm) lm.style.display = 'none';
                        if (rm) rm.style.display = 'none';
                    }
                });

                // Sticky Navbar Scroll Elevation
                window.addEventListener('scroll', function () {
                    var hdr = document.getElementById('bladeMainHeader');
                    if (hdr) {
                        if (window.scrollY > 25) {
                            hdr.classList.add('header-scrolled', 'shadow-lg');
                        } else {
                            hdr.classList.remove('header-scrolled', 'shadow-lg');
                        }
                    }
                }, { passive: true });
            });
        })();
    </script>

</body>

</html>
