@extends('front-end.layout.main')
@section('content')
@php
    $aboutImages = [
        'behind_story' => 'assets/images/01-Behind-Our-Story.webp',
        'shadow_tribute' => 'assets/images/02-Shadow-A-Very-Special-Girl.webp',
        'lab_bench' => 'assets/images/03-Finished-Prints-Preparation.webp',
        'd3000' => 'assets/images/04-Epson-SureLab-D3000.webp',
        'd860' => 'assets/images/05-Epson-SureLab-D860.webp',
        'p9070' => 'assets/images/06-Epson-SureColor-P9070.webp',
        'mural' => file_exists(public_path('assets/images/07-Shopfront-and-Mural.jpg'))
            ? 'assets/images/07-Shopfront-and-Mural.jpg'
            : 'assets/images/shadow-client-img.png',
        'joblin' => 'assets/images/08-Joblin.webp',
        'monthly' => 'assets/images/09-Shadows-Monthly.webp',
    ];
    $hasImg = function ($key) use ($aboutImages) {
        return !empty($aboutImages[$key]) && file_exists(public_path($aboutImages[$key]));
    };
@endphp

<style>
    body,
    .main-page {
        background-color: #FFFFFF !important;
    }

    .about-v3-page {
        --eucalyptus: #506B5B;
        --deep-eucalyptus: #354D40;
        --warm-ivory: #FAF7F0;
        --pale-eucalyptus: #E3EAE4;
        --dusty-pink: #E1B1BA;
        --charcoal: #303632;
        --muted-text: #4F5852;
        background-color: #FFFFFF;
        color: var(--charcoal);
        font-family: 'Figtree', 'DM Sans', sans-serif;
        margin-top: 0 !important;
    }

    .about-v3-container {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
        padding: 0 clamp(20px, 5vw, 96px);
    }

    /* Hero Banner */
    .about-v3-hero {
        background-color: var(--eucalyptus);
        color: #FFFFFF;
        padding: 46px 0 48px;
    }

    .about-v3-eyebrow {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 10px;
    }

    .about-v3-hero h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: clamp(34px, 3.6vw, 52px);
        font-weight: 400;
        line-height: 1.1;
        color: #FAF9F5;
        margin: 0 0 12px;
    }

    .about-v3-hero-sub {
        font-size: clamp(16px, 1.4vw, 20px);
        color: var(--dusty-pink);
        font-weight: 500;
        margin: 0;
        max-width: 780px;
    }

    /* Section Spacing */
    .about-v3-section {
        padding: 54px 0;
        border-bottom: 1px solid #ECE7DC;
    }

    .about-v3-section--ivory {
        background-color: var(--warm-ivory);
    }

    .about-v3-section:last-of-type {
        border-bottom: none;
    }

    .about-v3-sec-eyebrow {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: #87374D;
        margin-bottom: 8px;
    }

    .about-v3-h2 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: clamp(28px, 2.6vw, 38px);
        font-weight: 400;
        line-height: 1.15;
        color: #292725;
        margin: 0 0 16px;
    }

    .about-v3-lead {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 20px;
        color: #87374D;
        margin: 0 0 14px;
    }

    .about-v3-p {
        font-size: 16.5px;
        line-height: 1.68;
        color: var(--muted-text);
        margin: 0 0 14px;
    }

    .about-v3-p:last-child {
        margin-bottom: 0;
    }

    /* Framed Images */
    .about-v3-frame {
        background-color: var(--warm-ivory);
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 10px;
        box-shadow: 0 14px 34px rgba(48, 54, 50, 0.08);
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .about-v3-frame:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 40px rgba(48, 54, 50, 0.14);
    }

    .about-v3-frame img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 10px;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .about-v3-frame:hover img {
        transform: scale(1.02);
    }

    .about-v3-frame--portrait img {
        max-height: 500px;
        object-fit: cover;
        object-position: center;
    }

    /* Local Heritage Mural Showcase */
    .about-v3-mural-wrap {
        margin-top: 22px;
        width: 100%;
    }

    .about-v3-mural-media {
        width: 100%;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(228, 222, 201, 0.9);
        box-shadow: 0 14px 34px rgba(48, 54, 50, 0.12);
        background-color: var(--warm-ivory);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .about-v3-mural-media:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 40px rgba(48, 54, 50, 0.16);
    }

    .about-v3-mural-media img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
        transition: transform 0.35s ease;
    }

    .about-v3-mural-media:hover img {
        transform: scale(1.015);
    }

    .about-v3-preview-pill {
        position: absolute;
        right: 20px;
        bottom: 20px;
        background: rgba(48, 54, 50, 0.84);
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(4px);
    }

    .about-v3-caption {
        font-size: 13px;
        color: #66706A;
        margin-top: 10px;
        text-align: center;
    }

    /* Checklist */
    .about-v3-checklist {
        list-style: none;
        padding: 0;
        margin: 18px 0 22px;
        display: grid;
        gap: 10px;
    }

    .about-v3-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 16px;
        color: var(--charcoal);
        line-height: 1.5;
    }

    .about-v3-checklist li i {
        color: var(--eucalyptus);
        margin-top: 4px;
        font-size: 15px;
    }

    /* Buttons */
    .about-v3-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: var(--eucalyptus);
        color: #FFFFFF !important;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 13px 26px;
        border-radius: 5px;
        border: 1px solid var(--eucalyptus);
        text-decoration: none;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .about-v3-btn:hover {
        background-color: var(--deep-eucalyptus);
        border-color: var(--deep-eucalyptus);
        color: #FFFFFF !important;
    }

    .about-v3-btn--white {
        background-color: #FAF9F5;
        color: var(--deep-eucalyptus) !important;
        border-color: #FAF9F5;
    }

    .about-v3-btn--white:hover {
        background-color: var(--pale-eucalyptus);
        border-color: var(--pale-eucalyptus);
        color: var(--deep-eucalyptus) !important;
    }

    /* Epson Equipment Grid */
    .about-v3-equip-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin: 26px 0 28px;
    }

    .about-v3-equip-card {
        background-color: var(--warm-ivory);
        border: 1px solid #E5DFD2;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .about-v3-equip-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(48, 54, 50, 0.10);
        border-color: rgba(80, 107, 91, 0.45);
    }

    .about-v3-equip-img-wrap {
        background: #FFFFFF;
        border-radius: 8px;
        padding: 14px;
        height: 210px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        overflow: hidden;
    }

    .about-v3-equip-img-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.35s ease;
    }

    .about-v3-equip-card:hover .about-v3-equip-img-wrap img {
        transform: scale(1.05);
    }

    [data-about-preview] {
        cursor: pointer;
    }

    /* Clean Lightbox Overlay */
    .about-v3-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999999;
        background: rgba(20, 26, 22, 0.88);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .about-v3-lightbox.is-open {
        display: flex;
    }

    .about-v3-lightbox-dialog {
        position: relative;
        max-width: min(1040px, 94vw);
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .about-v3-lightbox-close {
        position: absolute;
        top: -14px;
        right: -14px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.85);
        background: #354D40;
        color: #FFFFFF;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        z-index: 2;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .about-v3-lightbox-close:hover {
        background: #506B5B;
        transform: scale(1.06);
    }

    .about-v3-lightbox-img {
        max-width: 100%;
        max-height: 80vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 10px;
        background: #FAF7F0;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        display: block;
    }

    .about-v3-lightbox-caption {
        margin-top: 12px;
        color: #FAF9F5;
        font-size: 14.5px;
        text-align: center;
        max-width: 720px;
    }

    @media (max-width: 767px) {
        .about-v3-lightbox-close {
            top: -10px;
            right: -6px;
            width: 36px;
            height: 36px;
            font-size: 18px;
        }
    }

    .about-v3-equip-card h3 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 20px;
        color: #292725;
        margin: 0;
    }

    /* Joblin Eucalyptus Feature Card */
    .about-v3-joblin-card {
        background-color: var(--eucalyptus);
        color: #FFFFFF;
        border-radius: 16px;
        padding: 36px 40px;
    }

    .about-v3-joblin-card .about-v3-h2 {
        color: #FFFFFF;
    }

    .about-v3-joblin-card .about-v3-p {
        color: rgba(255, 255, 255, 0.92);
    }

    .about-v3-joblin-photo {
        background: #FAF7F0;
        border: 1px solid rgba(250, 247, 240, 0.85);
        border-radius: 14px;
        padding: 6px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.24);
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .about-v3-joblin-photo:hover {
        transform: translateY(-2px);
        box-shadow: 0 22px 46px rgba(0, 0, 0, 0.30);
    }

    .about-v3-joblin-photo img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        display: block;
        transition: transform 0.35s ease;
    }

    .about-v3-joblin-photo:hover img {
        transform: scale(1.02);
    }

    /* Info Cards */
    .about-v3-info-card {
        background-color: var(--warm-ivory);
        border: 1px solid #E5DFD2;
        border-radius: 14px;
        padding: 32px 34px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .about-v3-contact-link {
        color: var(--deep-eucalyptus);
        font-weight: 600;
        text-decoration: underline;
    }

    .about-v3-contact-link:hover {
        color: #87374D;
    }

    @media (max-width: 991px) {
        .about-v3-equip-grid {
            grid-template-columns: 1fr;
        }
        .about-v3-joblin-card {
            padding: 26px 22px;
        }
    }
</style>

<div class="about-v3-page">
    <!-- Hero Banner -->
    <section class="about-v3-hero">
        <div class="about-v3-container">
            <div class="about-v3-eyebrow">GLENREAGH, NSW &bull; OUR STORY</div>
            <h1>About Shadows Affordable Memories</h1>
            <p class="about-v3-hero-sub">Professional Photo Printing &amp; Community Art, History &amp; Creative Gallery</p>
        </div>
    </section>

    <!-- Our Story – How It All Began -->
    <section class="about-v3-section">
        <div class="about-v3-container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-{{ $hasImg('behind_story') ? '6' : '12' }}">
                    <div class="about-v3-sec-eyebrow">EST. 2022</div>
                    <h2 class="about-v3-h2">Our Story &ndash; How It All Began</h2>
                    <p class="about-v3-p">In 2022, my husband John and I established Shadows Photo Printing with a simple aim &ndash; to support the photography and digital scrapbooking communities across Australia by providing quality printing at affordable prices without compromising on quality.</p>
                    <p class="about-v3-p">As photographers ourselves, we understand the importance of having a printing lab that respects your creative work and understands your needs.</p>
                    <p class="about-v3-p">As our business continued to grow, our daughter-in-law Alysha joined us, and we have since expanded our printing services to New Zealand.</p>
                    <p class="about-v3-p">Today, we trade as <strong>Shadows Affordable Memories</strong>, bringing together our passion for photography, printing, creativity, local history and community. While our business has evolved, the values we started with remain the same.</p>
                </div>
                @if($hasImg('behind_story'))
                <div class="col-lg-6">
                    <div class="about-v3-frame" role="button" tabindex="0" aria-label="Preview Behind Our Story artwork" data-about-preview="{{ asset($aboutImages['behind_story']) }}" data-about-caption="Behind Our Story — Terri, John and Shadow tribute artwork">
                        <img src="{{ asset($aboutImages['behind_story']) }}" alt="Behind Our Story — Terri, John and Shadow tribute artwork" loading="lazy">
                    </div>
                    <div class="about-v3-caption">Behind Our Story &mdash; Terri, John and Shadow tribute artwork</div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- The Story Behind Our Name -->
    <section class="about-v3-section about-v3-section--ivory">
        <div class="about-v3-container">
            <div class="row align-items-center g-4 g-lg-5">
                @if($hasImg('shadow_tribute'))
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="about-v3-frame" role="button" tabindex="0" aria-label="Preview Shadow tribute artwork" data-about-preview="{{ asset($aboutImages['shadow_tribute']) }}" data-about-caption="Shadow — A Very Special Girl tribute artwork">
                        <img src="{{ asset($aboutImages['shadow_tribute']) }}" alt="Shadow — A Very Special Girl tribute artwork" loading="lazy">
                    </div>
                    <div class="about-v3-caption">Shadow &mdash; A Very Special Girl tribute artwork</div>
                </div>
                @endif
                <div class="col-lg-{{ $hasImg('shadow_tribute') ? '6' : '12' }} order-1 order-lg-2">
                    <div class="about-v3-sec-eyebrow">IN LOVING MEMORY</div>
                    <h2 class="about-v3-h2">The Story Behind Our Name</h2>
                    <p class="about-v3-p">The name <strong>Shadows</strong> holds a special place in our hearts. Our business was named after <strong>Shadow</strong>, our much-loved Staffy, who was a very special part of our family.</p>
                    <p class="about-v3-p">In 2025, we sadly said goodbye to Shadow, but her memory continues to live on through Shadows Affordable Memories. Her love, loyalty and gentle spirit remind us why preserving memories is so important.</p>
                    <p class="about-v3-p">Like so many of our customers, we understand just how precious photographs become when they are all we have left of someone we love.</p>
                    <p class="about-v3-p"><strong>Shadow will always be part of the Shadows Family.</strong></p>
                </div>
            </div>
        </div>
    </section>

    <!-- From Your File to Your Finished Print -->
    <section class="about-v3-section">
        <div class="about-v3-container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-{{ $hasImg('lab_bench') ? '7' : '12' }}">
                    <div class="about-v3-sec-eyebrow">OUR PRINT CARE</div>
                    <h2 class="about-v3-h2">From Your File to Your Finished Print</h2>
                    <p class="about-v3-lead">You do the editing. We&rsquo;ll do the printing.</p>
                    <p class="about-v3-p">We understand the time, effort and creativity that goes into capturing photographs and creating digital scrapbook pages. Whether you&rsquo;re a photographer preparing images for an exhibition, a camera club member entering a competition or a digital scrapbooker completing an album, we respect your finished work.</p>

                    <ul class="about-v3-checklist">
                        <li><i class="fa-solid fa-circle-check"></i><span>We individually check every image before printing.</span></li>
                        <li><i class="fa-solid fa-circle-check"></i><span>We do not automatically edit, enhance or adjust your images.</span></li>
                        <li><i class="fa-solid fa-circle-check"></i><span>All printing is completed in-house at our Glenreagh premises.</span></li>
                        <li><i class="fa-solid fa-circle-check"></i><span>We inspect your finished prints before packing your order.</span></li>
                    </ul>

                    <p class="about-v3-p">If you&rsquo;re unsure whether your image will fit a particular print size or need assistance, we&rsquo;re only a phone call away. When you contact Shadows, you&rsquo;re speaking directly with the people who look after your printing.</p>

                    <div class="mt-4">
                        <a href="{{ url('photo-printing-guide') }}" class="about-v3-btn">Photo Printing Guide</a>
                    </div>
                </div>
                @if($hasImg('lab_bench'))
                <div class="col-lg-5">
                    <div class="about-v3-frame about-v3-frame--portrait" role="button" tabindex="0" aria-label="Preview Finished Prints Preparation photo" data-about-preview="{{ asset($aboutImages['lab_bench']) }}" data-about-caption="Finished customer prints on the preparation bench in the Glenreagh print lab">
                        <img src="{{ asset($aboutImages['lab_bench']) }}" alt="Finished customer prints on the preparation bench in the Glenreagh print lab" loading="lazy">
                    </div>
                    <div class="about-v3-caption">Printed in-house and carefully prepared for packing at our Glenreagh print lab.</div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Our Printing Equipment -->
    <section class="about-v3-section about-v3-section--ivory">
        <div class="about-v3-container">
            <div class="about-v3-sec-eyebrow">PRECISION LAB EQUIPMENT</div>
            <h2 class="about-v3-h2">Our Printing Equipment</h2>
            <p class="about-v3-p" style="max-width: 780px;">We use professional Epson printing equipment to produce our photographic prints, digital scrapbook pages, enlargements, posters and canvas prints.</p>

            <div class="about-v3-equip-grid">
                <div class="about-v3-equip-card" @if($hasImg('d3000')) role="button" tabindex="0" aria-label="Preview Epson SureLab D3000" data-about-preview="{{ asset($aboutImages['d3000']) }}" data-about-caption="Epson SureLab D3000" @endif>
                    @if($hasImg('d3000'))
                    <div class="about-v3-equip-img-wrap">
                        <img src="{{ asset($aboutImages['d3000']) }}" alt="Epson SureLab D3000" loading="lazy">
                    </div>
                    @endif
                    <h3>Epson SureLab D3000</h3>
                </div>
                <div class="about-v3-equip-card" @if($hasImg('d860')) role="button" tabindex="0" aria-label="Preview Epson SureLab D860" data-about-preview="{{ asset($aboutImages['d860']) }}" data-about-caption="Epson SureLab D860" @endif>
                    @if($hasImg('d860'))
                    <div class="about-v3-equip-img-wrap">
                        <img src="{{ asset($aboutImages['d860']) }}" alt="Epson SureLab D860" loading="lazy">
                    </div>
                    @endif
                    <h3>Epson SureLab D860</h3>
                </div>
                <div class="about-v3-equip-card" @if($hasImg('p9070')) role="button" tabindex="0" aria-label="Preview Epson SureColor P9070" data-about-preview="{{ asset($aboutImages['p9070']) }}" data-about-caption="Epson SureColor P9070" @endif>
                    @if($hasImg('p9070'))
                    <div class="about-v3-equip-img-wrap">
                        <img src="{{ asset($aboutImages['p9070']) }}" alt="Epson SureColor P9070" loading="lazy">
                    </div>
                    @endif
                    <h3>Epson SureColor P9070</h3>
                </div>
            </div>

            <p class="about-v3-p" style="max-width: 820px;">Our Epson SureLab photographic printers have been professionally calibrated and use <strong>ICC colour management</strong> to help achieve accurate and consistent colour reproduction.</p>
            <p class="about-v3-p" style="max-width: 820px;">From a single photograph to a large printing order, our commitment to quality and personal service remains the same.</p>
            <div class="mt-4">
                <a href="{{ url('shop') }}" class="about-v3-btn">View Our Printing Services</a>
            </div>
        </div>
    </section>

    <!-- Community Gallery & Mural -->
    <section class="about-v3-section">
        <div class="about-v3-container">
            <div class="row align-items-start g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="about-v3-sec-eyebrow">GLENREAGH COMMUNITY</div>
                    <h2 class="about-v3-h2">Our Community Art, History &amp; Creative Gallery</h2>
                    <p class="about-v3-p">Our Community Art, History &amp; Creative Gallery brings together our love of photography, creativity, local history and the community we call home.</p>
                    <p class="about-v3-p">We&rsquo;re proud to provide a space where local artists, photographers, creators and makers can display and sell their work. From original artwork and photography to handmade clothing, leatherwork, woodwork, handcrafted gifts and locally made creations, every piece has a story behind it.</p>
                    <p class="about-v3-p">Every purchase helps support the talented people and small businesses within our community. Whether you&rsquo;re collecting your photographs, choosing a thoughtful gift or simply browsing, we&rsquo;d love you to pop in.</p>

                    <h3 class="about-v3-h2 mt-4" style="font-size: 26px;">Are You a Local Artist or Creator?</h3>
                    <p class="about-v3-p">If you&rsquo;re a local artist, photographer, creator or maker interested in displaying and selling your work in our gallery, we&rsquo;d love to hear from you. Please contact us to discuss your creations and whether our space would suit your work.</p>
                    <div class="mt-3">
                        <a href="{{ url('contact-us') }}" class="about-v3-btn">Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-v3-sec-eyebrow">LOCAL HERITAGE</div>
                    <h2 class="about-v3-h2">A Mural That Tells Our Story</h2>
                    <p class="about-v3-p">The mural on the front of our shop celebrates the history, heritage and heart of Glenreagh. Inspired and designed by the Shadows Family, the mural was brought to life by talented local artist <strong>Honi Reifler</strong>, who is also part of the Glenreagh Memorial Museum.</p>
                    <p class="about-v3-p">Working alongside Honi and the museum, we created a tribute to Glenreagh&rsquo;s rich timber and railway heritage, featuring our local steam train, affectionately known as <strong>Betty</strong>, and the <strong>Dorrigo tunnel</strong>.</p>
                    <p class="about-v3-p">The mural also pays tribute to <strong>Shadow</strong>, bringing together our family story and our connection to Glenreagh. We hope you&rsquo;ll take a moment to enjoy it and discover some of the stories behind our little country town.</p>
                    @if($hasImg('mural'))
                    <figure class="about-v3-mural-wrap mb-0">
                        <div class="about-v3-mural-media" role="button" tabindex="0" aria-label="Preview Shadows shopfront and mural" data-about-preview="{{ asset($aboutImages['mural']) }}" data-about-caption="Shadows Affordable Memories shopfront and mural">
                            <img src="{{ asset($aboutImages['mural']) }}" alt="Shadows Affordable Memories shopfront and mural" loading="lazy">
                        </div>
                        <figcaption class="about-v3-caption">Shadows Affordable Memories shopfront and mural</figcaption>
                    </figure>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- And Then There's Joblin! -->
    <section class="about-v3-section">
        <div class="about-v3-container">
            <div class="about-v3-joblin-card">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-{{ $hasImg('joblin') ? '7' : '12' }}">
                        <div class="about-v3-eyebrow">THE OFFICE BOSS</div>
                        <h2 class="about-v3-h2">And Then There&rsquo;s Joblin!</h2>
                        <p class="about-v3-p">Joblin might think she&rsquo;s running the business these days, but those who knew Shadow will know who the real boss will always be!</p>
                        <p class="about-v3-p">You may have already come across Joblin on our social media pages or through her very own <em>Joblin&rsquo;s Corner</em> in Shadows Monthly.</p>
                        <p class="about-v3-p">Alongside <strong>Mr Bojangles</strong>, our sulphur-crested cockatoo, and <strong>Mack</strong>, our kelpie cross border collie, there&rsquo;s always a little fun and mischief along the way.</p>
                    </div>
                    @if($hasImg('joblin'))
                    <div class="col-lg-5">
                        <div class="about-v3-joblin-photo" role="button" tabindex="0" aria-label="Preview Joblin photo" data-about-preview="{{ asset($aboutImages['joblin']) }}" data-about-caption="Joblin – Management is exhausting!">
                            <img src="{{ asset($aboutImages['joblin']) }}" alt="Joblin lying down against a black background with her paws stretched out" loading="lazy">
                        </div>
                        <div class="about-v3-caption" style="color: rgba(255,255,255,0.85);">Joblin &ndash; Management is exhausting!</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Discover Shadows Monthly -->
    <section class="about-v3-section about-v3-section--ivory">
        <div class="about-v3-container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-{{ $hasImg('monthly') ? '5' : '12' }}">
                    <div class="about-v3-sec-eyebrow">FROM THE STUDIO</div>
                    <h2 class="about-v3-h2">Discover Shadows Monthly</h2>
                    <p class="about-v3-p">Each month, we share photography inspiration, creative ideas and helpful printing advice to encourage people throughout Australia and New Zealand to print their photographs and preserve their memories.</p>
                    <p class="about-v3-p">You&rsquo;ll also discover what&rsquo;s happening behind the scenes at Shadows, meet some of our local creators and catch up with <em>Joblin&rsquo;s Corner</em>.</p>
                    <div class="mt-4">
                        <a href="{{ route('shadows-monthly') }}" class="about-v3-btn">Read Shadows Monthly</a>
                    </div>
                </div>
                @if($hasImg('monthly'))
                <div class="col-lg-7">
                    <div class="about-v3-mural-media" role="button" tabindex="0" aria-label="Preview Shadows Monthly graphic" data-about-preview="{{ asset($aboutImages['monthly']) }}" data-about-caption="Shadows Monthly welcome graphic featuring Terri and Joblin">
                        <img src="{{ asset($aboutImages['monthly']) }}" alt="Shadows Monthly welcome graphic featuring Terri and Joblin" loading="lazy">
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Printing & Delivery + Can I Visit? -->
    <section class="about-v3-section">
        <div class="about-v3-container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="about-v3-info-card">
                        <div>
                            <div class="about-v3-sec-eyebrow">AUSTRALIA &amp; NEW ZEALAND</div>
                            <h2 class="about-v3-h2">Printing and Delivery Throughout Australia &amp; New Zealand</h2>
                            <p class="about-v3-p">From our little corner of Glenreagh, we proudly print and send orders throughout Australia and New Zealand.</p>
                            <p class="about-v3-p">Our standard processing time is <strong>1&ndash;4 business days</strong>, depending on the size and complexity of your order. Delivery times are additional. Free in-store collection is also available.</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ url('contact-us#shipping-delivery') }}" class="about-v3-btn">Shipping &amp; Delivery</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-v3-info-card">
                        <div>
                            <div class="about-v3-sec-eyebrow">VISIT US</div>
                            <h2 class="about-v3-h2">Can I Visit?</h2>
                            <p class="about-v3-p">Absolutely! Our printing lab and community gallery share the same premises in the little country town of Glenreagh, in the Clarence Valley, part of the Northern Rivers region of NSW.</p>
                            <p class="about-v3-p mb-2">
                                <strong>Shadows Affordable Memories</strong><br>
                                Community Art, History &amp; Creative Gallery<br>
                                21 Boundary Street, Glenreagh NSW 2450
                            </p>
                            <p class="about-v3-p mb-2">
                                Phone: <a href="tel:+61266029424" class="about-v3-contact-link">02 6602 9424</a><br>
                                Email: <a href="mailto:shadowsphotoprinting@outlook.com" class="about-v3-contact-link">shadowsphotoprinting@outlook.com</a>
                            </p>
                            <p class="about-v3-p">We&rsquo;d love to welcome you to our little corner of Glenreagh.</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ url('contact-us') }}" class="about-v3-btn">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Image Lightbox Preview -->
