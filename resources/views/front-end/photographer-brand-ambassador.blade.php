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
      .pro-circle-sec {
        background: #FAF7F0;
        padding: 40px 0 76px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
      }
      .pro-circle-sec .container-v3 {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
      }

      /* 1. Hero Section */
      .pro-hero-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
        min-height: 215px;
        margin: 0 auto 32px auto;
        background: linear-gradient(135deg, #506B5B 0%, #354D40 100%);
        border-bottom: 3px solid #E1B1BA;
        border-radius: 16px;
        padding: 36px 44px;
        box-shadow: 0 14px 34px rgba(20, 26, 22, 0.10);
      }
      .pro-hero-left {
        flex: 1 1 auto;
        min-width: 0;
      }
      .pro-hero-eyebrow {
        display: inline-block;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #DCE7E0;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.20);
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 12px;
      }
      .pro-hero-card h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 38px;
        font-weight: 400;
        color: #FFFFFF !important;
        margin: 0 0 8px 0;
        line-height: 1.18;
      }
      .pro-hero-card .sub {
        color: #DCE7E0;
        font-size: 16.5px;
        margin: 0;
        line-height: 1.5;
      }
      .pro-hero-visual {
        flex: 0 0 auto;
        width: 136px;
        height: 136px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.06);
        border: 1.5px solid rgba(220, 231, 224, 0.30);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14), 0 8px 20px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
      }

      /* Main Grid & Cards */
      .pro-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
      }
      .pro-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 32px 34px;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
      }
      .pro-card:hover {
        border-color: #E1B1BA;
      }
      .pro-card h2 {
        font-family: 'Marcellus', Georgia, serif;
        color: #1F4A37;
        font-size: 28px;
        font-weight: 400;
        margin: 0 0 12px 0;
        line-height: 1.25;
      }
      .pro-card h3 {
        font-family: 'Marcellus', Georgia, serif;
        color: #354D40;
        font-size: 22px;
        font-weight: 400;
        margin: 20px 0 10px 0;
        line-height: 1.3;
      }
      .pro-card h3:first-of-type {
        margin-top: 0;
      }
      .pro-card p,
      .pro-card li {
        color: #303632;
        font-size: 15.5px;
        line-height: 1.7;
      }
      .pro-card p:last-child {
        margin-bottom: 0;
      }
      .pro-card a:not(.pro-btn) {
        color: #506B5B;
        text-decoration: underline;
        font-weight: 600;
        transition: color 0.2s ease;
      }
      .pro-card a:not(.pro-btn):hover {
        color: #9C5363;
      }
      .pro-card ul {
        padding-left: 20px;
        list-style-type: disc;
        margin-bottom: 14px;
      }
      .pro-card ul:last-child {
        margin-bottom: 0;
      }
      .pro-card ul li::marker {
        color: #506B5B;
      }
      .shape-divider {
        width: 56px;
        height: 3px;
        border-radius: 999px;
        background: #506B5B;
        margin: 0 0 16px 0;
      }
      .pro-full {
        grid-column: 1 / -1;
      }

      /* 2. Why Join Benefits Grid */
      .pro-benefits-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: stretch;
        gap: 14px;
        margin-top: 18px;
      }
      .pro-benefit-item {
        flex: 0 1 calc((100% - 28px) / 3);
        min-height: 78px;
        display: flex;
        align-items: center;
        gap: 13px;
        background: #FAF7F0;
        border: 1px solid #ECE7DC;
        border-radius: 10px;
        padding: 15px 16px;
        transition: border-color 0.2s ease, background-color 0.2s ease;
      }
      .pro-benefit-item:hover {
        border-color: #E1B1BA;
        background: #FFFFFF;
      }
      .pro-benefit-icon {
        flex: 0 0 auto;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #E9F2EC;
        color: #354D40;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .pro-card p.pro-benefit-text,
      .pro-benefit-text {
        font-size: 14.5px;
        font-weight: 500;
        color: #303632;
        line-height: 1.45;
        margin: 0 !important;
      }

      /* 3. Community Introduction (Balanced 2-Column + 4:3 Image) */
      .pro-image-wrap {
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .pro-image-frame {
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: 10px;
        border: 1px solid #E4DEC9;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
      }
      .pro-image-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
      }
      .pro-image-wrap:hover .pro-image-frame {
        border-color: #E1B1BA;
        box-shadow: 0 12px 26px rgba(53, 77, 64, 0.14);
      }
      .pro-image-wrap:hover .pro-image-frame img {
        transform: scale(1.04);
      }
      .pro-community-copy {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        padding: 32px;
      }
      .pro-community-copy h3 {
        margin: 0 0 14px 0;
      }
      .pro-community-copy p {
        margin: 0 0 14px 0;
      }
      .pro-community-copy p:last-child {
        margin-bottom: 0;
      }

      /* Quote & Buttons */
      .pro-quote {
        display: inline-block;
        font-family: 'Marcellus', Georgia, serif;
        font-size: 21px !important;
        color: #1F4A37 !important;
        font-weight: 400;
        background: #E9F2EC;
        border-left: 4px solid #506B5B;
        padding: 12px 18px;
        border-radius: 8px;
        margin-top: 6px;
      }
      .pro-cta-row {
        margin-top: 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
      }
      .pro-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 24px;
        border-radius: 8px;
        text-decoration: none !important;
        font-size: 14.5px;
        font-weight: 600;
        letter-spacing: 0.2px;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
      }
      .pro-btn-primary {
        background: #506B5B;
        border: 1px solid #506B5B;
        color: #FFFFFF !important;
      }
      .pro-btn-primary:hover {
        background: #354D40;
        border-color: #354D40;
        color: #FFFFFF !important;
      }
      .pro-btn-outline {
        background: #FBEDF1;
        border: 1px solid #506B5B;
        color: #1F4A37 !important;
      }
      .pro-btn-outline:hover {
        background: #F4DCE3;
        border-color: #354D40;
        color: #1F4A37 !important;
      }
      .list-bottom-margin {
        margin-bottom: 16px;
      }

      /* Tablet */
      @media (max-width: 1024px) {
        .pro-benefit-item {
          flex: 0 1 calc((100% - 14px) / 2);
        }
      }
      @media (max-width: 991px) {
        .pro-grid {
          grid-template-columns: 1fr;
        }
        .pro-card h2 {
          font-size: 25px;
        }
        .pro-hero-card {
          padding: 32px 30px;
          min-height: 195px;
        }
        .pro-hero-visual {
          width: 108px;
          height: 108px;
        }
      }

      /* Mobile */
      @media (max-width: 767px) {
        .pro-circle-sec {
          padding: 28px 0 52px;
        }
        .pro-circle-sec .container-v3 {
          padding: 0 18px;
        }
        .pro-hero-card {
          flex-direction: column;
          align-items: flex-start;
          min-height: auto;
          padding: 28px 22px;
          margin-bottom: 24px;
          gap: 18px;
        }
        .pro-hero-card h1 {
          font-size: 29px;
        }
        .pro-hero-visual {
          display: none;
        }
        .pro-benefit-item {
          flex: 1 1 100%;
          min-height: auto;
        }
      }
      @media (max-width: 480px) {
        .pro-circle-sec {
          padding: 22px 0 42px;
        }
        .pro-hero-card {
          padding: 24px 18px;
          border-radius: 12px;
        }
        .pro-hero-card h1 {
          font-size: 25px;
        }
        .pro-hero-card .sub {
          font-size: 15px;
        }
        .pro-card {
          padding: 22px 18px;
          border-radius: 12px;
        }
        .pro-image-wrap {
          padding: 12px;
        }
        .pro-card h2 {
          font-size: 22px;
        }
        .pro-card h3 {
          font-size: 19px;
        }
        .pro-card p,
        .pro-card li {
          font-size: 15px;
          line-height: 1.6;
        }
        .pro-btn {
          width: 100%;
          font-size: 14px;
        }
      }
    </style>
