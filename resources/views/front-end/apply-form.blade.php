@extends('front-end.layout.main')
@section('styles')
    <style>
      html,
      body,
      .main-page {
        background-color: #FAF7F0 !important;
      }

      .v3-header {
        border-bottom: none !important;
      }

      /* Banner */
      .banner-sec-new {
        position: relative;
        min-height: 310px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 56px 16px;
        text-align: center;
        background-color: #354D40;
        background-image: url("{{ asset('assets/images/SBAs3.jpg') }}");
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        border-bottom: 3px solid #E1B1BA;
      }

      .banner-sec-new:after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(22, 34, 27, 0.66) 0%, rgba(22, 34, 27, 0.78) 100%);
      }

      .banner-sec-new .container {
        position: relative;
        z-index: 1;
        max-width: 820px;
      }

      .v3-apply-eyebrow {
        display: inline-block;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #DCE7E0;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
      }

      .banner-heading {
        font-family: 'Marcellus', Georgia, serif;
        color: #FFFFFF !important;
        font-size: 40px;
        font-weight: 400;
        margin: 0 0 14px;
        line-height: 1.18;
      }

      p.banner-text {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        color: #EAEFE9;
        margin: 0 0 6px;
        font-size: 15.5px;
        line-height: 1.6;
      }

      p.banner-text:last-child {
        margin-bottom: 0;
      }

      /* Form Section */
      .form-mm {
        background: #FAF7F0;
        color: #303632;
        padding: 48px 0 72px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
      }

      .form-mm .container {
        max-width: 800px !important;
      }

      .form-mm .header {
        text-align: center;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 20px 26px;
        margin-bottom: 22px;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
      }

      .form-mm .header a {
        color: #506B5B;
        font-weight: 600;
      }

      p.eligibility-reqirements {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-family: 'Marcellus', Georgia, serif;
        font-size: 21px;
        color: #1F4A37;
        margin: 0 0 12px;
      }

      p.eligibility-reqirements svg {
        color: #506B5B;
        flex-shrink: 0;
      }

      .v3-eligibility-list {
        list-style: none;
        padding: 0;
        margin: 0 0 10px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px 14px;
        color: #303632;
        font-size: 14.5px;
      }

      .v3-eligibility-list li {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        padding: 9px 15px;
        font-weight: 500;
      }

      .v3-eligibility-list li::before {
        content: "✓";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #E9F2EC;
        color: #354D40;
        font-size: 11px;
        font-weight: 700;
        flex-shrink: 0;
      }

      .required_feild {
        font-size: 12.5px;
        line-height: normal;
        margin: 6px 0 0;
        color: #6B736E;
      }

      .required_feild span {
        color: #C93B2B;
        font-weight: 700;
      }

      .form-divider {
        width: 100%;
        height: 1px;
        background: #ECE7DC;
        margin: 22px 0;
      }

      .form-mm #ambassadorForm {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        padding: 36px 40px;
        border-radius: 16px;
        box-shadow: 0 14px 36px rgba(20, 26, 22, 0.06);
      }

      .section-title-inline {
        display: block;
        font-family: 'Marcellus', Georgia, serif;
        color: #1F4A37 !important;
        font-size: 21px !important;
        font-weight: 400 !important;
        margin: 0 0 14px 0 !important;
        padding-bottom: 8px;
        border-bottom: 2px solid #E9F2EC;
      }

      .form-mm .form-section {
        margin-bottom: 6px;
      }

      .form-mm .form-section label {
        display: block;
        font-weight: 600;
        color: #1F2421;
        margin-bottom: 7px;
        font-size: 14px;
        margin-top: 10px;
      }

      .form-mm .form-section input[type="text"],
      .form-mm .form-section input[type="email"],
      .form-mm .form-section input[type="date"],
      .form-mm .form-section textarea {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 14.5px;
        box-sizing: border-box;
        margin-bottom: 6px;
        height: 44px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #FFFFFF;
        border: 1px solid #C8D2CB;
        border-radius: 8px;
        color: #1F2421;
        width: 100%;
        padding: 10px 14px;
        line-height: 22px;
      }

      .form-mm .form-section input[readonly] {
        background-color: #FAF7F0;
        color: #49524D;
      }

      .form-mm .form-section textarea {
        height: 110px;
        min-height: 110px;
        resize: vertical;
      }

      .form-mm .form-section input:focus,
      .form-mm .form-section textarea:focus {
        border-color: #506B5B;
        box-shadow: 0 0 0 3px rgba(80, 107, 91, 0.14);
        outline: none;
      }

      .form-mm .required {
        color: #C93B2B;
      }

      /* Specialty Checkboxes */
      .form-mm .checkbox-card {
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        padding: 16px 18px;
        background-color: #FAF7F0;
        margin-top: 4px;
      }

      .form-mm .checkbox-list {
        margin: 0;
        padding-left: 0;
        list-style: none;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 20px;
      }

      .form-mm .checkbox-list li {
        margin: 0;
      }

      .form-mm .checkbox-list li:last-child {
        grid-column: 1 / -1;
        margin-top: 2px;
      }

      .form-mm .checkbox-list label {
        display: flex;
        align-items: flex-start;
        flex-wrap: nowrap;
        gap: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.45;
        color: #303632;
        margin: 0;
      }

      .form-mm .checkbox-list li:last-child label {
        align-items: center;
        flex-wrap: wrap;
      }

      .form-mm .checkbox-list input[type="checkbox"],
      .form-mm #confirmation,
      .form-mm #confirmation_age {
        margin: 2px 0 0 0;
        accent-color: #506B5B;
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        cursor: pointer;
      }

      .form-mm .checkbox-list li:last-child input[type="checkbox"] {
        margin-top: 0;
      }

      .v3-confirm-label {
        display: flex !important;
        align-items: flex-start;
        gap: 10px;
        font-weight: 500 !important;
        line-height: 1.55;
        margin: 10px 0 !important;
        cursor: pointer;
      }

      .v3-confirm-label input[type="checkbox"] {
        margin-top: 3px !important;
      }

      .form-mm .checkbox-list input[type="text"] {
        width: 240px;
        max-width: 100%;
        height: 38px;
        font-size: 14px;
        border: 1px solid #C8D2CB;
        border-radius: 8px;
        padding: 6px 12px;
        background: #FFFFFF;
        color: #1F2421;
        margin-bottom: 0;
      }

      p.declaration {
        font-size: 14.5px;
        line-height: 1.65;
        color: #5E6862;
        background: #FAF7F0;
        border-left: 3px solid #506B5B;
        padding: 12px 16px;
        border-radius: 8px;
        margin: 12px 0 18px;
      }

      /* Signature Pad */
      .form-mm .signature-pad {
        margin-bottom: 10px;
        border: 1.5px dashed #C8D2CB;
        border-radius: 10px;
        background-color: #FFFFFF;
        overflow: hidden;
        transition: border-color 0.2s ease;
      }

      .form-mm .signature-pad:hover {
        border-color: #506B5B;
      }

      #signatureCanvas {
        width: 100%;
        height: 170px;
        display: block;
        border: 0 !important;
        cursor: crosshair;
      }

      button#clearSignature {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 14px !important;
        border: 1px solid #C8D2CB !important;
        border-radius: 6px !important;
        height: auto !important;
        width: auto !important;
        background: #FAF7F0 !important;
        color: #354D40 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease;
      }

      button#clearSignature:hover {
        background: #FBEDF1 !important;
        border-color: #E1B1BA !important;
      }

      /* Action Buttons */
      .form-mm .button-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-top: 22px;
      }

      .form-mm .button-container button {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15px;
        font-weight: 600;
        flex: 1 1 auto;
        height: 48px;
        border-radius: 8px;
        padding: 10px 24px;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        background-color: #506B5B;
        border: 1px solid #506B5B;
        color: #FFFFFF;
      }

      .form-mm .button-container button:hover:not(:disabled) {
        background-color: #354D40;
        border-color: #354D40;
      }

      .form-mm .button-container button:disabled {
        opacity: 0.75;
        cursor: not-allowed;
      }

      .form-mm .button-container .clear-btn {
        flex: 0 0 auto;
        min-width: 155px;
        background-color: #FFFFFF;
        color: #5E6862;
        border: 1px solid #C8D2CB;
        font-weight: 500;
      }

      .form-mm .button-container .clear-btn:hover:not(:disabled) {
        background-color: #FAF7F0;
        border-color: #506B5B;
        color: #1F2421;
      }

      .form-mm .footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 16px 22px;
        margin-top: 20px;
        text-align: left;
      }

      .v3-security-left {
        display: flex;
        align-items: flex-start;
        gap: 12px;
      }

      .v3-security-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #E9F2EC;
        color: #354D40;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
      }

      .v3-security-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1F4A37;
        margin: 0 0 2px;
      }

      .v3-security-text {
        font-size: 13px;
        color: #5E6862;
        margin: 0;
        line-height: 1.5;
      }

      .v3-security-text a {
        color: #506B5B;
        text-decoration: underline;
        font-weight: 600;
      }

      .v3-report-link {
        flex-shrink: 0;
        font-size: 13px;
        font-weight: 600;
        color: #506B5B;
        border: 1px solid #C8D2CB;
        background: #FAF7F0;
        padding: 7px 14px;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
      }

      .v3-report-link:hover {
        border-color: #E1B1BA;
        background: #FBEDF1;
        color: #1F4A37;
      }

      .v3-apply-success-section {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px 0;
      }

      .v3-apply-success-wrap {
        max-width: 740px;
        margin: 0 auto;
        padding: 24px !important;
      }

      .v3-apply-success {
        background: #E9F2EC;
        border: 1px solid #B7D4C0;
        color: #1F4A37;
        border-radius: 12px;
        padding: 36px 32px;
        text-align: center;
      }

      .v3-apply-success-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #506B5B;
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        box-shadow: 0 8px 20px rgba(53, 77, 64, 0.22);
      }

      .v3-apply-success h2 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 27px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0 0 8px;
        line-height: 1.25;
      }

      .v3-apply-success-lead {
        font-size: 16px;
        font-weight: 600;
        color: #253B2F;
        margin: 0 0 14px;
      }

      .v3-apply-success-body {
        font-size: 15px;
        color: #303632;
        line-height: 1.65;
        margin: 0 0 10px;
      }

      .v3-apply-success-note {
        font-size: 14.5px;
        font-weight: 500;
        color: #354D40;
        margin: 0 0 22px;
      }

      .v3-apply-success-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
      }

      .v3-apply-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #506B5B;
        border: 1px solid #506B5B;
        color: #FFFFFF !important;
        border-radius: 8px;
        padding: 11px 24px;
        font-size: 14.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.2s ease, border-color 0.2s ease;
      }

      .v3-apply-btn-primary:hover {
        background: #354D40;
        border-color: #354D40;
        color: #FFFFFF !important;
      }

      .v3-apply-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #FFFFFF;
        border: 1px solid #506B5B;
        color: #1F4A37 !important;
        border-radius: 8px;
        padding: 11px 24px;
        font-size: 14.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.2s ease, border-color 0.2s ease;
      }

      .v3-apply-btn-secondary:hover {
        background: #FBEDF1;
        border-color: #E1B1BA;
        color: #1F4A37 !important;
      }

      .v3-apply-success-contact {
        font-size: 13.5px;
        color: #49524D;
        margin: 0;
        line-height: 1.5;
      }

      .v3-apply-success-contact a {
        color: #354D40;
        font-weight: 600;
        text-decoration: underline;
      }

      /* Tablet & Mobile */
      @media (max-width: 767px) {
        .banner-sec-new {
          padding: 48px 16px;
        }
        .banner-heading {
          font-size: 30px;
        }
        p.banner-text {
          font-size: 14.5px;
        }
        .form-mm {
          padding: 28px 0 48px;
        }
        .v3-apply-success-section {
          min-height: calc(100vh - 130px);
          padding: 24px 0;
        }
        .form-mm .header {
          padding: 22px 18px;
        }
        .form-mm #ambassadorForm {
          padding: 26px 20px;
          border-radius: 12px;
        }
        .form-mm .checkbox-list {
          grid-template-columns: 1fr;
        }
        .form-mm .button-container {
          flex-direction: column;
        }
        .form-mm .button-container button,
        .form-mm .button-container .clear-btn {
          width: 100%;
          min-width: 0;
        }
        .form-mm .footer {
          flex-direction: column;
          align-items: flex-start;
        }
      }
    </style>
    <!-- Signature Pad Library -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