<div class="about-v3-lightbox" id="aboutLightbox" role="dialog" aria-modal="true" aria-labelledby="aboutLightboxCaption">
    <div class="about-v3-lightbox-dialog">
        <button type="button" class="about-v3-lightbox-close" id="aboutLightboxClose" aria-label="Close preview">&times;</button>
        <img src="" alt="" class="about-v3-lightbox-img" id="aboutLightboxImg">
        <div class="about-v3-lightbox-caption" id="aboutLightboxCaption"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var lightbox = document.getElementById('aboutLightbox');
        var lightboxImg = document.getElementById('aboutLightboxImg');
        var lightboxCap = document.getElementById('aboutLightboxCaption');
        var lightboxClose = document.getElementById('aboutLightboxClose');
        var triggers = document.querySelectorAll('[data-about-preview]');

        if (!lightbox || !lightboxImg || !triggers.length) return;

        var openLightbox = function(src, caption) {
            if (!src) return;
            lightboxImg.src = src;
            lightboxImg.alt = caption || 'Image Preview';
            if (lightboxCap) {
                lightboxCap.textContent = caption || '';
            }
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        };

        var closeLightbox = function() {
            lightbox.classList.remove('is-open');
            lightboxImg.src = '';
            document.body.style.overflow = '';
        };

        triggers.forEach(function(el) {
            el.addEventListener('click', function() {
                openLightbox(el.getAttribute('data-about-preview'), el.getAttribute('data-about-caption'));
            });
            el.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openLightbox(el.getAttribute('data-about-preview'), el.getAttribute('data-about-caption'));
                }
            });
        });

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    });
</script>
@endsection
