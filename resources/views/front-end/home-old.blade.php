@extends('front-end.layout.main')
@section('content')
@php
$PageDataService = app(App\Services\PageDataService::class);
$ProductCategories = $PageDataService->getProductCategories();
$ProductCategoriesForBulk = $PageDataService->getProductCategoriesForBulk();
@endphp

<div class="banner-slider fade-slider">
    @foreach ($page_content['main_banner'] as $image)
    <div>
        <div class="image">
            <div class="slider-wrapper">
                <img src="{{ asset($image) }}" alt="{{ pathinfo($image, PATHINFO_FILENAME) }}" width="1440" height="400" {{ $loop->first ? 'fetchpriority="high"' : 'loading="lazy"' }}>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- HERO SECTION -->

<!-- Welcome to Shadows Affordable Memories -->

<section class="entry-content">
    <div class="container">
        <div class="entry-content-wrapper">
            <!-- Corrected class name -->
            <div class="row">
                <!-- Add row here -->
                <div class="col-lg-6">
                    <div class="entry-img">
                        <figure>
                            <img src="{{ $page_content['side_image'] }}" alt="Shadows Affordable Memories - Professional Photo Printing" loading="lazy" decoding="async">
                        </figure>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="entry-text">
                        <div class="widget-title">
                            <h1>Welcome to Shadows Affordable Memories</h1>
                            <p style="color:#FFC205; font-weight:700; font-size:18px; margin-bottom:10px;">A place for moments, memories, and makers</p>
                            <div class="textwidget">
                                <p>Here at <strong>Shadows Affordable Memories</strong>, we’re a small family-owned and operated business based in the little country town of Glenreagh, NSW.</p>
                                <p>We provide affordable, professional photo printing for families, photographers, scrapbookers and memory keepers throughout Australia and New Zealand.</p>
                                <p>We personally check your images before printing, and if we notice anything that may affect the quality of your finished prints, we’ll get in touch with you.</p>
                                <p>We respect the work you’ve created, which is why we don’t automatically edit, enhance or adjust your images.</p>
                                <p>All our printing is completed in-house, including our canvas prints, which are individually printed, stretched and finished by hand.</p>
                                <p><strong>Our standard processing time is 1–4 business days, with delivery times additional.</strong></p>
                            </div>
                        </div>
                        <div class="so-widget-sow-button">
                            <a href="{{ url('shop') }}">{{ $page_content['shop_now'] ?? 'SHOP NOW' }}</a>
                        </div>
                        <div class="afterpay-4-payment">
                            <span>Afterpay &ndash; Always interest-free when you pay in four instalments.</span>
                            <div class="after-pay-modal afterpayButton">
                                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet" width="98" height="36" class="compact-badge-logo" viewBox="0 0 100 21">
                                    <path class="afterpay-logo-badge-background" fill="#e4ead8" d="M89.85 20.92h-78.9a10.42 10.42 0 110-20.82h78.89a10.42 10.42 0 010 20.83v-.01z"></path>
                                    <g class="afterpay-logo-badge-lockup">
                                        <path d="M85.05 6.37L82.88 5.1l-2.2-1.27a2.2 2.2 0 00-3.3 1.9v.29c0 .16.08.3.22.38l1.03.58c.28.16.63-.04.63-.37v-.67c0-.34.36-.54.65-.38l2.02 1.16 2 1.15c.3.16.3.58 0 .75l-2 1.15-2.02 1.16a.43.43 0 01-.65-.38v-.33a2.2 2.2 0 00-3.28-1.9l-2.2 1.26-2.19 1.25a2.2 2.2 0 000 3.8l2.18 1.25 2.2 1.27a2.2 2.2 0 003.3-1.9v-.3c0-.15-.09-.3-.23-.37L78.02 14a.43.43 0 00-.64.37v.67c0 .34-.36.54-.65.38l-2-1.16-2-1.15a.43.43 0 010-.75l2-1.15 2-1.16c.3-.16.65.05.65.38v.33a2.2 2.2 0 003.3 1.9l2.2-1.26 2.17-1.25a2.2 2.2 0 000-3.8z"></path>
                                        <path d="M70.77 6.78l-5.1 10.53h-2.12l1.91-3.93-3-6.6h2.17l1.93 4.42 2.1-4.42h2.11z"></path>
                                        <path d="M19.8 10.5c0-1.24-.92-2.12-2.04-2.12s-2.03.9-2.03 2.14c0 1.23.91 2.14 2.03 2.14s2.03-.88 2.03-2.14m.02 3.74v-.97a3 3 0 01-2.36 1.09c-2.05 0-3.6-1.65-3.6-3.86 0-2.2 1.61-3.87 3.65-3.87.95 0 1.76.42 2.31 1.08v-.95h1.84v7.48h-1.84z"></path>
                                        <path d="M30.6 12.6c-.65 0-.84-.24-.84-.87V8.4h1.2V6.78h-1.2V4.96h-1.88v1.82h-2.43v-.74c0-.63.24-.87.9-.87h.42V3.72h-.9c-1.56 0-2.3.5-2.3 2.07v1h-1.04V8.4h1.04v5.85h1.88V8.4h2.43v3.66c0 1.53.6 2.19 2.11 2.19h.97V12.6h-.37z"></path>
                                        <path d="M37.35 9.85c-.13-.97-.93-1.56-1.86-1.56-.92 0-1.7.57-1.88 1.56h3.74zM33.6 11c.13 1.1.93 1.74 1.93 1.74.8 0 1.4-.37 1.76-.97h1.94c-.45 1.58-1.87 2.6-3.74 2.6a3.68 3.68 0 01-3.85-3.85 3.78 3.78 0 013.9-3.9 3.74 3.74 0 013.8 4.38H33.6z"></path>
                                        <path d="M51.35 10.5c0-1.2-.9-2.12-2.03-2.12-1.12 0-2.03.9-2.03 2.14 0 1.23.9 2.14 2.03 2.14 1.12 0 2.03-.93 2.03-2.14m-5.92 6.79V6.78h1.84v.97a2.97 2.97 0 012.36-1.1c2.02 0 3.6 1.65 3.6 3.85s-1.6 3.87-3.65 3.87a2.9 2.9 0 01-2.26-1v3.93h-1.9.01z"></path>
                                        <path d="M59.86 10.5c0-1.24-.9-2.12-2.03-2.12-1.12 0-2.04.9-2.04 2.14 0 1.23.92 2.14 2.04 2.14s2.03-.88 2.03-2.14m.02 3.74v-.97a3 3 0 01-2.36 1.09c-2.05 0-3.6-1.65-3.6-3.86 0-2.2 1.61-3.87 3.64-3.87.96 0 1.76.42 2.32 1.08v-.95h1.84v7.48h-1.84z"></path>
                                        <path d="M42.11 7.5s.47-.86 1.62-.86c.5 0 .8.17.8.17v1.9s-.69-.42-1.32-.33c-.64.09-1.04.67-1.04 1.45v4.42h-1.9V6.78h1.84v.73z"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>

                    </div>
                </div>
            </div> <!-- End of row -->
            <div class="row textwidget" style="padding-top: 31px;">
                <!-- Meet the Shadows Family -->
                <div class="col-lg-12" style="margin-bottom: 20px;">
                    <h3 style="color:#FFC205;">Meet the Shadows Family</h3>
                    <p>Hello, we’re Terri and Alysha, the friendly faces behind <strong>Shadows Affordable Memories</strong>.</p>
                    <p>Our journey began in 2022 with Shadows Photo Printing and a simple goal of making quality photo printing affordable for everyone.</p>
                    <p>Since then, our little family business has grown to include our Community Art, History &amp; Creative Gallery in Glenreagh, NSW.</p>
                    <p>And of course, there’s <strong>Joblin</strong>, our Australian Bulldog, who seems to think she’s running the business!</p>
                    <p><strong>Terri, Alysha &amp; Joblin &mdash; The Shadows Family</strong></p>
                    <div class="so-widget-sow-button" style="margin-top: 10px;">
                        <a href="{{ url('more-info') }}">LEARN MORE ABOUT US</a>
                    </div>
                </div>

                <!-- Design Your Prints -->
                <div class="col-lg-12" style="margin-top: 14px; border: 1px solid rgba(255, 194, 5, .45); border-radius: 10px; padding: 18px 20px; background: rgba(255, 194, 5, .06);">
                    <h3 style="color:#FFC205;">Design Your Prints</h3>
                    <p style="font-weight: 600;">Check your photographs before you order.</p>
                    <p>Our Design Your Prints feature allows you to upload, crop and preview your photographs before placing your order.</p>
                    <ul style="list-style: disc; color: #F5F5F2; padding-left: 20px; margin-bottom: 12px;">
                        <li><p style="margin:0; color:#F5F5F2;">Automatic image resolution and aspect ratio checks</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Individual photograph quality ratings</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Low-resolution warnings</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Crop and adjust your photographs</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Interactive 3D canvas previews</p></li>
                    </ul>
                    <p>For helpful advice on preparing your photographs, visit our <a href="{{ url('photo-printing-guide') }}" style="color:#FFC205; text-decoration:underline; font-weight:600;">Photo Printing Guide</a>.</p>
                    <div class="so-widget-sow-button" style="margin-top: 10px;">
                        <a href="{{ route('design-your-prints') }}">DESIGN YOUR PRINTS</a>
                    </div>
                </div>

                <!-- For Photographers & Camera Clubs -->
                <div class="col-lg-12" style="margin-top: 24px;">
                    <h3 style="color:#FFC205;">For Photographers &amp; Camera Clubs</h3>
                    <p style="font-weight:600;">Printed by photographers who understand photography.</p>
                    <p>We understand the time, patience and effort that goes into capturing and editing your photographs.</p>
                    <p>Our <strong>Epson SureLab D3000 and D860</strong> photographic printers have been professionally calibrated, and our printing software automatically applies the appropriate ICC colour profile to help achieve accurate and consistent colour reproduction.</p>
                    <div style="margin:14px 0; max-width:460px; border:1px solid rgba(255,194,5,.45); border-radius:10px; padding:12px 14px; background:rgba(255,194,5,.08);">
                        <ul style="list-style: disc; color: #F5F5F2; padding-left: 14px; margin:0;">
                            <li><p style="margin:0; color:#F5F5F2;">Professional lustre photographic paper</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">No automatic image corrections or enhancements</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">No automatic image upscaling</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">Automatic bulk discounts</p></li>
                        </ul>
                    </div>
                    <p>For more information about our printing process, colour management and preparing your photographs, visit our <a href="{{ url('photo-printing-guide') }}" style="color:#FFC205; text-decoration:underline; font-weight:600;">Photo Printing Guide</a>.</p>
                    <p>Ask us about our <a href="{{ route('shadows-pro-circle') }}" style="color:#FFC205; text-decoration:underline; font-weight:600;">Shadows Pro Circle</a> and how you can earn Shutter Bucks and receive exclusive offers.</p>
                    <p><strong>Because your work deserves to be printed with care &mdash; and done properly.</strong></p>
                </div>

                <!-- For Scrapbookers & Memory Keepers -->
                <div class="col-lg-12" style="margin-top: 22px;">
                    <h3 style="color:#FFC205;">For Scrapbookers &amp; Memory Keepers</h3>
                    <p style="font-weight:600;">Because the little details matter.</p>
                    <p>From choosing your photographs and writing your stories to selecting backgrounds, colours and embellishments, we understand how much time and creativity goes into every scrapbook page.</p>
                    <p>We print your completed digital scrapbook layouts on professional lustre photographic paper, with no automatic image adjustments or enhancements.</p>
                    <div style="margin:14px 0; max-width:460px; border:1px solid rgba(255,194,5,.45); border-radius:10px; padding:12px 14px; background:rgba(255,194,5,.08);">
                        <ul style="list-style: disc; color: #F5F5F2; padding-left: 14px; margin:0;">
                            <li><p style="margin:0; color:#F5F5F2;">6×8-inch scrapbook prints</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">8×8-inch scrapbook prints</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">9×12-inch scrapbook prints</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">10×10-inch scrapbook prints</p></li>
                            <li><p style="margin:4px 0 0; color:#F5F5F2;">12×12-inch scrapbook prints</p></li>
                        </ul>
                    </div>
                    <p>From individual pages to complete album collections, we offer affordable printing with automatic bulk discounts of up to 20% on eligible orders.</p>
                    <p>For help preparing your layouts, including recommended pixel dimensions and Canva settings, visit our <a href="{{ url('photo-printing-guide') }}" style="color:#FFC205; text-decoration:underline; font-weight:600;">Photo Printing Guide</a>.</p>
                    <p style="font-weight:700; margin-top:8px;">Because the stories you’re creating are worth keeping.</p>
                </div>

                <!-- Community Art, History & Creative Gallery -->
                <div class="col-lg-12 community-class" style="margin-top: 20px; border: 1px solid rgba(255, 194, 5, .45); border-radius: 10px; padding: 16px 18px; margin: 20px 0 0 !important;">
                    <h3 style="color:#FFC205;">Community Art, History &amp; Creative Gallery</h3>
                    <p>Our little corner of Glenreagh is also home to our <strong>Community Art, History &amp; Creative Gallery</strong>.</p>
                    <p>Discover original artwork, photography, handmade clothing, woodwork, leatherwork, handcrafted gifts and locally made creations from talented artists and makers.</p>
                    <p>Every purchase supports the artists, creators and small businesses behind the items you find in our gallery.</p>
                    <p>Whether you’re collecting your photographs, searching for a special gift or simply passing through, we’d love you to pop in and have a look around.</p>

                    <h3 style="color:#FFC205; margin-top:16px;">Are You a Local Artist or Creator?</h3>
                    <p>If you’re interested in displaying and selling your work in our gallery, we’d love to hear from you.</p>
                    <div class="so-widget-sow-button" style="margin-top: 10px;">
                        <a href="{{ url('contact-us') }}">CONTACT US</a>
                    </div>
                </div>

                <!-- Helpful Tips, Real Advice & Inspiration -->
                <div class="col-lg-12" style="margin-top: 24px;">
                    <h3 style="color:#FFC205;">Helpful Tips, Real Advice &amp; Inspiration</h3>
                    <p>Need help preparing your photographs for printing?</p>
                    <p>Our <strong>Photo Printing Guide</strong> provides helpful information about image quality, print sizes, colour management, cropping, white borders and preparing your scrapbook pages.</p>
                    <p>You can also visit our <strong>Photography Blog</strong> for helpful articles and printing advice.</p>
                    <div class="d-flex flex-wrap gap-2" style="margin-top: 10px;">
                        <div class="so-widget-sow-button">
                            <a href="{{ url('photo-printing-guide') }}">PHOTO PRINTING GUIDE</a>
                        </div>
                        <div class="so-widget-sow-button">
                            <a href="{{ url('blogs') }}">PHOTOGRAPHY BLOG</a>
                        </div>
                    </div>
                </div>

                <!-- Discover Shadows Monthly & Stay Connected -->
                <div class="col-lg-12" style="margin-top: 24px;">
                    <h3 style="color:#FFC205;">Discover Shadows Monthly</h3>
                    <p style="font-weight:600;">A little inspiration to get your memories printed.</p>
                    <p>How many photographs do you have tucked away on your mobile phone, computer or hard drive? Each month, we share ideas and inspiration to help you turn those digital photographs into printed memories you can hold, share and enjoy.</p>
                    <ul style="list-style: disc; color: #F5F5F2; padding-left: 20px; margin-bottom: 12px;">
                        <li><p style="margin:0; color:#F5F5F2;">Creative ways to print and display your photographs</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Digital scrapbooking inspiration</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Helpful photography and printing tips</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Behind the scenes at Shadows</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Gallery and community news</p></li>
                        <li><p style="margin:4px 0 0; color:#F5F5F2;">Joblin’s Corner &mdash; with Joblin, Mr Bojangles and Mack</p></li>
                    </ul>
                    <div class="so-widget-sow-button" style="margin-top: 10px;">
                        <a href="{{ route('shadows-monthly') }}">READ SHADOWS MONTHLY</a>
                    </div>
                </div>

                <div class="col-lg-12" style="margin-top: 24px;">
                    <h3 style="color:#FFC205;">Stay Connected with the Shadows Family</h3>
                    <p>Follow us on <a href="https://www.facebook.com/PhotoPrintingShadowsCommunityHub" target="_blank" rel="noopener noreferrer" style="color:#FFC205;text-decoration:underline;">Facebook</a> and <a href="https://www.instagram.com/shadowsphotoprinting/" target="_blank" rel="noopener noreferrer" style="color:#FFC205;text-decoration:underline;">Instagram</a> to discover what’s happening at Shadows, meet our local artists and creators and follow The Adventures of Joblin, Mr Bojangles &amp; Mack.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Welcome to Shadows Affordable Memories -->
