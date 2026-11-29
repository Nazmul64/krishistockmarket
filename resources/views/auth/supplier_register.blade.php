@extends('layouts.auth.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* Start Global Component */
:root {
  --main-Color: #1e2a3a;
  --sec-Color: #2d3e50;
  --third-Color: #ffa500;
  --fourth-Color: #ff8c00;
  --fiveth-Color: #4a5f7f;
  --sixth-Color: rgba(255, 255, 255, 0.1);
  --rgba-Color: rgba(30, 42, 58, 0.95);
  --box-shadow-1: 0 0 20px rgba(255, 165, 0, 0.85);
  --box-shadow-2: rgba(0, 0, 0, 0.5);
  --white-Color: #fff;
  --black-Color: #000;
}

html, body {
  font-family: 'Hind Siliguri', 'Plus Jakarta Sans', Arial, Helvetica, sans-serif !important;
  background: linear-gradient(
    135deg,
    var(--main-Color) 0%,
    var(--sec-Color) 100%
  ) !important;
  background-color: var(--main-Color) !important;
  background-image: none !important;
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  min-height: 100vh !important;
  width: 100vw !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow-x: hidden !important;
  direction: ltr !important;
}

.animated-login-wrapper {
  min-height: 100vh;
  width: 100vw;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 30px 10px;
  box-sizing: border-box;
  position: relative;
  background: linear-gradient(
    135deg,
    var(--main-Color) 0%,
    var(--sec-Color) 100%
  ) !important;
  direction: ltr !important;
}

/* Stage holding both the 360-degree circle and the register card */
.portal-login-stage {
  position: relative;
  width: 860px;
  height: 860px;
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 0 auto;
}

/* 360-degree Rotating Halo Equalizer Ring */
.portal-login-stage .circle-container {
  position: absolute;
  top: 0;
  left: 0;
  width: 860px;
  height: 860px;
  animation: rotate 24s linear infinite;
  pointer-events: none;
  z-index: 2;
}

.portal-login-stage .circle-container .bar {
  position: absolute;
  width: 8px;
  height: 35px;
  background-color: var(--fiveth-Color);
  border-radius: 4px;
  top: 0;
  left: 50%;
  margin-left: -4px;
  transform-origin: center 430px;
  transition: background 0.3s ease, box-shadow 0.3s ease;
}

.portal-login-stage .circle-container .bar.active {
  background: linear-gradient(
    180deg,
    var(--third-Color),
    var(--fourth-Color)
  ) !important;
  box-shadow: var(--box-shadow-1) !important;
}

/* Center Register Card */
.portal-login-stage .login-box {
  position: relative;
  z-index: 10;
  background: var(--rgba-Color);
  padding: 32px 36px 26px;
  border-radius: 22px;
  box-shadow: 0 20px 60px var(--box-shadow-2);
  width: 580px;
  max-width: 92vw;
  box-sizing: border-box;
  border: 1px solid rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  text-align: left;
}

/* Brand Logo */
.portal-login-stage .logo-wrap {
  text-align: center;
  margin-bottom: 10px;
}

.portal-login-stage .logo-wrap img {
  height: 42px;
  max-height: 46px;
  width: auto;
  max-width: 200px;
  object-fit: contain;
  background: transparent !important;
  filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.4));
}

/* Title & Subtitle */
.portal-login-stage .login-box .title {
  text-align: center;
  color: var(--third-Color);
  margin-bottom: 4px;
  font-size: 24px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1.5px;
}

.portal-login-stage .portal-subtitle {
  text-align: center;
  color: rgba(255, 255, 255, 0.78);
  font-size: 13px;
  margin-bottom: 18px;
  letter-spacing: 0.2px;
}

/* Alerts */
.portal-login-stage .login-alert {
  padding: 10px 14px;
  border-radius: 12px;
  font-size: 13px;
  font-weight: 500;
  margin-bottom: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
  line-height: 1.4;
  text-transform: none;
}

.portal-login-stage .login-alert.error {
  background: rgba(239, 68, 68, 0.16);
  border: 1px solid rgba(239, 68, 68, 0.4);
  color: #fca5a5;
}