@endsection
@section('content')
    @if (!Session::has('success'))
        <section class="banner-sec-new">
            <div class="container">
                <div class="div-wrap-head">
                    <span class="v3-apply-eyebrow">Shadows Pro Circle Application</span>
                    <h1 class="banner-heading">Apply to Join the Shadows Pro Circle</h1>
                    <p class="banner-text">We're proud to work alongside talented photographers across Australia - and you can be one of them.</p>
                    <p class="banner-text">Our Pro Circle is a selected group of creatives who value quality, and love seeing their work come to life in print.</p>
                    <p class="banner-text">Selected photographers receive exclusive discounts, features across our blog and social media, and more.</p>
                </div>
            </div>
        </section>
    @endif

    @if (Session::has('success'))
        <section class="form-mm v3-apply-success-section">
            <div class="container">
                <div class="header v3-apply-success-wrap">
                    <div class="v3-apply-success" role="status">
                        <div class="v3-apply-success-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        <h2>Thank You for Applying!</h2>
                        <p class="v3-apply-success-lead">Your application has been successfully received.</p>
                        <p class="v3-apply-success-body">Our team will review your details and get back to you within 7–10 days.</p>
                        <p class="v3-apply-success-note">We appreciate your interest in joining the Shadows Pro Circle!</p>
                        <div class="v3-apply-success-actions">
                            <a href="{{ url('shop') }}" class="v3-apply-btn-primary">Continue Shopping</a>
                            <a href="{{ url('/') }}" class="v3-apply-btn-secondary">Back to Home</a>
                        </div>
                        <p class="v3-apply-success-contact">
                            Have questions? Contact our team at <a href="mailto:shadowsphotoprinting@outlook.com">shadowsphotoprinting@outlook.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="form-mm">
            <div class="container">
                <div class="header">
                    <p class="eligibility-reqirements">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        <strong>Eligibility Requirements</strong>
                    </p>
                    <ul class="v3-eligibility-list">
                        <li>You must be 18 years or older</li>
                        <li>You must reside in Australia</li>
                    </ul>
                    <p class="required_feild"><span>*</span> Indicates a required field</p>
                </div>

                <form action="{{ route('apply-form.post') }}" method='post' id="ambassadorForm"
                    onsubmit="return validateForm(event)">
                    @csrf

                    <div class="form-section">
                        <label class="section-title-inline form-heading">Photographer Information</label>
                        <label for="name">First &amp; Last Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" placeholder="First & Last Name" required
                            value="{{ old('name') }}">
                    </div>

                    <div class="form-section">
                        <label for="location">Where are you located? <span class="required">*</span></label>
                        <input type="text" id="location" name="location" placeholder="Location" required
                            value="{{ old('location') }}">
                    </div>

                    <div class="form-section">
                        <label for="business">Does your photography business go by a different name?</label>
                        <input type="text" id="business" name="business" placeholder="Business Name"
                            value="{{ old('business') }}">
                    </div>

                    <div class="form-section">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="Email" required
                            value="{{ old('email') }}">
                        @error('email')
                            <div style="color: #C93B2B; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-section">
                        <label for="website">Website <span class="required">*</span></label>
                        <input type="text" id="website" name="website" placeholder="Example: yourwebsite.com"
                            required value="{{ old('website') }}">
                    </div>

                    <div class="form-section">
                        <label for="social">Social Media Handle <span class="required">*</span></label>
                        <input type="text" id="social" name="social" placeholder="Instagram, Facebook and/or TikTok - e.g. @yourhandle" required
                            value="{{ old('social') }}">
                        @error('social')
                            <div style="color: #C93B2B; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section">
                        <label class="section-title-inline">Photography Details</label>
                        <label>What is your photography specialty? (Tick all that apply) <span class="required">*</span></label>
                        <div class="checkbox-card">
                            <ul class="checkbox-list">
                                <li><label><input type="checkbox" name="specialty[]" value="wedding"
                                            {{ is_array(old('specialty')) && in_array('wedding', old('specialty')) ? 'checked' : '' }}>
                                        Wedding/Engagement/Couples</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="newborn"
                                            {{ is_array(old('specialty')) && in_array('newborn', old('specialty')) ? 'checked' : '' }}>
                                            Newborn, Maternity &amp; Family</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="grad"
                                            {{ is_array(old('specialty')) && in_array('grad', old('specialty')) ? 'checked' : '' }}>
                                            School Photography (Formals, Graduation Ceremonies)</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="landscape"
                                            {{ is_array(old('specialty')) && in_array('landscape', old('specialty')) ? 'checked' : '' }}>
                                        Landscape/Nature</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="portraits"
                                            {{ is_array(old('specialty')) && in_array('portraits', old('specialty')) ? 'checked' : '' }}>
                                        Portraits</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="pets"
                                            {{ is_array(old('specialty')) && in_array('pets', old('specialty')) ? 'checked' : '' }}>
                                        Pets</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="boudoir"
                                            {{ is_array(old('specialty')) && in_array('boudoir', old('specialty')) ? 'checked' : '' }}>
                                        Boudoir</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="sports"
                                            {{ is_array(old('specialty')) && in_array('sports', old('specialty')) ? 'checked' : '' }}>
                                        Sports</label></li>
                                <li><label><input type="checkbox" name="specialty[]" value="lifestyle"
                                            {{ is_array(old('specialty')) && in_array('lifestyle', old('specialty')) ? 'checked' : '' }}>
                                        Lifestyle/Fashion</label></li>
                                <li>
                                    <label>
                                        <input type="checkbox" name="specialty[]" value="other"
                                            {{ is_array(old('specialty')) && in_array('other', old('specialty')) ? 'checked' : '' }}>
                                        Other:
                                        <input type="text" name="otherSpecialty" placeholder="Specify"
                                            value="{{ old('otherSpecialty') }}">
                                    </label>
                                </li>
                            </ul>
                        </div>
                        @error('specialty')
                            <div style="color: #C93B2B; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section">
                        <label class="section-title-inline">Tell Us About You</label>
                        <label for="comments">Tell us a little about yourself, your photography, and why you'd love to be part of the Shadows Pro Circle.</label>
                        <textarea id="comments" name="comments" rows="3" placeholder="Share your story...">{{ old('comments') }}</textarea>
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section">
                        <label class="section-title-inline">Confirmation</label>
                        <label class="v3-confirm-label"><input type="checkbox" id="confirmation"
                                name="confirmation" value="confirmation" required> <span>By submitting this application, I confirm that all information provided is accurate. <span class="required">*</span></span></label>
                        <label class="v3-confirm-label"><input type="checkbox" id="confirmation_age" name="confirmation_age" value="yes"> <span>I confirm that I am 18 years or older and reside in Australia.</span></label>
                        <p class="declaration">I understand that if approved, I may receive rewards, exclusive offers, early access to promotions, and opportunities to be featured by Shadows Affordable Memories.</p>
                        <div class="form-section">
                            <label class="section-title-inline">Signature</label>
                            <label for="signatureCanvas">Digital Signature <span class="required">*</span></label>
                            <div class="signature-pad">
                                <canvas id="signatureCanvas" width="400" height="150"></canvas>
                            </div>
                            <button type="button" id="clearSignature">Clear Signature</button>
                            <input type="hidden" id="signatureData" name="signatureData" required>
                        </div>
                    </div>
                    @php
                        // Set timezone to Australia/Sydney (or another Australian timezone if needed)
                        date_default_timezone_set('Australia/Sydney');
                        $australiaDate = date('Y-m-d');
                    @endphp
                    <div class="form-section">
                        <label for="date">Date <span class="required">*</span></label>
                        <input type="date" id="date" name="date" required
                            value="{{ old('date', $australiaDate) }}" readonly>
                    </div>

                    <div class="form-divider"></div>

                    <div class="button-container">
                        <button type="submit" id="applySubmitBtn">Submit Application</button>
                        <button type="button" class="clear-btn"
                            onclick="document.getElementById('ambassadorForm').reset(); if (typeof signaturePad !== 'undefined') { signaturePad.clear(); document.getElementById('signatureData').value = ''; }">Reset Form</button>
                    </div>
                </form>
                <div class="footer">
                    <div class="v3-security-left">
                        <div class="v3-security-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        </div>
                        <div>
                            <p class="v3-security-title">Security Note</p>
                            <p class="v3-security-text">Please avoid submitting sensitive personal information. Created by <a href="{{url('/')}}">Shadows Affordable Memories</a>.</p>
                        </div>
                    </div>
                    <a href="{{ url('contact-us') }}" class="v3-report-link">Report Issues</a>
                </div>
            </div>
        </section>
    @endif

    <!-- V3 Validation Alert Modal -->
    <div class="modal fade" id="v3ApplyAlertModal" tabindex="-1" aria-hidden="true" style="z-index: 9999999;">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
            <div class="modal-content" style="border: 1px solid #E4DEC9; border-radius: 14px; overflow: hidden; background: #FAF7F0; box-shadow: 0 24px 60px rgba(20, 26, 22, 0.32); font-family: 'Figtree', 'DM Sans', sans-serif;">
                <div class="modal-header" style="background: #506B5B; color: #FFFFFF; border-bottom: 3px solid #E1B1BA; padding: 14px 20px;">
                    <h5 class="modal-title" id="v3ApplyAlertTitle" style="margin: 0; color: #FFFFFF; font-family: 'Marcellus', Georgia, serif; font-size: 19px; font-weight: 400; display: flex; align-items: center; gap: 9px;">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <span>Required Information</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 22px 24px; background: #FAF7F0;">
                    <p id="v3ApplyAlertMessage" style="margin: 0; color: #303632; font-size: 15.5px; line-height: 1.6;"></p>
                </div>
                <div class="modal-footer" style="padding: 13px 22px; background: #FFFFFF; border-top: 1px solid #ECE7DC;">
                    <button type="button" class="btn" id="v3ApplyAlertOkBtn" data-bs-dismiss="modal" style="background: #506B5B; color: #FFFFFF; border: 1px solid #506B5B; border-radius: 8px; padding: 8px 24px; font-size: 14px; font-weight: 600;">OK</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        var canvas = document.getElementById('signatureCanvas');
        var signaturePad = canvas ? new SignaturePad(canvas, {
            backgroundColor: '#FFFFFF',
            penColor: '#1F2421'
        }) : null;

        // Clear Signature
        var clearSigBtn = document.getElementById('clearSignature');
        if (clearSigBtn && signaturePad) {
            clearSigBtn.addEventListener('click', function() {
                signaturePad.clear();
                document.getElementById('signatureData').value = '';
            });
        }

        function showV3ApplyAlert(title, message, scrollTarget) {
            var modalEl = document.getElementById('v3ApplyAlertModal');
            var titleEl = document.getElementById('v3ApplyAlertTitle');
            var msgEl = document.getElementById('v3ApplyAlertMessage');
            if (!modalEl || !msgEl) return;
            if (titleEl) {
                var span = titleEl.querySelector('span');
                if (span) span.textContent = title || 'Required Information';
            }
            msgEl.textContent = message;

            var scrollAfterClose = function () {
                if (scrollTarget && typeof scrollTarget.scrollIntoView === 'function') {
                    scrollTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                modalEl.removeEventListener('hidden.bs.modal', scrollAfterClose);
            };
            if (scrollTarget) {
                modalEl.addEventListener('hidden.bs.modal', scrollAfterClose);
            }

            if (window.bootstrap && bootstrap.Modal) {
                var inst = (bootstrap.Modal.getInstance && bootstrap.Modal.getInstance(modalEl))
                    || (bootstrap.Modal.getOrCreateInstance && bootstrap.Modal.getOrCreateInstance(modalEl))
                    || new bootstrap.Modal(modalEl);
                inst.show();
            } else if (typeof $ !== 'undefined' && $(modalEl).modal) {
                $(modalEl).modal('show');
            } else {
                modalEl.style.display = 'block';
                modalEl.classList.add('show');
                modalEl.removeAttribute('aria-hidden');
            }
        }

        function validateForm(event) {
            event.preventDefault();
            const name = document.getElementById('name').value;
            const location = document.getElementById('location').value;
            const email = document.getElementById('email').value;
            const website = document.getElementById('website').value;
            const social = document.getElementById('social').value;

            const specialties = document.querySelectorAll('input[name="specialty[]"]:checked');
            const confirmation = document.querySelectorAll('input[name="confirmation"]:checked');

            if (!name || !location || !email || !website || !social || specialties.length === 0) {
                showV3ApplyAlert(
                    'Missing Required Details',
                    'Please fill out all required fields and select at least one photography specialty.',
                    specialties.length === 0 ? document.querySelector('.checkbox-card') : document.getElementById('ambassadorForm')
                );
                return false;
            }

            if (signaturePad && signaturePad.isEmpty()) {
                showV3ApplyAlert(
                    'Signature Required',
                    'Please draw your signature in the Digital Signature box before submitting.',
                    document.querySelector('.signature-pad')
                );
                return false;
            }

            if (signaturePad) {
                document.getElementById('signatureData').value = signaturePad.toDataURL();
            }

            if (!confirmation || confirmation.length === 0) {
                showV3ApplyAlert(
                    'Confirmation Required',
                    'Please tick the required confirmation checkbox before submitting your application.',
                    document.getElementById('confirmation')
                );
                return false;
            }

            var submitBtn = document.getElementById('applySubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Submitting...';
            }

            event.target.submit();
            return true;
        }

        // Ensure canvas is responsive
        function resizeCanvas() {
            if (!canvas || !signaturePad) return;
            var ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear(); // Clear to redraw on resize
        }

        if (canvas && signaturePad) {
            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
        }
    </script>
@endsection