<section class="entry-content">
            <div class="container">
                <div class="entry-content-wrapper"> <!-- Corrected class name -->
                    <div class="row"> <!-- Add row here -->
                        <div class="col-lg-12">
                            <div class="entry-text">
                                <div class="widget-title">
                                    <h3>Printed In-House with Pride — Australian Made</h3>
                                    <div class="textwidget">
                                        {{-- {!! $page_content['description'] !!} --}}
                                        <p>At <span style="color: #FFC205; font-weight: 600;">Shadows Affordable Memories</span>, we believe your memories deserve the best possible attention — and that begins with how we create each and every print.
                                        </p>
                                        <p>That is why all our photo and canvas prints are proudly printed in-house in Australia, never farmed out to third-party suppliers.</p>
                                        <p>
                                            From the moment your order is received to the final packing process, everything is handled by our small family in Glenreagh NSW. This allows us to maintain quality, reduce turnaround times, and give your prints the care they deserve.
                                        </p>
                                        <p>Each photo and canvas is treated with the same skill and craftsmanship as if it were our own.</p>

                                        <p>We do not outsource your prints abroad or to external printing firms.</p>

                                        <p style="font-weight:700;">Our promise is simple: local printing, professional care, and quality you can count on — every time.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</section>

<section class="entry-content">
    <div class="container">
        <div class="entry-content-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <div class="entry-text">
                        <div class="widget-title" data-aos="fade-up" data-aos-once="true">
                            <h3>Our Promise</h3>
                            <div class="textwidget">
                                <p>We know how much your photographs mean to you because we feel the same way about our own.</p>
                                <p>Whether you’re trusting us with a single photograph, years of family memories or your professional photography, we’ll treat your work with the same care and respect as we would our own.</p>
                                <p>We don’t outsource our printing. Everything is printed, checked and carefully packed right here in Glenreagh, NSW.</p>
                                <p><strong>Affordable, quality printing with genuine personal service from our family to yours. &mdash; The Shadows Family</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What Our Customers Say -->