.portal-login-stage .login-alert.success {
  background: rgba(16, 185, 129, 0.16);
  border: 1px solid rgba(16, 185, 129, 0.4);
  color: #6ee7b7;
}

/* 2-Column Responsive Form Grid */
.supplier-form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  column-gap: 14px;
  row-gap: 2px;
}

.supplier-form-grid .full-span {
  grid-column: 1 / -1;
}

/* Form Style */
.portal-login-stage .input-group-custom {
  margin-bottom: 12px;
  width: 100%;
}

.portal-login-stage .field-label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.85);
  margin-bottom: 5px;
  text-align: left;
}

.portal-login-stage .field-label .required-star {
  color: #f87171;
  font-weight: bold;
}

.portal-login-stage .input-inner-wrap {
  position: relative;
  width: 100%;
}

.portal-login-stage .input-inner-wrap input {
  width: 100%;
  padding: 10px 42px 10px 16px;
  background: var(--sixth-Color);
  border: 1px solid var(--sixth-Color);
  border-radius: 20px;
  color: var(--white-Color);
  caret-color: var(--fourth-Color);
  font-size: 13.5px;
  outline: none;
  transition: all 0.3s ease;
  box-sizing: border-box;
  font-family: inherit;
}

.portal-login-stage .input-inner-wrap input:focus {
  border-color: var(--third-Color);
  box-shadow: 0 0 15px rgba(255, 165, 0, 0.3);
  background: rgba(255, 255, 255, 0.14);
}

.portal-login-stage .input-inner-wrap input::placeholder {
  color: rgba(255, 255, 255, 0.45);
  font-size: 12.5px;
}

.portal-login-stage .input-inner-wrap .input-icon {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: rgba(255, 255, 255, 0.5);
  font-size: 14px;
  pointer-events: none;
}

/* Clickable Eye Button for Password */
.portal-login-stage .input-inner-wrap .input-icon-btn {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background: transparent;
  border: none;
  color: rgba(255, 255, 255, 0.55);
  font-size: 14px;
  cursor: pointer;
  padding: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: color 0.2s ease, transform 0.2s ease;
  z-index: 5;
  outline: none;
}

.portal-login-stage .input-inner-wrap .input-icon-btn:hover {
  color: var(--third-Color);
  transform: translateY(-50%) scale(1.15);
}

.portal-login-stage .field-error-text {
  color: #fca5a5;
  font-size: 11px;
  margin-top: 4px;
  margin-bottom: 6px;
  padding-left: 12px;
  text-align: left;
  display: flex;
  align-items: center;
  gap: 5px;
}

.portal-login-stage .login-btn {
  width: 100%;
  padding: 12px;
  background: linear-gradient(
    90deg,
    var(--third-Color),
    var(--fourth-Color)
  );
  border: none;
  border-radius: 25px;
  color: var(--white-Color);
  font-size: 15px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
  box-shadow: 0 6px 20px rgba(255, 140, 0, 0.35);
  margin-top: 8px;
}

.portal-login-stage .login-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px var(--box-shadow-2);
}

.portal-login-stage .login-btn::before {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0px;
  height: 0px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.3);
  transform: translate(-50%, -50%);
  transition: width 0.6s ease, height 0.6s ease;
}

.portal-login-stage .login-btn:active::before {
  width: 300px;
  height: 300px;
}

.portal-login-stage .register-footer {
  text-align: center;
  margin-top: 16px;
  font-size: 13px;
  color: rgba(255, 255, 255, 0.7);
}

.portal-login-stage .register-footer a {
  color: var(--third-Color);
  font-weight: 700;
  text-decoration: none;
  margin-left: 5px;
  transition: color 0.2s ease;
}

.portal-login-stage .register-footer a:hover {
  color: var(--fourth-Color);
  text-decoration: underline;
}