@endsection

@section('content')
<section class="pro-circle-sec">
    <div class="container-v3">
        <!-- 1. Hero Section -->
        <div class="pro-hero-card">
            <div class="pro-hero-left">
                <span class="pro-hero-eyebrow">Photography Community</span>
                <h1>Join the Shadows Pro Circle</h1>
                <p class="sub">Supporting Photographers Across Australia</p>
            </div>
            <div class="pro-hero-visual" aria-hidden="true">
                <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                    <circle cx="12" cy="13" r="3.5"/>
                    <path d="M17.5 10.5h.01"/>
                </svg>
            </div>
        </div>

        <div class="pro-grid">
            <!-- 3. Why Join Section -->
            <div class="pro-card pro-full">
                <div class="shape-divider"></div>
                <h2>Why Join the Shadows Pro Circle?</h2>
                <p>Join a supportive community of photographers and enjoy:</p>
                <div class="pro-benefits-grid">
                    <div class="pro-benefit-item">
                        <div class="pro-benefit-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        </div>
                        <p class="pro-benefit-text">Reliable, professional printing you can trust</p>
                    </div>
                    <div class="pro-benefit-item">
                        <div class="pro-benefit-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        </div>
                        <p class="pro-benefit-text">Your work featured on our website with links to your portfolio</p>
                    </div>
                    <div class="pro-benefit-item">
                        <div class="pro-benefit-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        </div>
                        <p class="pro-benefit-text">Exclusive print discounts and Shutter Bucks rewards</p>
                    </div>
                    <div class="pro-benefit-item">
                        <div class="pro-benefit-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                        <p class="pro-benefit-text">Opportunities to be shared across our blog and social media</p>
                    </div>
                    <div class="pro-benefit-item">
                        <div class="pro-benefit-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                        </div>
                        <p class="pro-benefit-text">A simple way to grow your photography presence</p>
                    </div>
                </div>
            </div>

            <!-- 2. Community Introduction Section -->
            <div class="pro-card pro-image-wrap">
                <div class="pro-image-frame">
                    <img src="{{ asset('assets/images/SPBAs2.jpg') }}" alt="Shadows Pro Circle photographers">
                </div>
            </div>

            <div class="pro-card pro-community-copy">
                <div class="shape-divider"></div>
                <h3>A Community Built for Photographers</h3>
                <p>The Shadows Pro Circle is a community for photographers across Australia who believe their images deserve to be printed.</p>
                <p>Whether you're an experienced photographer, a camera club member, or just starting to build your photography portfolio, you are welcome in the Shadows Pro Circle.</p>
                <p>This is for you if you're looking for reliable printing, consistent quality, and a supportive community that values your work.</p>
            </div>

            <div class="pro-card pro-full">
                <div class="shape-divider"></div>
                <h3>About Us</h3>
                <p>At Shadows Affordable Memories, we love helping photographers see their work printed and enjoyed beyond the screen.</p>
                <p>We are a small Australian family-run print lab, and we understand how important your images are.</p>
                <p>Every print and ready-to-hang gallery-wrapped canvas is produced in-house and carefully checked by photographers.</p>
                <p>We also understand how important reliable turnaround times are when you're working with clients or preparing for competitions.</p>
                <p>We never alter or automatically adjust your images — they are printed exactly as you created them.</p>
                <p>And with our simple promise:</p>
                <p class="pro-quote">If we stuff up - we pay for it!</p>
            </div>

            <div class="pro-card pro-full">
                <div class="shape-divider"></div>
                <h3>Supporting Photographers Through the Shadows Pro Circle</h3>
                <p>We're proud to work with talented photographers from across Australia, and many of their images are featured on our website and social media.</p>
                <p>Photographers in the Shadows Pro Circle may choose to share their work with the community. This may include:</p>
                <ul class="list-bottom-margin">
                    <li>Image galleries with download access and usage rights</li>
                    <li>Photo prints or canvas images featuring their photography</li>
                    <li>Guest blog posts about their photography journey</li>
                    <li>Product images we can showcase across our website and social media</li>
                </ul>
                <p>We keep things flexible - with a simple expectation of contributing at least twice per year.</p>
            </div>

            <div class="pro-card pro-full">
                <div class="shape-divider"></div>
                <h3>As Part of the Shadows Pro Circle</h3>
                <p>Photographers in the Shadows Pro Circle receive Shutter Bucks to use toward print and canvas orders, along with early access to promotions and seasonal offers.</p>
                <p>They also receive their own affiliate link, allowing them to earn commissions on print orders they refer, as well as a 20% discount code they can share with their clients.</p>
                <p>As part of the community, your work will be featured on our website on the Meet Our Shadows Pro Circle Photographers page, with a link to your website or portfolio to help people discover your photography.</p>
                <p>From time to time, their work may also be featured on our website, blog, or social media.</p>
                <p>The Shadows Pro Circle is more than just a program - it's a growing community of photographers who believe in the power of print.</p>
            </div>

            <div class="pro-card pro-full">
                <div class="shape-divider"></div>
                <h2>Program Details</h2>
                <h3>Shutter Bucks & Rewards</h3>
                <p>Shutter Bucks are our way of saying thank you.</p>
                <p>They are issued as store credit and can be used towards your orders with Shadows Affordable Memories.</p>
                <p>Shadows Affordable Memories (formerly known as Shadows Photo Printing) continues to operate through the same website: <a href="https://www.shadowsphotoprinting.com.au" target="_blank" rel="noopener">www.shadowsphotoprinting.com.au</a></p>
                <p>Our name has gently changed after the passing of Shadow 🐾, who will always be part of our story.</p>
                <p>We now carry that story forward with Joblin by our side.</p>

                <h3>Please Note</h3>
                <ul class="list-bottom-margin">
                    <li>Shutter Bucks are only available to approved Shadows Pro Circle members</li>
                    <li>Shutter Bucks are not redeemable for cash</li>
                    <li>Shutter Bucks are not transferable</li>
                    <li>Shutter Bucks can only be used towards eligible orders</li>
                </ul>

                <h3>Affiliate Link Requirement</h3>
                <p>To receive Shutter Bucks rewards, orders must be placed through your unique affiliate link.</p>
                <p>If an order is not placed using your affiliate link, Shutter Bucks rewards will not be issued.</p>
                <p>If you experience any issues, please contact us - we're always happy to help.</p>

                <h3>Contribution Requirements</h3>
                <p>To continue receiving Shutter Bucks rewards, members are expected to contribute at least twice per year.</p>
                <p>This may include:</p>
                <ul>
                    <li>Image galleries (with download access and usage rights)</li>
                    <li>Prints or canvas images featuring your work</li>
                    <li>Guest blog posts (your story, tips, or behind the scenes)</li>
                    <li>Product images featuring Shadows Affordable Memories products</li>
                </ul>
                <p>We'll always work with you and communicate along the way.</p>
            </div>

            <div class="pro-card">
                <div class="shape-divider"></div>
                <h3>Welcoming Camera Club Photographers</h3>
                <p>Many photographers in the Shadows Pro Circle are active in camera clubs across Australia and regularly print their work for competitions, exhibitions, and personal projects.</p>
                <p>We understand how important presentation and print quality are when preparing images for judging or display.</p>
            </div>

            <div class="pro-card">
                <div class="shape-divider"></div>
                <h3>Respecting Your Work</h3>
                <p>Your images always remain your property, and full copyright stays with you.</p>
                <p>With your permission, we may feature your images on our website, blog, or social media to showcase your photography and our printed products.</p>
                <p>Wherever possible, we will credit you with a link to your website or social media.</p>
                <p>Your images will never be sold, licensed, or provided to any third party.</p>
            </div>

            <div class="pro-card pro-full">
                <div class="shape-divider"></div>
                <h3>Who Can Apply?</h3>
                <p>The Shadows Pro Circle is open to photographers across Australia who value quality and community.</p>
                <ul>
                    <li>You must be 18 years or older</li>
                    <li>You must live in Australia</li>
                    <li>You have an active photography business, portfolio, or online presence</li>
                </ul>
                <p>We're proud to work alongside photographers across Australia and help their images come to life in print.</p>
                <p>If the Shadows Pro Circle sounds like something you would enjoy being part of, we would love to welcome you into the community.</p>
                <h3 style="margin-top:18px;">Apply to Join the Shadows Pro Circle</h3>
                <p>Use the application form to submit your details and tell us about your photography.</p>
                <div class="pro-cta-row">
                    <a class="pro-btn pro-btn-primary" href="{{ route('apply-form') }}">Apply to Join the Shadows Pro Circle</a>
                </div>
                <h3 style="margin-top:20px;">Meet Our Shadows Pro Circle Photographers</h3>
                <p>Discover the talented photographers who are part of our Shadows Pro Circle community.</p>
                <div class="pro-cta-row" style="margin-top:10px;">
                    <a class="pro-btn pro-btn-outline" href="{{ route('shadows-pro-circle-photographers') }}">Meet Our Shadows Pro Circle Photographers</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