<section class="entry-content" style="padding-top: 0;">
    <div class="container">
        <div class="entry-content-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <div class="entry-text" data-aos="fade-up" data-aos-once="true">
                        <div class="widget-title">
                            <h3>What Our Customers Say</h3>
                            <div class="textwidget">
                                <p>We love hearing from our customers and appreciate everyone who takes the time to share their experience with the Shadows Family.</p>
                            </div>
                            <div class="d-flex flex-wrap gap-2" style="margin-top: 12px;">
                                <div class="so-widget-sow-button">
                                    <a href="https://www.google.com/search?q=Shadows+Affordable+Memories+Glenreagh+Reviews" target="_blank" rel="noopener noreferrer">READ OUR GOOGLE REVIEWS</a>
                                </div>
                                <div class="so-widget-sow-button">
                                    <a href="https://www.google.com/search?q=Shadows+Affordable+Memories+Glenreagh+Review" target="_blank" rel="noopener noreferrer">LEAVE US A REVIEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--  -->

<section class="custom-size" data-aos="fade-up" data-aos-once="true">
    <div class="container">
        <div class="custom-wrapper">
            <div class="custom-size-content">
                <h3 style="margin: 0 auto 14px; display:table; padding:8px 18px; border-radius:999px; background:#111; color:#FFC205; font-weight:700; letter-spacing:.3px;">Need a Custom Size?</h3>
                <h2 style="max-width:820px; margin:0 auto 12px; line-height:1.35;">Can’t find the print size you’re looking for?</h2>
                <p style="max-width:760px; margin:0 auto 20px; color:#F5F5F2;">Simply complete our online quote form with your requirements, and we’ll get back to you with availability and pricing.</p>
                <div class="ow-button-base">
                    <a href="{{ url('get-a-quote') }}">{{ $page_content['get_a_quote'] ?? 'GET A QUOTE' }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR STORY / COMMUNITY MURAL SECTION -->
<section class="mural-story-section">
    <div class="container">
        <!-- Feature Highlights Bar with Icons -->
        <div class="mural-features-row" data-aos="fade-up" data-aos-once="true">
            <div class="mural-feature-item">
                <i class="fa fa-camera-retro feature-icon"></i>
                <p>Affordable, professional photo printing</p>
            </div>
            <div class="mural-feature-item">
                <i class="fa fa-paint-brush feature-icon"></i>
                <p>Canvas prints handmade in Glenreagh</p>
            </div>
            <div class="mural-feature-item">
                <i class="fa fa-gift feature-icon"></i>
                <p>Handcrafted gifts and local creations</p>
            </div>
            <div class="mural-feature-item">
                <i class="fa fa-heart feature-icon"></i>
                <p>Proudly supporting our Glenreagh community</p>
            </div>
        </div>

        <!-- Story & Mural Card -->
        <div class="mural-story-card">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="mural-story-content" data-aos="fade-right" data-aos-once="true">
                        <span class="mural-subtitle">OUR STORY</span>
                        <h2 class="mural-title">A Mural That Tells Our Story</h2>
                        <div class="mural-description">
                            <p>Our shopfront mural celebrates Glenreagh’s timber heritage, steam trains and the history of the community we proudly call home.</p>
                            <p>It also pays tribute to Shadow, our much-loved Staffy, whose name lives on through Shadows Affordable Memories.</p>
                            <p>Discover the story behind our mural, the people who helped create it and the inspiration behind our business.</p>
                        </div>
                        <div class="mural-script-tagline">
                            {{ !empty($page_content['our_story_tagline']) ? $page_content['our_story_tagline'] : 'Local History • Our Community • Lasting Memories' }}
                        </div>
                        <div class="mural-btn-wrap">
                            <a href="{{ url(!empty($page_content['our_story_button_url']) ? $page_content['our_story_button_url'] : 'more-info') }}" class="mural-learn-more-btn">
                                {{ !empty($page_content['our_story_button_text']) ? $page_content['our_story_button_text'] : 'Learn More' }} <span class="btn-arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="mural-image-wrap" data-aos="fade-left" data-aos-once="true">
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#muralModal" data-toggle="modal" data-target="#muralModal" class="mural-img-link" title="Click to view full size mural">
                            <img src="{{ !empty($page_content['our_story_image']) ? asset($page_content['our_story_image']) : asset('assets/images/shadow-client-img.png') }}" 
                                 alt="Shadows Affordable Memories Community Mural - Glenreagh NSW" 
                                 class="mural-main-image" width="1091" height="500" loading="lazy" decoding="async">
                            <span class="mural-zoom-badge"><i class="fa fa-search-plus"></i> Click to Zoom</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mural Lightbox Modal -->
<div class="modal fade" id="muralModal" tabindex="-1" role="dialog" aria-labelledby="muralModalLabel" aria-hidden="true" style="z-index: 9999999;">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content" style="background: #111111; border: 1px solid #FFC205; border-radius: 12px; overflow: hidden; box-shadow: 0 15px 50px rgba(0,0,0,0.8);">
            <div class="modal-header" style="border-bottom: 1px solid rgba(255, 194, 5, 0.3); padding: 14px 22px; display: flex; align-items: center; justify-content: space-between;">
                <h5 class="modal-title" id="muralModalLabel" style="color: #FFC205; font-size: 20px; font-weight: 700; margin: 0; font-family: 'Source Sans Pro', sans-serif;">Shadows Affordable Memories &mdash; Community Mural</h5>
                <button type="button" class="mural-modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="background: transparent; border: none; cursor: pointer; padding: 4px 8px; line-height: 1; outline: none;">
                    <i class="fa fa-times" style="color: #ffffff !important; font-size: 24px; display: block;"></i>
                </button>
            </div>
            <div class="modal-body text-center" style="padding: 20px; background: #000000;">
                <img data-src="{{ !empty($page_content['our_story_image']) ? asset($page_content['our_story_image']) : asset('assets/images/shadow-client-img.png') }}" 
                     id="muralModalImg"
                     alt="Shadows Affordable Memories Community Mural" 
                     style="width: 100%; height: auto; border-radius: 6px; box-shadow: 0 6px 20px rgba(0,0,0,0.6);" width="1091" height="500">
                <p style="color: #F5F5F2; font-size: 17px; margin: 16px 0 0; line-height: 26px; font-family: 'Source Sans Pro', sans-serif;">
                    Celebrating Glenreagh's rich timber heritage, historic steam trains, rail tunnel, and our beloved dog Shadow.
                </p>
            </div>
        </div>
    </div>
</div>

<section class="categories">
    <div class="container">
        <div class="categories-heading">
            <h3>Shop by Category</h3>
            <p style="color:#F5F5F2;">Explore our range of professional photo printing, digital scrapbook pages, handmade canvas prints, gifts and local creations.</p>
        </div>
        <div class="categories-wrapper">
            <div class="row">
                @foreach ($ProductCategories as $ProductCategory)
                @php
                    $displayCategoryName = strtolower(trim($ProductCategory->name)) === 'hand craft'
                        ? 'Handcrafted'
                        : ucfirst($ProductCategory->name);
                @endphp
                <div class="col-lg-3 col-md-6">
                    <div class="product-categories dfdf">
                        <a href="{{ url('our-products/'.str_replace(' ', '-', strtolower($ProductCategory->name)))}}">
                            <img src="{{ (isset($ProductCategory->image) && !empty($ProductCategory->image)) ? asset($ProductCategory->image) : asset('assets/admin/images/dummy-image.jpg')}}" alt="{{ ucfirst($ProductCategory->name) }}" width="300" height="247" loading="lazy" decoding="async">
                            <span>{{ $displayCategoryName }}</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Shop By Categories -->

@php
$sale_popup = getSalePopup();
@endphp

@if(isset($sale_popup) && !empty($sale_popup))
<div id="sailImagePopup" class="modal fade" role="dialog" style="z-index: 9999999999 !important;">
    <div class="modal-dialog" >
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header sail-modal-header">
                <button type="button" class="close close-popup" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sail-modal-body">
                @php
                // Get file extension to check if it's a video
                $fileExtension = pathinfo($sale_popup->image, PATHINFO_EXTENSION);
                $videoExtensions = ['mp4', 'webm', 'ogg'];
                @endphp

                @if(in_array($fileExtension, $videoExtensions))
                <!-- Show video if the type is video -->
                <video id="saleVideo" width="100%" height="auto" autoplay muted playsinline loop style="height: 500px;">
                    <source src="{{ asset($sale_popup->image) }}" type="video/{{ $fileExtension }}">
                    Your browser does not support the video tag.
                </video>
                @else
                <!-- Show image if the type is not video -->
                <img src="{{ asset($sale_popup->image) }}" alt="image" width="100%">
                @endif
            </div>
        </div>
    </div>
</div>
@endif




<!-- Photo Restoration Service -->

<section class="restoration">
    <div class="container">
        <div class="restoration-box">
            <div class="restoration-wrapper kash">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="restoration-content">
                            <h2>Photo Restoration Service</h2>
                            <p>Do you have treasured family photographs that have faded, become damaged or deteriorated over the years?</p>
                            <p>Our photo restoration service can help preserve these precious memories for future generations. Contact us to discuss your photographs and obtain a quote.</p>
                            <div class="restoration-btn">
                                <a href="{{ url('contact-us') }}">{{ $page_content['contact_us'] ?? 'CONTACT US' }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="restoration-img">
                            <figure>
                                <img src="{{ $page_content['photo_restoration_service_image'] }}" alt="Photo restoration service" loading="lazy" decoding="async">
                                {{-- <img src="assets/images/cart-page.jpg" alt=""> --}}
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
            <div class="restoration-wrapper seconds">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="restoration-img">
                            <figure>
                                <img src="{{ $page_content['accept_bulk_order_image'] }}" alt="Bulk photo printing orders" loading="lazy" decoding="async">
                                {{-- <img src="assets/images/canvasprint9.jpg" alt=""> --}}
                            </figure>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="restoration-content">
                            <h2>Bulk Orders Welcome</h2>
                            <p><strong>The more you print, the more you save!</strong> Whether you’re updating your family photo albums, catching up on your scrapbooking or printing photographs for a special event, our automatic bulk discounts help make printing more affordable.</p>
                            <div style="margin: 12px 0; overflow-x: auto;">
                                <p style="margin: 0 0 6px; color:#FFC205; font-weight:700;">Photo Prints &amp; Digital Scrapbook Printing</p>
                                <table class="table table-sm table-dark table-bordered" style="margin-bottom: 12px; font-size: 14px;">
                                    <thead><tr><th>Quantity</th><th>Automatic Discount</th></tr></thead>
                                    <tbody>
                                        <tr><td>50–79 prints</td><td>5% off</td></tr>
                                        <tr><td>80–139 prints</td><td>10% off</td></tr>
                                        <tr><td>140–179 prints</td><td>15% off</td></tr>
                                        <tr><td>180+ prints</td><td>20% off</td></tr>
                                    </tbody>
                                </table>
                                <p style="margin: 0 0 6px; color:#FFC205; font-weight:700;">Canvas Prints, Photo Enlargements &amp; Posters</p>
                                <table class="table table-sm table-dark table-bordered" style="margin-bottom: 10px; font-size: 14px;">
                                    <thead><tr><th>Quantity</th><th>Automatic Discount</th></tr></thead>
                                    <tbody>
                                        <tr><td>3–5 prints</td><td>5% off</td></tr>
                                        <tr><td>6–11 prints</td><td>10% off</td></tr>
                                        <tr><td>12+ prints</td><td>15% off</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p style="font-size: 14px;">You can include different print sizes and products within the same order. Eligible bulk discounts are automatically applied at checkout. No coupon code required.</p>
                            <div class="restoration-btn">
                                <a href="{{ url('shop') }}">{{ $page_content['order_now'] ?? 'ORDER NOW' }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Photo Restoration Service -->
@endsection
@section('scripts')
<script>
    AOS.init({
        duration: 900,
        once: true,
        offset: 50,
    })
</script>
<script>
    var is_popup = @json($sale_popup);

    $('.fade-slider').slick({
        autoplay: true,
        dots: true,
        infinite: true,
        speed: 500,
        fade: true,
        cssEase: 'linear'
    });

    $(document).ready(function() {

        $('.textwidget p').css('margin-bottom', '10px');

        // Defer load modal image until modal is shown to save 1.1MB bandwidth on initial load
        $('#muralModal').on('show.bs.modal', function () {
            var $mImg = $('#muralModalImg');
            if (!$mImg.attr('src')) {
                $mImg.attr('src', $mImg.attr('data-src'));
            }
        });

        if (is_popup) {

            if (!getCookie("sailpopupcokies")) {
                setTimeout(function() {
                    $('#sailImagePopup').modal('show');
                }, 2000);
            }

            $('.close-popup').on('click', function() {
                $('#sailImagePopup').modal('hide');
                setCookie("sailpopupcokies", "closed", 1);
            });

        }
    })

    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000)); // Adds 1 day in milliseconds
            expires = "; expires=" + date.toUTCString(); // Set expiration date
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/"; // Cookie applies to entire site
    }

    // Function to get a cookie by name
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }
</script>


@endsection