/* Animations */
@keyframes rotate {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Responsive Scaling for smaller screens */
@media (max-width: 890px) {
  .animated-login-wrapper {
    padding: 20px 10px;
    align-items: flex-start;
  }
  .portal-login-stage {
    transform: scale(calc(100vw / 900));
    transform-origin: top center;
    margin-top: 10px;
    margin-bottom: 25px;
  }
}

@media (max-width: 600px) {
  .portal-login-stage {
    transform: none !important;
    width: 100% !important;
    height: auto !important;
    margin: 0 !important;
  }
  .portal-login-stage .circle-container {
    display: none;
  }
  .portal-login-stage .login-box {
    width: 100% !important;
    max-width: 100% !important;
    padding: 24px 18px 20px !important;
  }
  .supplier-form-grid {
    grid-template-columns: 1fr !important;
    gap: 0 !important;
  }
}

@media (max-height: 860px) and (min-width: 891px) {
  .portal-login-stage {
    transform: scale(0.92);
    transform-origin: center center;
  }
}
</style>

<div class="animated-login-wrapper">
  <div class="portal-login-stage">
    <!-- Complete 360-degree Rotating Halo Equalizer Ring -->
    <div class="circle-container" id="circle-Container"></div>

    <!-- Center Register Card -->
    <div class="login-box">
      <!-- Brand Logo -->
      <div class="logo-wrap">
        <a href="{{ url('/') }}" title="e-Krishi Sheba">
          <img src="{{ asset('upload/images/backend/logo') }}/{{ setting('logo') }}" alt="ekrishisheba" onerror="this.onerror=null;this.src='{{ asset('upload/images/backend/logo/1794150124EkqIV.png') }}';">
        </a>
      </div>

      <!-- Title -->
      <h3 class="title">SUPPLIER REGISTRATION</h3>
      <div class="portal-subtitle">সাপ্লায়ার / সরবরাহকারী অ্যাকাউন্ট রেজিস্ট্রেশন</div>

      <!-- Alerts -->
      @if(session('error'))
        <div class="login-alert error">
          <i class="fa fa-exclamation-circle"></i>
          <span>{{ session('error') }}</span>
        </div>
      @endif
      @if(session('success'))
        <div class="login-alert success">
          <i class="fa fa-check-circle"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif
      @if($errors->any())
        <div class="login-alert error">
          <i class="fa fa-exclamation-circle"></i>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <!-- Registration Form -->
      <form id="supplier-register-Form" method="POST" action="{{ route('supplier.register.post') }}">
        @csrf

        <div class="supplier-form-grid">
          <!-- Company Name -->
          <div class="input-group-custom">
            <label class="field-label">প্রতিষ্ঠানের নাম <span class="required-star">*</span></label>
            <div class="input-inner-wrap">
              <input type="text" name="company_name" value="{{ old('company_name') }}" placeholder="যেমন: সততা ট্রেডার্স" required autofocus autocomplete="organization" />
              <span class="input-icon">
                <i class="fa fa-building"></i>
              </span>
            </div>
            @error('company_name')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- Contact Person Name -->
          <div class="input-group-custom">
            <label class="field-label">সাপ্লায়ার/প্রতিনিধির নাম <span class="required-star">*</span></label>
            <div class="input-inner-wrap">
              <input type="text" name="name" value="{{ old('name') }}" placeholder="আপনার পূর্ণ নাম লিখুন" required autocomplete="name" />
              <span class="input-icon">
                <i class="fa fa-user"></i>
              </span>
            </div>
            @error('name')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- Phone Number -->
          <div class="input-group-custom">
            <label class="field-label">মোবাইল নম্বর <span class="required-star">*</span></label>
            <div class="input-inner-wrap">
              <input type="text" name="phone" value="{{ old('phone') }}" placeholder="017XXXXXXXX" required autocomplete="tel" />
              <span class="input-icon">
                <i class="fa fa-phone"></i>
              </span>
            </div>
            @error('phone')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- Email Address -->
          <div class="input-group-custom">
            <label class="field-label">ইমেইল অ্যাড্রেস (ঐচ্ছিক)</label>
            <div class="input-inner-wrap">
              <input type="email" name="email" value="{{ old('email') }}" placeholder="example@email.com" autocomplete="email" />
              <span class="input-icon">
                <i class="fa fa-envelope"></i>
              </span>
            </div>
            @error('email')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- District & Thana -->
          <div class="input-group-custom">
            <label class="field-label">জেলা / থানা</label>
            <div class="input-inner-wrap">
              <input type="text" name="district_thana" value="{{ old('district_thana') }}" placeholder="যেমন: ঢাকা, ধানমন্ডি / নওগাঁ, সদর" />
              <span class="input-icon">
                <i class="fa fa-map-marker-alt"></i>
              </span>
            </div>
            @error('district_thana')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- Full Address -->
          <div class="input-group-custom">
            <label class="field-label">পূর্ণাঙ্গ ঠিকানা</label>
            <div class="input-inner-wrap">
              <input type="text" name="address" value="{{ old('address') }}" placeholder="প্রতিষ্ঠানের বিস্তারিত ঠিকানা লিখুন" />
              <span class="input-icon">
                <i class="fa fa-home"></i>
              </span>
            </div>
            @error('address')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- Password -->
          <div class="input-group-custom">
            <label class="field-label">পাসওয়ার্ড <span class="required-star">*</span></label>
            <div class="input-inner-wrap">
              <input type="password" name="password" id="supplierPassword" placeholder="কমপক্ষে ৬ অক্ষর" required autocomplete="new-password" />
              <button type="button" class="input-icon-btn toggle-password-visibility" id="toggleSupplierPasswordBtn" title="পাসওয়ার্ড দেখুন বা লুকান" aria-label="Toggle password visibility">
                <i class="fa fa-eye" id="toggleSupplierPasswordIcon"></i>
              </button>
            </div>
            @error('password')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>

          <!-- Confirm Password -->
          <div class="input-group-custom">
            <label class="field-label">পাসওয়ার্ড নিশ্চিত করুন <span class="required-star">*</span></label>
            <div class="input-inner-wrap">
              <input type="password" name="password_confirmation" id="supplierConfirmPassword" placeholder="পুনরায় পাসওয়ার্ড লিখুন" required autocomplete="new-password" />
              <button type="button" class="input-icon-btn toggle-password-visibility" id="toggleSupplierConfirmPasswordBtn" title="পাসওয়ার্ড দেখুন বা লুকান" aria-label="Toggle password confirmation visibility">
                <i class="fa fa-eye" id="toggleSupplierConfirmPasswordIcon"></i>
              </button>
            </div>
            @error('password_confirmation')
              <div class="field-error-text"><i class="fa fa-exclamation-triangle"></i> {{ $message }}</div>
            @enderror
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="login-btn">
          <i class="fa fa-check-circle me-1"></i> সাপ্লায়ার অ্যাকাউন্ট তৈরি করুন
        </button>

        <!-- Footer Links -->
        <div class="register-footer">
          ইতিমধ্যে অ্যাকাউন্ট আছে?
          <a href="{{ route('supplier.login') }}">লগইন করুন (Sign In)</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // 1. Generate Halo Equalizer Ring around the Stage (60 bars)
  const circleContainer = document.getElementById("circle-Container");
  if (circleContainer) {
    const numBars = 60;
    let activeBars = 0;

    for (let i = 0; i < numBars; i++) {
      const bar = document.createElement("div");
      bar.className = "bar";
      bar.style.transform = `rotate(${(360 / numBars) * i}deg)`;
      circleContainer.appendChild(bar);
    }

    function animateBars() {
      const bars = document.querySelectorAll(".circle-container .bar");
      if (!bars.length) return;
      setInterval(() => {
        bars[activeBars % numBars].classList.add("active");
        if (activeBars > 8) {
          bars[(activeBars - 8) % numBars].classList.remove("active");
        }
        activeBars++;
      }, 95);
    }
    animateBars();
  }

  // 2. Toggle Password Visibility for Password & Confirm Password
  function bindPasswordToggle(btnId, inputId, iconId) {
    const btn = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!btn || !input || !icon) return;

    btn.addEventListener("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
        btn.title = "পাসওয়ার্ড লুকান";
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
        btn.title = "পাসওয়ার্ড দেখুন";
      }
      input.focus();
    });
  }

  bindPasswordToggle("toggleSupplierPasswordBtn", "supplierPassword", "toggleSupplierPasswordIcon");
  bindPasswordToggle("toggleSupplierConfirmPasswordBtn", "supplierConfirmPassword", "toggleSupplierConfirmPasswordIcon");
});
</script>

@endsection
