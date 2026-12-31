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

    .featured-pro {
        background: #FAF7F0;
        padding: 40px 0 76px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
    }

    .featured-pro .container-v3 {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
    }

    /* Hero */
    .featured-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
        min-height: 185px;
        background: linear-gradient(135deg, #506B5B 0%, #354D40 100%);
        border-bottom: 3px solid #E1B1BA;
        border-radius: 16px;
        padding: 30px 40px;
        margin-bottom: 28px;
        box-shadow: 0 14px 34px rgba(20, 26, 22, 0.10);
    }

    .featured-hero-left {
        flex: 1 1 auto;
        min-width: 0;
    }

    .featured-hero-eyebrow {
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

    .featured-hero h1 {
        font-family: 'Marcellus', Georgia, serif;
        color: #FFFFFF !important;
        font-size: 38px;
        font-weight: 400;
        margin: 0 0 8px 0;
        line-height: 1.18;
    }

    .featured-hero p {
        color: #DCE7E0;
        font-size: 16.5px;
        margin: 0;
        line-height: 1.5;
    }

    .featured-hero-visual {
        flex: 0 0 auto;
        width: 130px;
        height: 110px;
        border-radius: 14px;
        overflow: hidden;
        border: 1.5px solid rgba(220, 231, 224, 0.35);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
    }

    .featured-hero-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    /* Intro & Image Cards */
    .featured-intro {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 32px 34px;
        height: 100%;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        transition: border-color 0.2s ease;
    }

    .featured-intro:hover {
        border-color: #E1B1BA;
    }

    .shape-divider {
        width: 56px;
        height: 3px;
        border-radius: 999px;
        background: #506B5B;
        margin-bottom: 18px;
    }

    .featured-intro p,
    .featured-card p {
        color: #303632;
        font-size: 15.5px;
        line-height: 1.7;
        margin: 0 0 14px 0;
    }

    .featured-intro p:last-child,
    .featured-card p:last-child {
        margin-bottom: 0;
    }

    .featured-image {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 16px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        transition: border-color 0.25s ease;
    }

    .featured-image:hover {
        border-color: #E1B1BA;
    }

    .featured-image-frame {
        width: 100%;
        height: 100%;
        min-height: 320px;
        overflow: hidden;
        border-radius: 10px;
        border: 1px solid #E4DEC9;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .featured-image:hover .featured-image-frame {
        border-color: #E1B1BA;
        box-shadow: 0 12px 26px rgba(53, 77, 64, 0.14);
    }

    .featured-image-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .featured-image:hover .featured-image-frame img {
        transform: scale(1.04);
    }

    /* Section Cards */
    .featured-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 32px 34px;
        margin-top: 24px;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        transition: border-color 0.2s ease;
    }

    .featured-card:hover {
        border-color: #E1B1BA;
    }

    .featured-card h2 {
        font-family: 'Marcellus', Georgia, serif;
        color: #1F4A37;
        font-size: 27px;
        font-weight: 400;
        margin: 0 0 16px 0;
        line-height: 1.25;
    }

    /* Photographers Table */
    .pro-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
    }

    .pro-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
        margin: 0;
    }

    .pro-table th,
    .pro-table td {
        border-bottom: 1px solid #EFECE2;
        padding: 13px 16px;
        color: #303632;
        font-size: 14.5px;
        line-height: 1.5;
        vertical-align: middle;
    }

    .pro-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pro-table tbody tr:hover {
        background-color: #FAF7F0;
    }

    .pro-table th {
        color: #1F4A37;
        font-weight: 700;
        background: #FAF7F0;
        border-bottom: 1.5px solid #E4DEC9;
        text-transform: uppercase;
        font-size: 12.5px;
        letter-spacing: 0.6px;
        white-space: nowrap;
    }

    .pro-table td:first-child {
        font-weight: 600;
        color: #1F2421;
        white-space: nowrap;
    }

    .v3-pro-name-cell {
        display: inline-flex;
        align-items: center;
        gap: 11px;
    }

    .v3-pro-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid #C8D2CB;
        flex-shrink: 0;
        background: #FAF7F0;
    }

    .v3-pro-avatar-fallback {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #E9F2EC;
        border: 1.5px solid #C8D2CB;
        color: #1F4A37;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .v3-cat-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .v3-cat-badge {
        display: inline-block;
        background: #E9F2EC;
        color: #1F4A37;
        border: 1px solid #C8D2CB;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.35;
    }

    .v3-pro-web-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #506B5B !important;
        text-decoration: underline !important;
        font-weight: 500;
        white-space: nowrap;
        max-width: 240px;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: color 0.2s ease;
    }

    .v3-pro-web-link:hover {
        color: #9C5363 !important;
    }

    .featured-thanks-card {
        padding: 24px 32px;
    }

    /* Pagination */
    .featured-card .pagination {
        margin: 18px 0 0;
        gap: 6px;
        flex-wrap: wrap;
    }

    .featured-card .page-item .page-link {
        color: #354D40;
        border: 1px solid #E4DEC9;
        background: #FFFFFF;
        border-radius: 8px;
        padding: 7px 13px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .featured-card .page-item .page-link:hover {
        background: #FAF7F0;
        border-color: #506B5B;
    }

    .featured-card .page-item.active .page-link {
        background: #506B5B;
        border-color: #506B5B;
        color: #FFFFFF;
    }

    .featured-card .page-item.disabled .page-link {
        color: #9CA39F;
        background: #FAF7F0;
    }

    /* CTA Button */
    .cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 16px;
        background: #506B5B;
        border: 1px solid #506B5B;
        color: #FFFFFF !important;
        border-radius: 8px;
        padding: 13px 26px;
        font-size: 14.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .cta-btn:hover {
        background: #354D40;
        border-color: #354D40;
        color: #FFFFFF !important;
    }

    /* Tablet */
    @media (max-width: 991px) {
        .featured-hero {
            padding: 32px 30px;
            min-height: 195px;
        }
        .featured-hero h1 {
            font-size: 31px;
        }
        .featured-hero-visual {
            width: 108px;
            height: 108px;
        }
        .featured-image-frame {
            aspect-ratio: 4 / 3;
            min-height: 0;
        }
    }

    /* Mobile */
    @media (max-width: 767px) {
        .featured-pro {
            padding: 28px 0 52px;
        }
        .featured-pro .container-v3 {
            padding: 0 18px;
        }
        .featured-hero {
            flex-direction: column;
            align-items: flex-start;
            min-height: auto;
            padding: 28px 22px;
            margin-bottom: 22px;
            gap: 16px;
        }
        .featured-hero h1 {
            font-size: 28px;
        }
        .featured-hero-visual {
            display: none;
        }
        .featured-intro,
        .featured-card {
            padding: 24px 20px;
        }
        .featured-card h2 {
            font-size: 23px;
        }
    }

    @media (max-width: 480px) {
        .featured-pro {
            padding: 22px 0 42px;
        }
        .featured-hero {
            padding: 24px 18px;
            border-radius: 12px;
        }
        .featured-hero h1 {
            font-size: 24px;
        }
        .featured-hero p {
            font-size: 15px;
        }
        .featured-intro,
        .featured-card {
            padding: 20px 18px;
            border-radius: 12px;
        }
        .featured-intro p,
        .featured-card p {
            font-size: 15px;
            line-height: 1.6;
        }
        .featured-card h2 {
            font-size: 21px;
        }
        .cta-btn {
            width: 100%;
            font-size: 14px;
        }
    }
</style>
@endsection

@section('content')
<section class="featured-pro">
    <div class="container-v3">
        <div class="featured-hero">
            <div class="featured-hero-left">
                <span class="featured-hero-eyebrow">Photography Community</span>
                <h1>Meet Our Shadows Pro Circle Photographers</h1>
                <p>Supporting Photographers Across Australia</p>
            </div>
            <div class="featured-hero-visual">
                <img src="{{ asset('assets/images/SBAs4.jpg') }}" alt="Outdoor photographer in action">
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <div class="featured-intro">
                    <div class="shape-divider"></div>
                    <p>At Shadows Affordable Memories, we’re proud to work alongside a community of photographers from across Australia.</p>
                    <p>These are the photographers behind the images you see across our website, social media, and printed products.</p>
                    <p>Their work is captured with care, creativity, and passion — and we have the privilege of helping bring those moments to life through print.</p>
                    <p>Every photo print and ready-to-hang canvas is produced right here in Australia, by photographers who understand how much your images matter.</p>
                    <p>If you’ve ever found yourself drawn to the images on our website or products, there’s a good chance you’re seeing the work of one of our Shadows Pro Circle photographers.</p>
                    <p>Each image tells a story... and through print, those stories become something you can hold onto and enjoy every day.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="featured-image">
                    <div class="featured-image-frame">
                        <img src="{{ asset('assets/images/onemeet.jpg') }}" alt="Shadows Pro Circle Photographers">
                    </div>
                </div>
            </div>
        </div>

        <div class="featured-card">
            <div class="shape-divider"></div>
            <h2>Our Shadows Pro Circle Photographers</h2>
            <div class="pro-table-wrap">
                <table class="pro-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Photography Category</th>
                            <th>Website</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ambassadors as $ambassador)
                        @php
                            $specialties = is_string($ambassador->specialty) ? explode(',', $ambassador->specialty) : [];
                            $specialtyLabels = [];
                            foreach ($specialties as $s) {
                                $s = trim($s);
                                if (isset($specialtyMap[$s])) {
                                    $specialtyLabels[] = $specialtyMap[$s];
                                }
                            }
                            if ($ambassador->other_specialty) {
                                $specialtyLabels[] = $ambassador->other_specialty;
                            }
                            $profileImg = $ambassador->user?->image ?: ($fallbackImagesByEmail[$ambassador->email] ?? null);
                            $hasProfileImg = !empty($profileImg) && file_exists(public_path($profileImg));
                            $nameParts = preg_split('/\s+/', trim((string) $ambassador->name));
                            $initials = '';
                            if (!empty($nameParts[0])) {
                                $initials .= mb_substr($nameParts[0], 0, 1);
                            }
                            if (!empty($nameParts[1])) {
                                $initials .= mb_substr($nameParts[1], 0, 1);
                            }
                        @endphp
                        <tr>
                            <td>
                                <div class="v3-pro-name-cell">
                                    @if($hasProfileImg)
                                        <img src="{{ asset($profileImg) }}" alt="{{ $ambassador->name }}" class="v3-pro-avatar">
                                    @else
                                        <span class="v3-pro-avatar-fallback" aria-hidden="true">{{ $initials ?: 'P' }}</span>
                                    @endif
                                    <span>{{ $ambassador->name }}</span>
                                </div>
                            </td>
                            <td>{{ $ambassador->location }}</td>
                            <td>
                                @if(count($specialtyLabels))
                                    <div class="v3-cat-list">
                                        @foreach($specialtyLabels as $label)
                                            <span class="v3-cat-badge">{{ $label }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($ambassador->website)
                                    @php
                                        $rawUrl = trim($ambassador->website);
                                        $hrefUrl = preg_match('#^https?://#i', $rawUrl) ? $rawUrl : 'https://' . $rawUrl;
                                        $displayUrl = preg_replace('#^https?://(www\.)?#i', '', rtrim($rawUrl, '/'));
                                    @endphp
                                    <a href="{{ $hrefUrl }}" target="_blank" rel="noopener noreferrer" class="v3-pro-web-link" title="{{ $rawUrl }}">
                                        <span>{{ $displayUrl }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;" aria-hidden="true"></i>
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:#6B726E; padding: 24px 16px;">No photographers listed yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $ambassadors->links('pagination::bootstrap-4') }}
        </div>

        <div class="featured-card">
            <div class="shape-divider"></div>
            <h2>Interested in Joining the Shadows Pro Circle?</h2>
            <p>If you're a photographer who believes your images deserve to be printed, we would love to hear from you.</p>
            <p>The Shadows Pro Circle is a supportive community for photographers across Australia who care about how their work is printed and presented.</p>
            <p>You can learn more or apply here:</p>
            <a class="cta-btn" href="{{ route('apply-form') }}">Apply to Join the Shadows Pro Circle</a>
        </div>

        <div class="featured-card featured-thanks-card">
            <div class="shape-divider"></div>
            <h2>Thank You to Our Photography Community</h2>
            <p>Every photograph tells a story.</p>
            <p>We’re proud to work alongside photographers who trust us to print their work and help bring those stories to life through printed images.</p>
        </div>
    </div>
</section>
@endsection
