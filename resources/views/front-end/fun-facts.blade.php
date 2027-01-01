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

    /* Hero */
    .v3-guide-hero {
        position: relative;
        width: 100%;
        min-height: 245px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
        background-color: #426354;
        background-image: url("{{ asset('assets/images/hero-print-collection-v3.jpg') }}");
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        border-bottom: 3px solid #E1B1BA;
        padding: 46px 16px;
    }

    .v3-guide-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(66, 99, 84, 0.88) 0%, rgba(45, 70, 59, 0.91) 100%);
        z-index: 0;
    }

    .v3-guide-hero-inner {
        position: relative;
        z-index: 1;
        max-width: 780px;
        margin: 0 auto;
    }

    .v3-guide-eyebrow {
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
        margin-bottom: 12px;
    }

    .v3-guide-hero h1 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 40px;
        font-weight: 400;
        color: #FFFFFF !important;
        margin: 0 0 10px 0;
        line-height: 1.18;
    }

    .v3-guide-hero p {
        font-family: 'Figtree', 'DM Sans', sans-serif;
        font-size: 15.5px;
        color: #EAEFE9;
        margin: 0;
        line-height: 1.6;
    }

    /* Main Section */
    .v3-guide-section {
        background: #FAF7F0;
        padding: 40px 0 68px;
        font-family: 'Figtree', 'DM Sans', sans-serif;
        color: #303632;
    }

    .v3-guide-section .container-v3 {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 clamp(24px, 5vw, 96px);
    }

    /* Quick Jump TOC */
    .v3-guide-toc {
        position: sticky;
        top: var(--v3-header-h, 92px);
        z-index: 1020;
        display: flex;
        align-items: center;
        gap: 14px;
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(6px);
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 10px 18px;
        margin-bottom: 22px;
        box-shadow: 0 8px 22px rgba(20, 26, 22, 0.07);
    }

    .v3-guide-toc-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        color: #506B5B;
        margin: 0;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .v3-guide-toc-links {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 7px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 3px 4px;
        min-width: 0;
        flex: 1 1 auto;
        cursor: grab;
        user-select: none;
    }

    .v3-guide-toc-links.is-dragging {
        cursor: grabbing;
    }

    .v3-toc-arrow {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #E4DEC9;
        background: #FAF7F0;
        color: #426354;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, opacity 0.2s ease;
    }

    .v3-toc-arrow:hover {
        background: #E9F2EC;
        border-color: #426354;
    }

    .v3-toc-arrow[hidden] {
        display: none;
    }

    .v3-guide-toc-links::-webkit-scrollbar {
        display: none;
    }

    .v3-guide-toc-links a {
        display: inline-flex;
        align-items: center;
        height: 30px;
        font-size: 12.5px;
        font-weight: 600;
        color: #1F4A37;
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 999px;
        padding: 0 12px;
        white-space: nowrap;
        flex-shrink: 0;
        text-decoration: none !important;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .v3-guide-toc-links a:hover {
        background: #F5E7E9;
        border-color: #E1B1BA;
        color: #1F4A37;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(45, 70, 59, 0.08);
    }

    .v3-guide-toc-links a.is-active {
        background: #426354;
        border-color: #426354;
        color: #FFFFFF;
        box-shadow: 0 4px 10px rgba(66, 99, 84, 0.18);
    }

    /* Cards */
    .v3-guide-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 30px 34px;
        margin-bottom: 24px;
        box-shadow: 0 10px 28px rgba(20, 26, 22, 0.05);
        scroll-margin-top: calc(var(--v3-header-h, 92px) + 74px);
        transition: border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .v3-guide-card:hover {
        border-color: #D7CEBA;
        box-shadow: 0 12px 30px rgba(20, 26, 22, 0.07);
    }

    /* Printers Grid & Info Block */
    .v3-printer-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin: 12px 0 18px;
    }

    .v3-printer-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 14px 16px;
        transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .v3-printer-card:hover {
        border-color: #E1B1BA;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(66, 99, 84, 0.09);
    }

    .v3-printer-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #E9F2EC;
        color: #426354;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .v3-printer-name {
        font-size: 14.5px;
        font-weight: 700;
        color: #1F4A37;
        margin: 0;
        line-height: 1.35;
    }

    .v3-info-callout {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-left: 4px solid #426354;
        border-radius: 10px;
        padding: 14px 18px;
        margin: 14px 0 14px;
    }

    .v3-info-callout p {
        margin: 0 !important;
    }

    .v3-guide-card:last-child {
        margin-bottom: 0;
    }

    .v3-guide-divider {
        width: 56px;
        height: 3px;
        border-radius: 999px;
        background: #506B5B;
        margin-bottom: 14px;
    }

    .v3-guide-card h2 {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 26px;
        font-weight: 400;
        color: #1F4A37;
        margin: 0 0 14px 0;
        line-height: 1.25;
    }

    .v3-guide-card p {
        color: #303632;
        font-size: 15.5px;
        line-height: 1.7;
        margin: 0 0 12px 0;
    }

    .v3-guide-card p:last-child {
        margin-bottom: 0;
    }

    .v3-guide-subhead {
        color: #354D40 !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        margin: 20px 0 8px 0 !important;
    }

    .v3-guide-card ul,
    .v3-guide-card ol {
        color: #303632;
        margin: 6px 0 16px 20px;
        padding-left: 8px;
        font-size: 15.5px;
        line-height: 1.7;
    }

    .v3-guide-card ul {
        list-style-type: disc;
    }

    .v3-guide-card ol {
        list-style-type: decimal;
    }

    .v3-guide-card li {
        margin-bottom: 5px;
    }

    .v3-guide-card li::marker {
        color: #506B5B;
        font-weight: 600;
    }

    .v3-guide-card a:not(.v3-guide-cta-btn) {
        color: #506B5B;
        text-decoration: underline;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .v3-guide-card a:not(.v3-guide-cta-btn):hover {
        color: #9C5363;
    }

    /* Tables */
    .v3-guide-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        margin: 8px 0 16px;
    }

    .v3-guide-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        background: #FFFFFF;
    }

    .v3-guide-table th,
    .v3-guide-table td {
        padding: 11px 16px;
        border-bottom: 1px solid #EFECE2;
        font-size: 14.5px;
        color: #303632;
        text-align: left;
    }

    .v3-guide-table th {
        background: #426354;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #354D40;
    }

    .v3-guide-table tbody tr:nth-child(even) {
        background-color: #FAF7F0;
    }

    .v3-guide-table tbody tr:last-child td {
        border-bottom: none;
    }

    .v3-guide-table tbody tr:hover {
        background-color: #E9F2EC;
    }

    /* Colour Space Comparison Cards */
    .v3-cs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 16px 0 18px;
    }

    .v3-cs-card {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .v3-cs-card:hover {
        border-color: #E1B1BA;
        box-shadow: 0 8px 20px rgba(45, 70, 59, 0.07);
    }

    .v3-cs-card-preferred {
        background: #F4F8F5;
        border: 1.5px solid #426354;
    }

    .v3-cs-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }

    .v3-cs-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 18px;
        color: #1F4A37;
        margin: 0;
    }

    .v3-cs-badge {
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .v3-cs-badge-pref {
        background: #426354;
        color: #FFFFFF;
    }

    .v3-cs-badge-acc {
        background: #E9F2EC;
        color: #1F4A37;
        border: 1px solid #C8D2CB;
    }

    .v3-cs-badge-no {
        background: #F5E7E9;
        color: #9C5363;
        border: 1px solid #E1B1BA;
    }

    .v3-cs-card p {
        font-size: 14.5px !important;
        line-height: 1.65 !important;
        margin: 0 !important;
    }

    /* File Setup 300 PPI Spec Grid & Code Chips */
    .v3-spec-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin: 14px 0 18px;
    }

    .v3-spec-grid-4 {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .v3-spec-item {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        padding: 13px 14px;
    }

    .v3-spec-label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #506B5B;
        margin-bottom: 4px;
    }

    .v3-spec-value {
        display: block;
        font-size: 14.5px;
        font-weight: 700;
        color: #1F4A37;
    }

    .v3-code-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 8px 0 16px;
    }

    .v3-code-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 13px;
        font-weight: 600;
        color: #1F4A37;
        background: #E9F2EC;
        border: 1px solid #C8D2CB;
        border-radius: 8px;
        padding: 5px 12px;
    }

    /* Warning Callout & Photoshop Steps */
    .v3-warn-callout {
        background: #FDF3F4;
        border: 1px solid #E1B1BA;
        border-left: 4px solid #B45364;
        border-radius: 10px;
        padding: 14px 18px;
        margin: 14px 0 16px;
    }

    .v3-warn-callout p {
        margin: 0 0 8px 0 !important;
    }

    .v3-warn-callout p:last-child {
        margin-bottom: 0 !important;
    }

    .v3-steps-list {
        list-style: none !important;
        margin: 10px 0 18px 0 !important;
        padding: 0 !important;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .v3-steps-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        padding: 11px 14px;
        margin: 0 !important;
        font-size: 14.5px;
    }

    .v3-step-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #426354;
        color: #FFFFFF;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Visual Showcases: DYP, Borders, Bleed, Canvas Edges, Discounts, Checklist */
    .v3-split-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
        gap: 26px;
        align-items: start;
    }

    .v3-visual-panel {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 18px;
    }

    .v3-visual-panel-img {
        width: 100%;
        border-radius: 10px;
        border: 1px solid #E4DEC9;
        overflow: hidden;
        background: #FFFFFF;
        margin-bottom: 14px;
    }

    .v3-visual-panel-img img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .v3-visual-panel:hover .v3-visual-panel-img img {
        transform: scale(1.03);
    }

    .v3-quality-list {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .v3-quality-card {
        background: #FFFFFF;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        padding: 12px 11px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .v3-quality-card:hover {
        transform: translateY(-2px);
    }

    .v3-quality-card-exc {
        border-top: 3px solid #426354;
    }

    .v3-quality-card-good {
        border-top: 3px solid #C68B2C;
    }

    .v3-quality-card-poor {
        border-top: 3px solid #B45364;
    }

    .v3-quality-head {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .v3-quality-card-exc .v3-quality-head {
        color: #1F4A37;
    }

    .v3-quality-card-good .v3-quality-head {
        color: #8A5A12;
    }

    .v3-quality-card-poor .v3-quality-head {
        color: #9C5363;
    }

    .v3-quality-desc {
        font-size: 12px;
        line-height: 1.45;
        color: #49524D;
        margin: 0;
    }

    .v3-dyp-subgrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 20px;
    }

    .v3-dyp-subcard {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 18px 20px;
    }

    .v3-dyp-subcard .v3-guide-subhead {
        margin-top: 0 !important;
    }

    /* Border vs Borderless & Bleed Diagram */
    .v3-compare-pair {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-top: 12px;
    }

    .v3-compare-box {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        box-shadow: 0 6px 16px rgba(20, 26, 22, 0.04);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-compare-sample-full {
        width: 100%;
        aspect-ratio: 3 / 2;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 10px;
        box-shadow: 0 6px 16px rgba(20, 26, 22, 0.14);
    }

    .v3-compare-sample-full img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.25s ease;
    }

    .v3-compare-sample-border {
        width: 100%;
        aspect-ratio: 3 / 2;
        padding: 8px;
        border-radius: 4px;
        background: #FFFFFF;
        border: 1px solid #D5CEC0;
        margin-bottom: 10px;
        box-shadow: 0 6px 16px rgba(20, 26, 22, 0.14);
        box-sizing: border-box;
    }

    .v3-compare-inner {
        width: 100%;
        height: 100%;
        overflow: hidden;
        border-radius: 2px;
    }

    .v3-compare-sample-border img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.25s ease;
    }

    .v3-compare-caption {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #1F4A37;
        transition: color 0.25s ease;
    }

    @media (hover: hover) {
        .v3-compare-box:hover {
            transform: translateY(-4px);
            border-color: #426354;
            box-shadow: 0 12px 24px rgba(66, 99, 84, 0.12);
        }

        .v3-compare-box:hover .v3-compare-sample-full img,
        .v3-compare-box:hover .v3-compare-sample-border img {
            transform: scale(1.04);
        }

        .v3-compare-box:hover .v3-compare-caption {
            color: #122E22;
        }
    }

    @media (max-width: 480px) {
        .v3-compare-pair {
            grid-template-columns: 1fr;
        }
    }

    .v3-bleed-panel {
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 14px;
        padding: 20px;
        transition: box-shadow 0.25s ease, border-color 0.25s ease;
    }

    @media (hover: hover) {
        .v3-bleed-panel:hover {
            border-color: #C8D2CB;
            box-shadow: 0 10px 24px rgba(66, 99, 84, 0.10);
        }
    }

    .v3-bleed-diagram {
        position: relative;
        background: #FDF3F4;
        border: 2px dashed #B86A79;
        border-radius: 10px;
        padding: 16px 18px 18px;
        text-align: center;
    }

    .v3-bleed-safe {
        background: #E9F2EC;
        border: 1.5px solid #426354;
        border-radius: 8px;
        padding: 22px 18px;
    }

    .v3-bleed-tag-outer {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #9C5363;
        margin-bottom: 10px;
    }

    .v3-bleed-tag-safe {
        display: block;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #1F4A37;
        margin-bottom: 6px;
    }

    .v3-bleed-text {
        font-size: 14px !important;
        line-height: 1.6 !important;
        color: #303632;
        margin: 0 !important;
    }

    /* Canvas Edge Styles */
    .v3-edge-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: stretch;
        gap: 14px;
        margin: 18px 0;
    }

    .v3-edge-card {
        background: #FAF7F0;
        border: 1px solid #C8D2CB;
        border-radius: 13px;
        padding: 16px 14px 14px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        text-align: center;
        box-shadow: 0 4px 12px rgba(20, 26, 22, 0.03);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-edge-swatch {
        width: 100%;
        max-width: 150px;
        height: 76px;
        border-radius: 6px;
        margin: 0 auto 12px;
        padding: 8px;
        box-sizing: border-box;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease;
        box-shadow: 0 6px 14px rgba(20, 26, 22, 0.14);
    }

    .v3-edge-face {
        width: 100%;
        height: 100%;
        border-radius: 2px;
        background: linear-gradient(180deg, #98B5A4 0%, #638370 52%, #354D40 100%);
        position: relative;
        overflow: hidden;
    }

    .v3-edge-face::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 36%;
        background: linear-gradient(135deg, #2B4035 0%, #426354 100%);
        clip-path: polygon(0 45%, 35% 10%, 68% 40%, 100% 0, 100% 100%, 0 100%);
    }

    .v3-edge-gallery {
        background: linear-gradient(180deg, #86A593 0%, #4F6E5C 52%, #2B4035 100%);
    }

    .v3-edge-gallery .v3-edge-face {
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.35);
    }

    .v3-edge-mirror {
        background: repeating-linear-gradient(135deg,
                #8BA897 0px,
                #8BA897 6px,
                #6A8A77 6px,
                #6A8A77 12px);
    }

    .v3-edge-mirror .v3-edge-face {
        box-shadow: 0 0 0 1.5px dashed rgba(255, 255, 255, 0.85);
    }

    .v3-edge-white {
        background: #FFFFFF;
        border: 1px solid #D5CEC0;
    }

    .v3-edge-white .v3-edge-face {
        box-shadow: 0 0 0 1px #E4DEC9;
    }

    .v3-edge-black {
        background: #1F2421;
    }

    .v3-edge-black .v3-edge-face {
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.16);
    }

    .v3-edge-title {
        font-size: 14px;
        font-weight: 700;
        color: #1F4A37;
        margin: 0;
        letter-spacing: 0.1px;
    }

    @media (hover: hover) {
        .v3-edge-card:hover {
            transform: translateY(-4px);
            border-color: #426354;
            box-shadow: 0 12px 24px rgba(66, 99, 84, 0.14);
        }

        .v3-edge-card:hover .v3-edge-swatch {
            transform: scale(1.04);
        }
    }

    .v3-discount-badge {
        display: inline-block;
        background: #E9F2EC;
        color: #1F4A37;
        border: 1px solid #B7D4C0;
        border-radius: 999px;
        padding: 2px 10px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .v3-checklist-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        list-style: none !important;
        margin: 10px 0 16px 0 !important;
        padding: 0 !important;
    }

    .v3-checklist-grid li {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 10px;
        padding: 10px 14px;
        margin: 0 !important;
        font-size: 14.5px;
        font-weight: 500;
    }

    .v3-check-dot {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #E9F2EC;
        color: #426354;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
    }

    /* Need Help Section */
    .v3-help-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
        gap: 28px;
        align-items: start;
    }

    .v3-help-cards {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .v3-help-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        background: #FAF7F0;
        border: 1px solid #E4DEC9;
        border-radius: 12px;
        padding: 18px 20px;
        text-decoration: none !important;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .v3-help-card-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .v3-help-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #E9F2EC;
        color: #426354;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .v3-help-card-title {
        font-family: 'Marcellus', Georgia, serif;
        font-size: 17px;
        color: #1F4A37;
        margin: 0 0 2px 0;
    }

    .v3-help-card-val {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #303632;
        word-break: break-word;
    }

    .v3-help-cta {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
        font-weight: 700;
        color: #426354;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .v3-help-disclaimer {
        font-size: 13px !important;
        color: #5E6862 !important;
        line-height: 1.55 !important;
        border-top: 1px solid #ECE7DC;
        padding-top: 14px;
        margin: 20px 0 0 0 !important;
    }

    @media (hover: hover) {
        .v3-help-card:hover {
            transform: translateY(-3px);
            border-color: #426354;
            box-shadow: 0 10px 22px rgba(66, 99, 84, 0.11);
        }
    }

    /* CTA & Quote */
    .v3-guide-cta-wrap {
        margin: 18px 0 6px;
    }

    .v3-guide-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #506B5B;
        border: 1px solid #506B5B;
        color: #FFFFFF !important;
        border-radius: 8px;
        padding: 12px 24px;
        font-size: 14.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .v3-guide-cta-btn:hover {
        background: #354D40;
        border-color: #354D40;
        color: #FFFFFF !important;
    }

    .v3-guide-promise {
        display: inline-block;
        font-family: 'Marcellus', Georgia, serif;
        font-size: 20px !important;
        color: #1F4A37 !important;
        background: #E9F2EC;
        border-left: 4px solid #506B5B;
        padding: 12px 18px;
        border-radius: 8px;
        margin-top: 8px !important;
    }

    @media (max-width: 991px) {

        .v3-printer-grid,
        .v3-cs-grid,
        .v3-steps-list,
        .v3-split-grid,
        .v3-checklist-grid,
        .v3-dyp-subgrid,
        .v3-quality-list,
        .v3-help-grid {
            grid-template-columns: 1fr;
        }

        .v3-spec-grid,
        .v3-spec-grid-4,
        .v3-edge-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .v3-guide-hero {
            min-height: 190px;
            padding: 34px 16px;
        }

        .v3-guide-hero h1 {
            font-size: 30px;
        }

        .v3-guide-hero p {
            font-size: 14.5px;
        }

        .v3-guide-section {
            padding: 24px 0 48px;
        }

        .v3-guide-section .container-v3 {
            padding: 0 16px;
        }

        .v3-guide-toc {
            position: sticky;
            top: var(--v3-header-h, 76px);
            padding: 10px 12px;
            border-radius: 12px;
            gap: 10px;
        }

        .v3-guide-toc-label {
            display: none;
        }

        .v3-guide-card {
            padding: 22px 18px;
            border-radius: 12px;
            scroll-margin-top: calc(var(--v3-header-h, 76px) + 68px);
        }

        .v3-guide-card h2 {
            font-size: 22px;
        }

        .v3-guide-card p,
        .v3-guide-card ul,
        .v3-guide-card ol {
            font-size: 15px;
        }

        .v3-guide-cta-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
@php
$guideBannerImg = null;
if (!empty($page_content['fun_facts_banner'])) {
$guideBannerImg = is_array($page_content['fun_facts_banner'])
? reset($page_content['fun_facts_banner'])
: $page_content['fun_facts_banner'];
}
$guideBannerUrl = $guideBannerImg
? asset($guideBannerImg)
: asset('assets/images/hero-print-collection-v3.jpg');
@endphp
<section class="v3-guide-hero" style="background-image: url('{{ $guideBannerUrl }}');">
    <div class="v3-guide-hero-inner">
        <span class="v3-guide-eyebrow">Printing &amp; Preparation</span>
        <h1>Photo Printing Guide</h1>
        <p>Helpful advice on preparing your photographs, colour profiles, resolution, aspect ratios, white borders and scrapbook pages for the best possible prints.</p>
    </div>
</section>

<section class="v3-guide-section">
    <div class="container-v3">
        <!-- Quick Navigation -->
        <nav class="v3-guide-toc" aria-label="Guide sections">
            <p class="v3-guide-toc-label">Quick Navigation</p>
            <button type="button" class="v3-toc-arrow" id="v3TocPrev" aria-label="Scroll navigation left" hidden>
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="v3-guide-toc-links" id="v3TocLinks">
                <a href="#printing-process">Printing Process</a>
                <a href="#icc-profiles">ICC Profiles</a>
                <a href="#colour-spaces">Colour Spaces</a>
                <a href="#file-setup">File Setup (300 PPI)</a>
                <a href="#greyscale-files">Greyscale &amp; B&amp;W</a>
                <a href="#recommended-dimensions">Dimensions</a>
                <a href="#aspect-ratios">Aspect Ratios</a>
                <a href="#scrapbook-printing">Scrapbook Printing</a>
                <a href="#canva-prep">Canva Guide</a>
                <a href="#design-your-prints">Design Your Prints</a>
                <a href="#canvas-printing">Canvas Printing</a>
                <a href="#before-ordering">Before Ordering</a>
                <a href="#need-help">Need Help?</a>
            </div>
            <button type="button" class="v3-toc-arrow" id="v3TocNext" aria-label="Scroll navigation right" hidden>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
        </nav>

        <!-- Intro Card -->
        <div class="v3-guide-card">
            <div class="v3-guide-divider"></div>
            <h2>Welcome to Our Photo Printing Guide</h2>
            <p>At <strong>Shadows Affordable Memories</strong>, we understand how much time, effort and creativity goes into capturing photographs, editing images and creating digital scrapbook pages.</p>
            <p>We’ve put together some helpful information to guide you through preparing your images and getting the best possible results from your finished prints.</p>
            <p>Whether you’re a photographer, scrapbooker or simply someone who loves printing their memories, we’re here to help.</p>
        </div>

        <!-- Our Professional Printing Process -->
        <div class="v3-guide-card" id="printing-process">
            <div class="v3-guide-divider"></div>
            <h2>Our Professional Printing Process</h2>
            <p>At Shadows Affordable Memories, all our printing is completed in-house at our family-owned business in <strong>Glenreagh, NSW</strong>.</p>
            <p>We use professional Epson printing equipment, including:</p>
            <div class="v3-printer-grid">
                <div class="v3-printer-card">
                    <span class="v3-printer-icon" aria-hidden="true"><i class="fa-solid fa-print"></i></span>
                    <p class="v3-printer-name">Epson SureLab D3000</p>
                </div>
                <div class="v3-printer-card">
                    <span class="v3-printer-icon" aria-hidden="true"><i class="fa-solid fa-print"></i></span>
                    <p class="v3-printer-name">Epson SureLab D860</p>
                </div>
                <div class="v3-printer-card">
                    <span class="v3-printer-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                    <p class="v3-printer-name">Epson SureColor P9070</p>
                </div>
            </div>
            <div class="v3-info-callout">
                <p>Our photographic prints and digital scrapbook pages are printed on <strong>professional lustre photographic paper</strong>, providing rich colours, fine detail and a subtle textured finish.</p>
            </div>
            <p>From the moment we receive your order through to printing, checking and packing, everything is personally handled by our team here in Glenreagh.</p>
            <p>We check your images before printing and inspect your finished prints before carefully packing your order.</p>
            <p>If we notice an issue that may affect the quality of your finished prints, we will contact you to discuss your options before proceeding.</p>
        </div>

        <!-- ICC Colour Profiles -->
        <div class="v3-guide-card" id="icc-profiles">
            <div class="v3-guide-divider"></div>
            <h2>ICC Colour Profiles and Printer Calibration</h2>
            <p class="v3-guide-subhead">Do we use ICC colour profiles?</p>
            <p>Yes, we do.</p>
            <p>Our Epson SureLab D3000 and D860 photographic printers have been professionally calibrated and configured with ICC colour profiles.</p>
            <p>Our professional printing software automatically applies the appropriate ICC colour profile during the printing process to help achieve accurate and consistent colour reproduction.</p>

            <p class="v3-guide-subhead">What is an ICC colour profile?</p>
            <p>An ICC colour profile helps manage how colours are interpreted and reproduced across different devices, including computers, monitors and printers.</p>
            <p>It helps our printing software reproduce the colours in your photographs according to the capabilities of the printer and photographic paper being used.</p>

            <p class="v3-guide-subhead">Why is colour management important?</p>
            <p>Colour management helps us achieve:</p>
            <ul>
                <li>Consistent colour reproduction.</li>
                <li>More accurate skin tones.</li>
                <li>Consistency between print orders.</li>
                <li>Better reproduction of colours and tonal detail.</li>
                <li>Greater consistency when printing professionally edited photographs and digital scrapbook pages.</li>
            </ul>
            <p>While colour management helps improve accuracy, some differences between digital screens and finished photographs can still occur.</p>
        </div>

        <!-- Understanding Colour Spaces -->
        <div class="v3-guide-card" id="colour-spaces">
            <div class="v3-guide-divider"></div>
            <h2>Understanding Colour Spaces</h2>
            <p>A colour space determines the range of colours available within a digital image.</p>
            <p>Choosing the correct colour space is an important part of preparing your photographs for printing.</p>
            <p class="v3-guide-subhead">Which colour space should I use?</p>

            <div class="v3-cs-grid">
                <div class="v3-cs-card v3-cs-card-preferred">
                    <div class="v3-cs-head">
                        <h3 class="v3-cs-title">sRGB Colour Space</h3>
                        <span class="v3-cs-badge v3-cs-badge-pref">Preferred</span>
                    </div>
                    <p>At Shadows Affordable Memories, we recommend preparing your photographs and digital scrapbook pages in <strong>sRGB</strong>.</p>
                    <p>It provides a widely supported colour space that works well with our photographic printing process.</p>
                </div>

                <div class="v3-cs-card">
                    <div class="v3-cs-head">
                        <h3 class="v3-cs-title">Adobe RGB (1998)</h3>
                        <span class="v3-cs-badge v3-cs-badge-acc">Accepted</span>
                    </div>
                    <p>Adobe RGB contains a wider range of certain colours than sRGB and is commonly used by photographers and professional image editors.</p>
                    <p>We accept Adobe RGB files. Please ensure the correct colour profile is embedded when saving your image.</p>
                </div>

                <div class="v3-cs-card">
                    <div class="v3-cs-head">
                        <h3 class="v3-cs-title">CMYK Colour Space</h3>
                        <span class="v3-cs-badge v3-cs-badge-no">Not Accepted</span>
                    </div>
                    <p>CMYK is commonly used for other types of printing, such as magazines, newspapers, brochures and large commercial print runs. These types of printing use a different process from our photographic printing workflow.</p>
                    <p>Our photographic printing software requires RGB image files. Supplying an incorrectly prepared CMYK file may result in dull, flat or inaccurate colours. Please convert your CMYK images to <strong>sRGB</strong> before uploading them to our website.</p>
                </div>
            </div>

            <div class="v3-info-callout">
                <p class="v3-guide-subhead" style="margin-top: 0 !important;">Should I embed my colour profile?</p>
                <p>Yes. Where possible, we recommend embedding your colour profile when saving or exporting your finished photographs. This helps our printing software correctly interpret the colours within your image.</p>
            </div>
        </div>

        <!-- Do We Edit or Adjust -->
        <div class="v3-guide-card">
            <div class="v3-guide-divider"></div>
            <h2>Do We Edit or Adjust Your Photographs?</h2>
            <p>No. We print your photographs and digital scrapbook pages as supplied.</p>
            <p>As part of our standard printing service, we do not automatically or manually adjust:</p>
            <ul>
                <li>Brightness</li>
                <li>Contrast</li>
                <li>Colour balance</li>
                <li>Saturation</li>
                <li>Sharpness</li>
                <li>Exposure</li>
                <li>Skin tones</li>
                <li>Creative filters or effects</li>
            </ul>
            <p>We also do not automatically upscale your images to artificially increase their resolution.</p>
            <p>Our professional printing software automatically applies the appropriate ICC colour profile during the printing process. This is part of our colour management process and does not alter your original image file.</p>
            <p>We understand the time and effort you put into editing your photographs and creating your digital scrapbook pages, and we respect your finished work.</p>
        </div>

        <!-- Setting Your Files -->
        <div class="v3-guide-card" id="file-setup">
            <div class="v3-guide-divider"></div>
            <h2>Setting Your Files for Printing</h2>
            <p>Save your photographs at the correct print size you are ordering, preferably at <strong>300 PPI</strong> (pixels per inch).</p>
            <p>For example, if you are ordering a <strong>12×18-inch</strong> photograph, your recommended image settings are:</p>
            <div class="v3-spec-grid">
                <div class="v3-spec-item">
                    <span class="v3-spec-label">Width</span>
                    <span class="v3-spec-value">12 inches</span>
                </div>
                <div class="v3-spec-item">
                    <span class="v3-spec-label">Height</span>
                    <span class="v3-spec-value">18 inches</span>
                </div>
                <div class="v3-spec-item">
                    <span class="v3-spec-label">Resolution</span>
                    <span class="v3-spec-value">300 PPI</span>
                </div>
                <div class="v3-spec-item">
                    <span class="v3-spec-label">Pixel Dimensions</span>
                    <span class="v3-spec-value">3600 × 5400 px</span>
                </div>
                <div class="v3-spec-item">
                    <span class="v3-spec-label">File Format</span>
                    <span class="v3-spec-value">JPEG (.jpeg)</span>
                </div>
            </div>
            <p>Save your files as <strong>.jpeg</strong>, as our printing software requires JPEG files.</p>
            <p>Please ensure your filename is no longer than <strong>33 characters</strong>.</p>
            <p>If you require multiple copies of the same photograph, please include <strong>qty</strong> followed by the number of copies required at the beginning of your filename, where requested.</p>
            <p><strong>For example:</strong></p>
            <div class="v3-code-chips">
                <span class="v3-code-chip">qty2familyphoto.jpeg</span>
                <span class="v3-code-chip">qty3wedding.jpeg</span>
                <span class="v3-code-chip">qty4christmas.jpeg</span>
            </div>
            <p>Please also check that the quantities selected during ordering match the number of prints you require.</p>
            <p>Before saving, please ensure your colour space is set to <strong>sRGB</strong> or <strong>Adobe RGB (1998)</strong>.</p>
            <p>Always keep a copy of your original photograph before resizing, cropping or editing your image.</p>
            <p>Where possible, avoid repeatedly opening and resaving JPEG files, as this can gradually reduce image quality.</p>
        </div>

        <!-- Greyscale and B&W -->
        <div class="v3-guide-card" id="greyscale-files">
            <div class="v3-guide-divider"></div>
            <h2>Setting Greyscale and Black and White Files</h2>
            <p>If you are working with greyscale or black and white photographs, it is important to check your colour profile before submitting your files for printing.</p>
            <div class="v3-warn-callout">
                <p class="v3-guide-subhead" style="margin-top: 0 !important;">Why is this important?</p>
                <p>If your source colour space is set to <strong>Working Grey – Dot Gain 20% (Adobe ACE)</strong>, our Epson SureLab Order Controller software may not process your file correctly.</p>
                <p>This can result in your finished black and white photographs appearing with an unwanted green colour cast. To help prevent this from happening, please convert your finished photographs to <strong>sRGB</strong> before uploading them to our website.</p>
            </div>
            <p class="v3-guide-subhead">How to convert your greyscale files in Adobe Photoshop</p>
            <ol class="v3-steps-list">
                <li><span class="v3-step-num">1</span><span>Open your finished photograph in Photoshop.</span></li>
                <li><span class="v3-step-num">2</span><span>Select <strong>Edit</strong>.</span></li>
                <li><span class="v3-step-num">3</span><span>Select <strong>Convert to Profile</strong>.</span></li>
                <li><span class="v3-step-num">4</span><span>Under Destination Space, select <strong>sRGB IEC61966-2.1</strong>.</span></li>
                <li><span class="v3-step-num">5</span><span>Click <strong>OK</strong>.</span></li>
                <li><span class="v3-step-num">6</span><span>Save your photograph as a high-quality JPEG with the colour profile embedded.</span></li>
            </ol>
            <p>Always retain a copy of your original photograph before converting your file.</p>
            <p>We do not manually convert or adjust files supplied with an incorrect greyscale colour profile as part of our standard printing service.</p>
            <div class="v3-info-callout">
                <p><strong>It is your responsibility to ensure that your greyscale and black and white photographs are correctly prepared before submitting your order.</strong> If you require assistance converting your files, we offer this as part of our paid image editing and file correction services.</p>
            </div>
        </div>

        <!-- Monitor Calibration -->
        <div class="v3-guide-card">
            <div class="v3-guide-divider"></div>
            <h2>Have You Had Your Monitor Calibrated?</h2>
            <p>Calibrating your monitor is a good idea for anyone working with digital photographs, particularly professional photographers, digital scrapbookers and image editors.</p>
            <p>Monitor calibration helps improve the accuracy of the colours and adjustments you see on your screen.</p>
            <p>It can also help your finished photographs appear closer to what you see on your monitor and improve consistency across other calibrated displays.</p>
            <p>At Shadows Affordable Memories, we regularly calibrate our monitors and check our colour management settings.</p>

            <p class="v3-guide-subhead">Why do my photographs look darker when printed?</p>
            <p>Mobile phones, tablets and computer monitors produce their own light, while printed photographs reflect the light around them.</p>
            <p>This can sometimes cause your finished photographs to appear darker than they do on your screen.</p>
            <p><strong>Other factors include:</strong></p>
            <ul>
                <li>Screen brightness</li>
                <li>Monitor calibration</li>
                <li>Colour profiles</li>
                <li>Editing software settings</li>
                <li>Night mode and blue light filters</li>
                <li>The lighting used to view your finished photographs</li>
            </ul>
            <p>We recommend checking your screen brightness and monitor settings when preparing your photographs.</p>
            <p>If you are unsure how your photographs will print, we recommend ordering a test print before placing a large order.</p>

            <p class="v3-guide-subhead">What Colour Background Do We Use in Our Photo Editing Software?</p>
            <p>We use a neutral grey background in our photo editing software.</p>
            <p>Grey provides a subtle background that helps focus attention on the photograph and assists when assessing brightness, contrast and colour.</p>
            <p>This is particularly useful when working with portrait photography.</p>
        </div>

        <!-- Resolution and PPI -->
        <div class="v3-guide-card">
            <div class="v3-guide-divider"></div>
            <h2>Understanding Image Resolution and PPI</h2>
            <p class="v3-guide-subhead">What does PPI mean?</p>
            <p>PPI stands for pixels per inch.</p>
            <p>It describes how many image pixels are available for each inch of your finished photograph.</p>
            <p>For the best possible results, we recommend preparing your photographs at <strong>300 PPI</strong> at your chosen print size, where possible.</p>

            <p class="v3-guide-subhead">Will changing my photograph to 300 PPI improve its quality?</p>
            <p>Simply changing the PPI setting will not restore missing detail or improve an image that is already blurry or pixelated.</p>
            <p>A low-resolution photograph may still appear blurry when enlarged, even if the file has been saved with a setting of 300 PPI.</p>
            <p>The original image quality and available pixel dimensions are important.</p>

            <p class="v3-guide-subhead">Can I print an image below 300 PPI?</p>
            <p>Yes. Many photographs can still produce pleasing results below 300 PPI, particularly larger prints viewed from a greater distance.</p>
            <p>The final result will depend on the quality of your original photograph, the selected print size and the intended viewing distance.</p>
        </div>

        <!-- Recommended Image Dimensions -->
        <div class="v3-guide-card" id="recommended-dimensions">
            <div class="v3-guide-divider"></div>
            <h2>Recommended Image Dimensions</h2>
            <p>The following tables will help you prepare your photographs at 300 PPI.</p>

            <div class="row" style="margin-top: 12px;">
                <div class="col-md-6 mb-3">
                    <p class="v3-guide-subhead" style="margin-top: 0 !important;">Standard Photographic Prints</p>
                    <div class="v3-guide-table-wrap">
                        <table class="v3-guide-table">
                            <thead>
                                <tr>
                                    <th>Print size (inches)</th>
                                    <th>Recommended pixels</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>5 × 5</td>
                                    <td>1500 × 1500</td>
                                </tr>
                                <tr>
                                    <td>6 × 4</td>
                                    <td>1800 × 1200</td>
                                </tr>
                                <tr>
                                    <td>5 × 7</td>
                                    <td>1500 × 2100</td>
                                </tr>
                                <tr>
                                    <td>5 × 8</td>
                                    <td>1500 × 2400</td>
                                </tr>
                                <tr>
                                    <td>6 × 6</td>
                                    <td>1800 × 1800</td>
                                </tr>
                                <tr>
                                    <td>6 × 8</td>
                                    <td>1800 × 2400</td>
                                </tr>
                                <tr>
                                    <td>6 × 9</td>
                                    <td>1800 × 2700</td>
                                </tr>
                                <tr>
                                    <td>8 × 8</td>
                                    <td>2400 × 2400</td>
                                </tr>
                                <tr>
                                    <td>8 × 10</td>
                                    <td>2400 × 3000</td>
                                </tr>
                                <tr>
                                    <td>8 × 12</td>
                                    <td>2400 × 3600</td>
                                </tr>
                                <tr>
                                    <td>10 × 10</td>
                                    <td>3000 × 3000</td>
                                </tr>
                                <tr>
                                    <td>11 × 14</td>
                                    <td>3300 × 4200</td>
                                </tr>
                                <tr>
                                    <td>12 × 12</td>
                                    <td>3600 × 3600</td>
                                </tr>
                                <tr>
                                    <td>12 × 16</td>
                                    <td>3600 × 4800</td>
                                </tr>
                                <tr>
                                    <td>12 × 18</td>
                                    <td>3600 × 5400</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="v3-guide-subhead" style="margin-top: 0 !important;">Digital Scrapbook Prints</p>
                    <div class="v3-guide-table-wrap">
                        <table class="v3-guide-table">
                            <thead>
                                <tr>
                                    <th>Print size (inches)</th>
                                    <th>Recommended pixels</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>6 × 8</td>
                                    <td>1800 × 2400</td>
                                </tr>
                                <tr>
                                    <td>8 × 8</td>
                                    <td>2400 × 2400</td>
                                </tr>
                                <tr>
                                    <td>9 × 12</td>
                                    <td>2700 × 3600</td>
                                </tr>
                                <tr>
                                    <td>10 × 10</td>
                                    <td>3000 × 3000</td>
                                </tr>
                                <tr>
                                    <td>12 × 12</td>
                                    <td>3600 × 3600</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="v3-guide-subhead">Photo Enlargements</p>
                    <div class="v3-guide-table-wrap">
                        <table class="v3-guide-table">
                            <thead>
                                <tr>
                                    <th>Print size (inches)</th>
                                    <th>Recommended pixels</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>12 × 16</td>
                                    <td>3600 × 4800</td>
                                </tr>
                                <tr>
                                    <td>12 × 18</td>
                                    <td>3600 × 5400</td>
                                </tr>
                                <tr>
                                    <td>16 × 20</td>
                                    <td>4800 × 6000</td>
                                </tr>
                                <tr>
                                    <td>16 × 24</td>
                                    <td>4800 × 7200</td>
                                </tr>
                                <tr>
                                    <td>20 × 20</td>
                                    <td>6000 × 6000</td>
                                </tr>
                                <tr>
                                    <td>20 × 30</td>
                                    <td>6000 × 9000</td>
                                </tr>
                                <tr>
                                    <td>24 × 36</td>
                                    <td>7200 × 10800</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="v3-guide-subhead">Panoramic Prints</p>
                    <div class="v3-guide-table-wrap">
                        <table class="v3-guide-table">
                            <thead>
                                <tr>
                                    <th>Print size (inches)</th>
                                    <th>Recommended pixels</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>8 × 24</td>
                                    <td>2400 × 7200</td>
                                </tr>
                                <tr>
                                    <td>12 × 36</td>
                                    <td>3600 × 10800</td>
                                </tr>
                                <tr>
                                    <td>16 × 32</td>
                                    <td>4800 × 9600</td>
                                </tr>
                                <tr>
                                    <td>16 × 48</td>
                                    <td>4800 × 14400</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <p>These dimensions are recommendations for preparing photographs at 300 PPI. They are not minimum ordering requirements.</p>
            <p>You can reverse the pixel dimensions to suit portrait or landscape photographs.</p>
            <p>Please visit our <a href="{{ url('shop') }}">online shop</a> for available print sizes and pricing.</p>
        </div>

        <!-- Mobile Phone Photographs -->
        <div class="v3-guide-card">
            <div class="v3-guide-divider"></div>
            <h2>Mobile Phone Photographs and Screenshots</h2>
            <p class="v3-guide-subhead">Can I print photographs taken on my mobile phone?</p>
            <p>Absolutely. Many modern mobile phones produce photographs suitable for high-quality photographic printing.</p>
            <p>For the best results, upload the original, full-resolution photograph from your device.</p>

            <p class="v3-guide-subhead">Can I print screenshots or photographs from social media?</p>
            <p>Screenshots and photographs downloaded from Facebook, Messenger, Instagram and other applications may have been compressed or reduced in size.</p>
            <p>This can result in blurry or pixelated photographs when printed.</p>
            <p>Where possible, we recommend obtaining the original photograph.</p>

            <p class="v3-guide-subhead">Why does my photograph look good on my phone but blurry when printed?</p>
            <p>A photograph may appear sharp on a small mobile phone screen but show a lack of detail when enlarged.</p>
            <p>Our <a href="{{ route('design-your-prints') }}">Design Your Prints</a> feature can help you check whether your photograph has sufficient resolution for your selected print size.</p>
        </div>

        <!-- Aspect Ratios -->
        <div class="v3-guide-card" id="aspect-ratios">
            <div class="v3-guide-divider"></div>
            <h2>Ratios – Understanding Aspect Ratios</h2>
            <p>An aspect ratio describes the relationship between the width and height of an image.</p>
            <p>Some digital cameras allow you to select an aspect ratio that matches standard photographic print sizes, such as a 6×4-inch photograph with a 3:2 ratio.</p>
            <p>Other cameras and mobile phones may use different proportions, including a 4:3 ratio.</p>

            <p class="v3-guide-subhead">Common print ratios</p>
            <div class="v3-guide-table-wrap" style="max-width: 540px;">
                <table class="v3-guide-table">
                    <thead>
                        <tr>
                            <th>Aspect ratio</th>
                            <th>Common print sizes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1:1</td>
                            <td>5×5, 8×8, 10×10, 12×12</td>
                        </tr>
                        <tr>
                            <td>2:3</td>
                            <td>4×6, 6×9, 8×12, 12×18</td>
                        </tr>
                        <tr>
                            <td>3:4</td>
                            <td>6×8, 9×12, 12×16</td>
                        </tr>
                        <tr>
                            <td>4:5</td>
                            <td>8×10, 16×20</td>
                        </tr>
                        <tr>
                            <td>5:7</td>
                            <td>5×7</td>
                        </tr>
                        <tr>
                            <td>11:14</td>
                            <td>11×14</td>
                        </tr>
                        <tr>
                            <td>1:2</td>
                            <td>16×32</td>
                        </tr>
                        <tr>
                            <td>1:3</td>
                            <td>8×24, 12×36, 16×48</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="v3-guide-subhead">Why is the correct aspect ratio important?</p>
            <p>If your photograph does not match the proportions of your selected print size, you may experience:</p>
            <ul>
                <li>White edges on your finished photographs.</li>
                <li>Uneven white borders.</li>
                <li>Unwanted cropping.</li>
                <li>Important details positioned too close to the edges.</li>
            </ul>
            <p>This can also happen if you have previously cropped your photograph.</p>
            <p>If you are selecting a white border and your image does not have the correct aspect ratio, you may notice additional white space on some sides.</p>
            <p>We recommend checking your image proportions before submitting your order.</p>

            <p class="v3-guide-subhead">Question: Why did my 14×11 photograph come back larger with white edges?</p>
            <p><strong>Answer:</strong> We print your photographs to fit the photographic paper size selected when placing your order.</p>
            <p>For example, if you prepare a photograph at 14×11 inches and order an 18×12-inch print, your photograph will be proportionally enlarged to fit the selected paper when using the fit option.</p>
            <div class="v3-guide-table-wrap" style="max-width: 540px;">
                <table class="v3-guide-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Dimensions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Original photograph</td>
                            <td>14 × 11 inches</td>
                        </tr>
                        <tr>
                            <td>Selected paper size</td>
                            <td>18 × 12 inches</td>
                        </tr>
                        <tr>
                            <td>Finished image size</td>
                            <td>Approximately 15.27 × 12 inches</td>
                        </tr>
                        <tr>
                            <td>White space on each side</td>
                            <td>Approximately 1.36 inches when centred</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="v3-guide-subhead">How do I retain my original 14×11 photograph size?</p>
            <p>If you require your photograph to remain exactly 14×11 inches, you can prepare your image on an 18×12-inch digital canvas.</p>
            <p>In Adobe Photoshop:</p>
            <ol>
                <li>Open your prepared 14×11-inch photograph.</li>
                <li>Select <strong>Image &rarr; Canvas Size</strong>.</li>
                <li>Change the canvas dimensions to <strong>18×12 inches</strong>.</li>
                <li>Position your photograph in the centre.</li>
                <li>Select a white canvas extension colour.</li>
                <li>Save your finished image as a high-quality JPEG.</li>
                <li>Order an 18×12-inch photographic print.</li>
            </ol>
            <p>This allows your 14×11-inch photograph to sit within the surrounding white border at its intended size, subject to normal printing tolerances.</p>
            <p>You can also <a href="{{ url('contact-us') }}">contact us</a> to discuss custom print sizes.</p>
        </div>

        <!-- Digital Scrapbook Printing -->
        <div class="v3-guide-card" id="scrapbook-printing">
            <div class="v3-guide-divider"></div>
            <h2>Digital Scrapbook Printing</h2>
            <p>We understand how much thought, creativity and time goes into creating your scrapbook layouts.</p>
            <p>From choosing photographs and writing your stories to arranging embellishments and backgrounds, every detail is important.</p>
            <p class="v3-guide-subhead">Question: What pixel dimensions should I export from my scrapbooking program?</p>
            <p><strong>Answer:</strong> If you export your square scrapbook pages at <strong>3600 × 3600 pixels</strong>, you can use that size for the following scrapbook prints:</p>
            <ul>
                <li><strong>8×8 inches</strong></li>
                <li><strong>10×10 inches</strong></li>
                <li><strong>12×12 inches</strong></li>
            </ul>
            <p>As these sizes share the same square proportions, your layout can be reduced without changing its shape.</p>
            <p>Remember that text and embellishments will appear smaller when printed at a reduced size.</p>
            <p>For <strong>6×8-inch</strong> scrapbook pages, please use:</p>
            <ul>
                <li><strong>1800 × 2400 pixels (portrait)</strong></li>
                <li><strong>2400 × 1800 pixels (landscape)</strong></li>
            </ul>
            <p>For <strong>9×12-inch</strong> scrapbook pages, please use:</p>
            <ul>
                <li><strong>2700 × 3600 pixels (portrait)</strong></li>
                <li><strong>3600 × 2700 pixels (landscape)</strong></li>
            </ul>
            <p>Both 6×8 and 9×12 scrapbook pages share the same aspect ratio, making them suitable for proportional resizing.</p>

            <p class="v3-guide-subhead">Preparing your scrapbook pages</p>
            <ul>
                <li>Create your layout at your intended finished print size.</li>
                <li>Use 300 PPI where possible.</li>
                <li>Save your finished layout as a high-quality JPEG.</li>
                <li>Use sRGB where possible.</li>
                <li>Keep important text, dates, photographs and embellishments away from the outer edges.</li>
                <li>Check your spelling and journalling before exporting.</li>
                <li>Check that your layout matches your selected print size.</li>
            </ul>
        </div>

        <!-- Canva -->
        <div class="v3-guide-card" id="canva-prep">
            <div class="v3-guide-divider"></div>
            <h2>Preparing Your Images in Canva</h2>
            <p>Canva is a popular choice for creating photographic layouts, scrapbook pages, collages and personalised designs.</p>
            <div class="v3-spec-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
                <div class="v3-spec-grid v3-spec-grid-4">
                    <div class="v3-spec-item">
                        <span class="v3-spec-label">Canvas Setup</span>
                        <span class="v3-spec-value">Custom Size (in / px)</span>
                    </div>
                    <div class="v3-spec-item">
                        <span class="v3-spec-label">Export Format</span>
                        <span class="v3-spec-value">JPG (Highest Quality)</span>
                    </div>
                    <div class="v3-spec-item">
                        <span class="v3-spec-label">Resolution</span>
                        <span class="v3-spec-value">300 PPI Recommended</span>
                    </div>
                    <div class="v3-spec-item">
                        <span class="v3-spec-label">Colour Profile</span>
                        <span class="v3-spec-value">sRGB</span>
                    </div>
                    <div class="v3-spec-grid v3-spec-grid-4">
                        <div class="v3-spec-item">
                            <span class="v3-spec-label">Canvas Setup</span>
                            <span class="v3-spec-value">Custom Size (in / px)</span>
                        </div>
                        <div class="v3-spec-item">
                            <span class="v3-spec-label">Export Format</span>
                            <span class="v3-spec-value">JPG (Highest Quality)</span>
                        </div>
                        <div class="v3-spec-item">
                            <span class="v3-spec-label">Resolution</span>
                            <span class="v3-spec-value">300 PPI Recommended</span>
                        </div>
                        <div class="v3-spec-item">
                            <span class="v3-spec-label">Colour Profile</span>
                            <span class="v3-spec-value">sRGB</span>
                        </div>
                    </div>

                    <p class="v3-guide-subhead">Creating your design</p>
                    <ol class="v3-steps-list">
                        <li><span class="v3-step-num">1</span><span>Open Canva.</span></li>
                        <li><span class="v3-step-num">2</span><span>Select <strong>Create a Design</strong>.</span></li>
                        <li><span class="v3-step-num">3</span><span>Choose <strong>Custom Size</strong>.</span></li>
                        <li><span class="v3-step-num">4</span><span>Select inches or pixels.</span></li>
                        <li><span class="v3-step-num">5</span><span>Enter the dimensions required for your finished print.</span></li>
                        <li><span class="v3-step-num">6</span><span>Upload your photographs.</span></li>
                        <li><span class="v3-step-num">7</span><span>Arrange your photographs and design elements.</span></li>
                        <li><span class="v3-step-num">8</span><span>Check that your design fills the page as intended.</span></li>
                        <li><span class="v3-step-num">9</span><span>Keep important details away from the outer edges.</span></li>
                    </ol>

                    <p class="v3-guide-subhead">Downloading your finished design</p>
                    <ol class="v3-steps-list">
                        <li><span class="v3-step-num">1</span><span>Select <strong>Share</strong>.</span></li>
                        <li><span class="v3-step-num">2</span><span>Select <strong>Download</strong>.</span></li>
                        <li><span class="v3-step-num">3</span><span>Choose <strong>JPG</strong>.</span></li>
                        <li><span class="v3-step-num">4</span><span>Select the highest available quality.</span></li>
                        <li><span class="v3-step-num">5</span><span>Check your exported pixel dimensions.</span></li>
                        <li><span class="v3-step-num">6</span><span>Download your finished design.</span></li>
                        <li><span class="v3-step-num">7</span><span>Upload the completed JPEG to our website.</span></li>
                    </ol>
                    <p>For greater control over your finished resolution, we recommend creating your Canva design using the recommended pixel dimensions provided in this guide.</p>
                    <p>You can also use <a href="{{ route('design-your-prints') }}">Design Your Prints</a> to check your completed layouts before placing your order.</p>
                </div>
            </div>

            <!-- Design Your Prints -->
            <!-- Design Your Prints -->
            <div class="v3-guide-card" id="design-your-prints">
                <div class="v3-guide-divider"></div>
                <h2>Design Your Prints</h2>
                <div class="v3-split-grid">
                    <div>
                        <p class="v3-guide-subhead" style="margin-top: 0 !important;">Check your photographs before you order</p>
                        <p>At Shadows Affordable Memories, we want to make preparing your photographs for printing as simple as possible.</p>
                        <p>Our Design Your Prints feature allows you to upload, preview, crop and position your photographs while automatically checking their suitability for your selected print size.</p>

                        <p class="v3-guide-subhead">What does Design Your Prints check?</p>
                        <ul>
                            <li>Image resolution.</li>
                            <li>Selected print dimensions.</li>
                            <li>Image aspect ratio.</li>
                            <li>Portrait and landscape orientation.</li>
                            <li>How your photograph fits within the selected print area.</li>
                        </ul>

                        <p class="v3-guide-subhead">Understanding your image quality rating</p>
                        <p>When you upload your photographs, our system automatically checks the resolution of each image against your selected print size.</p>
                        <p>You will receive an individual quality rating for each photograph, along with a summary of your uploaded images and any warnings requiring your attention.</p>
                        <p>If you are uploading multiple photographs, you can select <strong>Show only warnings</strong> to quickly identify images that may require attention.</p>
                    </div>

                    <div class="v3-visual-panel">
                        <p class="v3-guide-subhead" style="margin-top: 0 !important; margin-bottom: 10px !important;">Image Quality Ratings</p>
                        <div class="v3-quality-list">
                            <div class="v3-quality-card v3-quality-card-exc">
                                <span class="v3-quality-head"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Excellent</span>
                                <p class="v3-quality-desc">Ideal resolution for crisp prints</p>
                            </div>
                            <div class="v3-quality-card v3-quality-card-good">
                                <span class="v3-quality-head"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Good</span>
                                <p class="v3-quality-desc">Suitable for standard viewing</p>
                            </div>
                            <div class="v3-quality-card v3-quality-card-poor">
                                <span class="v3-quality-head"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Poor</span>
                                <p class="v3-quality-desc">Low resolution — try smaller size</p>
                            </div>
                        </div>
                        <div class="v3-guide-cta-wrap" style="margin-top: 16px;">
                            <a href="{{ route('design-your-prints') }}" class="v3-guide-cta-btn" style="width: 100%;">Design Your Prints</a>
                        </div>
                    </div>
                </div>

                <div class="v3-dyp-subgrid">
                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">What happens if I receive a quality warning?</p>
                        <p>If your photograph has insufficient resolution for your selected print size, we recommend:</p>
                        <ul style="margin-bottom: 0;">
                            <li>Uploading a higher-resolution photograph.</li>
                            <li>Using the original photograph where possible.</li>
                            <li>Selecting a smaller print size.</li>
                            <li>Reducing the amount of cropping or enlargement.</li>
                        </ul>
                    </div>

                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Can Design Your Prints improve my image quality?</p>
                        <p>Design Your Prints checks the suitability of your photograph for printing. It cannot improve the original quality of your image.</p>
                        <p>It cannot:</p>
                        <ul style="margin-bottom: 0;">
                            <li>Restore missing image detail.</li>
                            <li>Correct blurry or out-of-focus photographs.</li>
                            <li>Remove pixelation.</li>
                            <li>Improve the original image resolution.</li>
                        </ul>
                    </div>

                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Crop and adjust your photographs</p>
                        <p>Using the <strong>Crop / Adjust</strong> feature, you can position your photograph within the selected print area and preview how it will fit before ordering.</p>
                        <p style="margin-bottom: 0;">Always check that important details, including faces, text and dates, are positioned correctly.</p>
                    </div>

                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Preview your canvas prints</p>
                        <p>When designing eligible canvas prints, you can also use our interactive <strong>3D preview</strong> to see how your finished canvas will look, including the wrapped edges.</p>
                    </div>
                </div>

                <div class="v3-info-callout" style="margin-top: 18px;">
                    <p>Please remember that while your photograph may receive a very good or excellent quality rating, the original image may still be blurry or out of focus. The quality of your finished print depends on the quality of the original photograph you supply.</p>
                </div>
            </div>

            <!-- White Borders -->
            <div class="v3-guide-card">
                <div class="v3-guide-divider"></div>
                <h2>White Borders</h2>
                <div class="v3-split-grid">
                    <div>
                        <p>We offer selected photographic print sizes with a <strong>4 mm white border</strong>.</p>
                        <p>White borders are a popular choice for:</p>
                        <ul>
                            <li>Framing photographs.</li>
                            <li>Traditional photographic presentation.</li>
                            <li>Scrapbooking.</li>
                            <li>Photographs with important details near the edges.</li>
                        </ul>
                        <div class="v3-info-callout">
                            <p>If you have already added a white border to your image, selecting an additional white border may result in a larger border than expected.</p>
                        </div>
                        <p>Small variations in border alignment may occur as the photographic paper travels through the printer guides. A small amount of movement is required for the paper to travel smoothly through the printing equipment.</p>
                        <p>If your photograph has incorrect proportions, you may also notice additional white space on some sides. Selecting a white border does not automatically correct an incorrect image aspect ratio.</p>
                    </div>
                    <div class="v3-visual-panel">
                        <div class="v3-compare-pair" style="margin-top: 0;">
                            <div class="v3-compare-box">
                                <div class="v3-compare-sample-full">
                                    <img src="{{ asset('assets/images/Menindee-Lakes-sunse.jpg') }}" alt="Photo print without white border">
                                </div>
                                <span class="v3-compare-caption">Without Border (Edge to Edge)</span>
                            </div>
                            <div class="v3-compare-box">
                                <div class="v3-compare-sample-border">
                                    <div class="v3-compare-inner">
                                        <img src="{{ asset('assets/images/Menindee-Lakes-sunse.jpg') }}" alt="Photo print with 4 mm white border">
                                    </div>
                                </div>
                                <span class="v3-compare-caption">With 4 mm White Border</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Printing Bleed -->
            <div class="v3-guide-card">
                <div class="v3-guide-divider"></div>
                <h2>Printing Bleed</h2>
                <div class="v3-split-grid">
                    <div>
                        <p>When photographs are printed edge to edge, a small amount of the outer image may be trimmed during the borderless printing process.</p>
                        <p>Please allow for approximately <strong>2–3% cropping</strong> around the outer edges of borderless photographic prints.</p>
                        <p>If you wish to retain the complete image, consider selecting a white border where available and check that your image proportions are correct.</p>

                        <p class="v3-guide-subhead">How can I protect important details?</p>
                        <p>We recommend keeping the following away from the outer edges:</p>
                        <ul>
                            <li>Faces</li>
                            <li>Heads, hands and feet</li>
                            <li>Names and dates</li>
                            <li>Text and journalling</li>
                            <li>Signatures</li>
                            <li>Logos</li>
                            <li>Decorative borders</li>
                            <li>Scrapbook embellishments</li>
                        </ul>
                        <p>Allow your background to extend to the edge of your design while keeping important details comfortably inside the image.</p>
                        <p>This is particularly important when preparing digital scrapbook pages, collages and photographs containing text.</p>
                    </div>
                    <div class="v3-bleed-panel">
                        <div class="v3-bleed-diagram">
                            <span class="v3-bleed-tag-outer">Outer 2–3% Bleed / Trim Area</span>
                            <div class="v3-bleed-safe">
                                <span class="v3-bleed-tag-safe">Safe Area</span>
                                <p class="v3-bleed-text">Keep faces, names, dates, text &amp; logos comfortably inside this safe zone.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Canvas Printing -->
            <div class="v3-guide-card" id="canvas-printing">
                <div class="v3-guide-divider"></div>
                <h2>Preparing Your Photographs for Canvas Printing</h2>
                <p>Our canvas prints are professionally printed, stretched and finished by hand at our family-owned business in Glenreagh, NSW.</p>
                <p>Each canvas is carefully gallery-wrapped around a <strong>38 mm stretcher bar</strong>, ready to hang in your home.</p>

                <div class="v3-dyp-subgrid">
                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Choosing the right photograph</p>
                        <p>For the best possible canvas print, we recommend choosing a photograph that:</p>
                        <ul style="margin-bottom: 0;">
                            <li>Has sufficient resolution for your selected canvas size.</li>
                            <li>Is clear and in focus.</li>
                            <li>Has enough space around the main subject.</li>
                            <li>Has important details positioned away from the edges.</li>
                            <li>Matches the proportions of your selected canvas.</li>
                        </ul>
                    </div>

                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Understanding canvas wrapped edges</p>
                        <p>When preparing your photograph for canvas printing, it is important to consider how the design will appear on the front and sides of your finished canvas.</p>
                        <p>Depending on your selected layout and wrapping option, parts of your photograph may extend around the sides of the canvas.</p>
                        <p style="margin-bottom: 0;">Please pay particular attention to faces, heads, hands, feet, text, dates, signatures and important background details.</p>
                    </div>
                </div>

                <div class="v3-edge-grid">
                    <div class="v3-edge-card">
                        <div class="v3-edge-swatch v3-edge-gallery">
                            <div class="v3-edge-face"></div>
                        </div>
                        <p class="v3-edge-title">Gallery Wrap</p>
                    </div>
                    <div class="v3-edge-card">
                        <div class="v3-edge-swatch v3-edge-mirror">
                            <div class="v3-edge-face"></div>
                        </div>
                        <p class="v3-edge-title">Mirror Edge</p>
                    </div>
                    <div class="v3-edge-card">
                        <div class="v3-edge-swatch v3-edge-white">
                            <div class="v3-edge-face"></div>
                        </div>
                        <p class="v3-edge-title">White Edge</p>
                    </div>
                    <div class="v3-edge-card">
                        <div class="v3-edge-swatch v3-edge-black">
                            <div class="v3-edge-face"></div>
                        </div>
                        <p class="v3-edge-title">Black Edge</p>
                    </div>
                </div>

                <div class="v3-dyp-subgrid">
                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Preview your canvas in 3D</p>
                        <p>Our Design Your Prints feature includes an interactive <strong>3D canvas preview</strong>, allowing you to see how your design will appear on the finished canvas before placing your order.</p>
                        <p style="margin-bottom: 0;">You can check the positioning of your photograph, view the wrapped edges and make any necessary layout adjustments.</p>
                    </div>

                    <div class="v3-dyp-subcard">
                        <p class="v3-guide-subhead">Can I enlarge any photograph onto canvas?</p>
                        <p>The suitability of your photograph will depend on its original resolution, sharpness and the canvas size you select.</p>
                        <p>Our automatic resolution checker will help identify photographs that may have insufficient resolution for your selected canvas size.</p>
                        <p style="margin-bottom: 0;">Remember that enlarging a photograph cannot restore missing detail or correct an out-of-focus image.</p>
                    </div>
                </div>

                <div class="v3-info-callout" style="margin-top: 18px;">
                    <p><strong>38 mm Stretcher Bar</strong> · We recommend checking both your image quality rating and interactive <strong>3D canvas preview</strong> before completing your order.</p>
                </div>

                <div class="v3-guide-cta-wrap" style="margin-top: 16px;">
                    <a href="{{ route('design-your-prints') }}" class="v3-guide-cta-btn">Design Your Canvas</a>
                </div>
            </div>

            <!-- Bulk Printing Discounts -->
            <div class="v3-guide-card">
                <div class="v3-guide-divider"></div>
                <h2>Bulk Printing Discounts</h2>
                <p class="v3-guide-subhead">Question: Do you offer discounts for larger orders?</p>
                <p><strong>Answer:</strong> Yes, we do!</p>
                <p>At Shadows Affordable Memories, we understand how important your photographs and memories are to you.</p>
                <p>We aim to keep our printing affordable for everyone, whether you’re updating the family photo album, completing your scrapbook collection or preparing a large photographic order.</p>
                <div class="row" style="margin-top: 10px;">
                    <div class="col-md-6 mb-3">
                        <p class="v3-guide-subhead" style="margin-top: 0 !important;">Photo Prints and Digital Scrapbook Printing</p>
                        <div class="v3-guide-table-wrap">
                            <table class="v3-guide-table">
                                <thead>
                                    <tr>
                                        <th>Quantity</th>
                                        <th>Automatic discount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1–49</td>
                                        <td>Standard pricing</td>
                                    </tr>
                                    <tr>
                                        <td>50–79</td>
                                        <td><span class="v3-discount-badge">5% off</span></td>
                                    </tr>
                                    <tr>
                                        <td>80–139</td>
                                        <td><span class="v3-discount-badge">10% off</span></td>
                                    </tr>
                                    <tr>
                                        <td>140–179</td>
                                        <td><span class="v3-discount-badge">15% off</span></td>
                                    </tr>
                                    <tr>
                                        <td>180+</td>
                                        <td><span class="v3-discount-badge">20% off</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="v3-guide-subhead" style="margin-top: 0 !important;">Canvas Prints, Photo Enlargements and Posters</p>
                        <div class="v3-guide-table-wrap">
                            <table class="v3-guide-table">
                                <thead>
                                    <tr>
                                        <th>Quantity</th>
                                        <th>Automatic discount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1–2</td>
                                        <td>Standard pricing</td>
                                    </tr>
                                    <tr>
                                        <td>3–5</td>
                                        <td><span class="v3-discount-badge">5% off</span></td>
                                    </tr>
                                    <tr>
                                        <td>6–11</td>
                                        <td><span class="v3-discount-badge">10% off</span></td>
                                    </tr>
                                    <tr>
                                        <td>12+</td>
                                        <td><span class="v3-discount-badge">15% off</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <p>You can include different print sizes, canvas prints and digital scrapbook pages within the same order.</p>
                <p>Eligible discounts are automatically applied at checkout according to the applicable product categories.</p>
                <p>No coupon code is required.</p>
                <p><strong>Afterpay</strong> is also available to eligible customers throughout Australia and New Zealand.</p>
            </div>

            <!-- Third-Party Orders -->
            <div class="v3-guide-card">
                <div class="v3-guide-divider"></div>
                <h2>Third-Party Orders</h2>
                <p>Are you a photographer or business requiring your photographs to be sent directly to your customer?</p>
                <p>We offer a third-party ordering service.</p>
                <p>When you select this option, we will send your order directly to the nominated recipient without including an invoice in their parcel.</p>
                <p>A <strong>$2.00 fee</strong> applies to cover the additional handling and postage associated with this service.</p>
            </div>

            <!-- Before You Place Your Order -->
            <div class="v3-guide-card" id="before-ordering">
                <div class="v3-guide-divider"></div>
                <h2>Before You Place Your Order</h2>
                <p>Please take a moment to check your photographs, print sizes, quantities and delivery details before completing your order.</p>
                <p>We also recommend reviewing any image quality warnings and checking your finished designs carefully.</p>
                <p>If you’re unsure about anything, please feel free to <a href="{{ url('contact-us') }}">contact us</a> before placing your order. We’re always happy to help.</p>

                <p class="v3-guide-subhead">Credits Not Given for Customer Errors</p>
                <p>We print your photographs according to the print sizes, quantities and options you select when placing your order.</p>
                <p>It is your responsibility to ensure that you have selected the correct:</p>
                <ul class="v3-checklist-grid">
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Print sizes and quantities.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Image dimensions and aspect ratios.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>White border options.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Image orientation.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Colour profiles.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Photographs and finished designs.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Spelling, names and dates.</span></li>
                    <li><span class="v3-check-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span><span>Delivery address.</span></li>
                </ul>
                <p>We do not change your selected print sizes or manually adjust your images without prior arrangement.</p>
                <p>Where an order has been printed correctly according to your instructions, credits or complimentary reprints will not be provided for customer errors.</p>

                <p class="v3-guide-subhead">Setting Greyscale Files</p>
                <p>It is your responsibility to ensure that your greyscale and black and white photographs are converted to <strong>sRGB</strong> before uploading them for printing.</p>
                <p>We do not manually convert or adjust files supplied with an incorrect greyscale colour profile, including <strong>Working Grey – Dot Gain 20% (Adobe ACE)</strong>, as part of our standard printing service.</p>
                <p>Incorrectly prepared greyscale files may result in an unwanted green colour cast in your finished photographs.</p>
                <p>Please refer to our instructions above on preparing greyscale and black and white photographs.</p>

                <p class="v3-guide-subhead">Important Information – Customer Responsibility</p>
                <p>Please ensure that your photographs are prepared using the correct aspect ratio, print dimensions and colour profile before placing your order.</p>
                <p>Where a printing issue is caused by incorrectly prepared files, incorrect colour profiles, greyscale settings or incorrect selections made by the customer, any additional printing costs required to correct the issue will be the customer’s responsibility.</p>
                <p>If we identify an issue with your files before printing, we will contact you to discuss the available options.</p>
                <p>You will have the opportunity to make the necessary corrections yourself and resubmit your files.</p>
                <p>Alternatively, we can make the necessary adjustments on your behalf.</p>
            </div>

            <!-- Paid Services -->
            <div class="v3-guide-card">
                <div class="v3-guide-divider"></div>
                <h2>Image Resizing, Editing and File Correction Services</h2>
                <p>Our paid services include:</p>
                <ul>
                    <li>Image resizing.</li>
                    <li>Cropping and aspect ratio corrections.</li>
                    <li>Colour profile conversions.</li>
                    <li>Greyscale to sRGB conversions.</li>
                    <li>Image editing.</li>
                    <li>Other file adjustments and corrections.</li>
                </ul>
                <p>These services are charged at <strong>$45 per hour</strong>, in 15-minute increments.</p>
                <div class="v3-guide-table-wrap" style="max-width: 400px;">
                    <table class="v3-guide-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>15 minutes</td>
                                <td>$11.25</td>
                            </tr>
                            <tr>
                                <td>30 minutes</td>
                                <td>$22.50</td>
                            </tr>
                            <tr>
                                <td>45 minutes</td>
                                <td>$33.75</td>
                            </tr>
                            <tr>
                                <td>60 minutes</td>
                                <td>$45.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p>These charges are additional to the cost of printing and postage.</p>

                <p class="v3-guide-subhead">Approval, Digital Proofs and Payment</p>
                <p>We will discuss any additional charges with you and obtain your approval before commencing any paid work.</p>
                <p>For all paid image adjustments, editing and file conversions, including greyscale files, we will provide you with a digital proof for your review and approval.</p>
                <p>Please carefully check your digital proof to ensure you are happy with the adjustments made.</p>
                <p>Your order will remain on hold, and printing will not commence until we have received both your approval of the digital proof and full payment for all additional services.</p>
                <p>Please note that this may affect your original processing and dispatch timeframe.</p>
            </div>

            <!-- Need Help & Shipping Issues -->
            <div class="v3-guide-card" id="need-help">
                <div class="v3-guide-divider"></div>
                <div class="v3-help-grid">
                    <div>
                        <h2>Need a Little Help?</h2>
                        <p>We understand that preparing photographs for printing can sometimes be confusing.</p>
                        <p>If you need any help or advice checking your image sizes, aspect ratios, greyscale settings or colour profiles, please feel free to contact our team before placing your order.</p>
                        <p style="margin-bottom: 0;">We’re always happy to provide advice to help you get the best possible results from your photographs.</p>
                    </div>

                    <div class="v3-help-cards">
                        <a href="tel:+61266029424" class="v3-help-card">
                            <div class="v3-help-card-left">
                                <span class="v3-help-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                                <div>
                                    <p class="v3-help-card-title">Call Our Team</p>
                                    <span class="v3-help-card-val">02 6602 9424</span>
                                </div>
                            </div>
                            <span class="v3-help-cta">Call Us <i class="fa-solid fa-arrow-right" style="font-size: 11px;" aria-hidden="true"></i></span>
                        </a>

                        <a href="mailto:shadowsphotoprinting@outlook.com" class="v3-help-card">
                            <div class="v3-help-card-left">
                                <span class="v3-help-icon" aria-hidden="true"><i class="fa-regular fa-envelope"></i></span>
                                <div>
                                    <p class="v3-help-card-title">Email Our Team</p>
                                    <span class="v3-help-card-val">shadowsphotoprinting@outlook.com</span>
                                </div>
                            </div>
                            <span class="v3-help-cta">Email Us <i class="fa-solid fa-arrow-right" style="font-size: 11px;" aria-hidden="true"></i></span>
                        </a>
                    </div>
                </div>
                <p class="v3-help-disclaimer">Nothing in this guide limits your rights under applicable Australian or New Zealand consumer protection laws.</p>
            </div>

            <div class="v3-guide-card">
                <div class="v3-guide-divider"></div>
                <h2>If Your Order Is Damaged or Lost in the Mail</h2>
                <p class="v3-guide-subhead" style="margin-top: 0 !important;">If Your Order Is Damaged in the Mail</p>
                <p>We will resend your order if your prints are damaged in the mail.</p>
                <p>However, you will need to contact us with your order number and email us photographs of the damaged order and packaging, where possible.</p>
                <p>Please email your photographs and order details to: <a href="mailto:shadowsphotoprinting@outlook.com">shadowsphotoprinting@outlook.com</a></p>

                <p class="v3-guide-subhead">If Your Order Is Lost in the Mail</p>
                <p>Please contact us and we will follow it up with the delivery company.</p>
                <p>If your order has been lost, we will reprint your order at no additional cost to you.</p>
                <p>If needed, we will then issue a credit.</p>
                <p class="v3-guide-promise">If we stuff up – we pay for it!</p>
            </div>
        </div>
</section>
@endsection

@section('scripts')
<script>
    (function() {
        var header = document.querySelector('.v3-header');
        var toc = document.querySelector('.v3-guide-toc');

        function syncStickyOffsets() {
            if (header) {
                document.documentElement.style.setProperty('--v3-header-h', header.offsetHeight + 'px');
            }
        }
        syncStickyOffsets();
        window.addEventListener('resize', syncStickyOffsets);

        if (toc) {
            var links = Array.prototype.slice.call(toc.querySelectorAll('.v3-guide-toc-links a'));
            var targets = links.map(function(link) {
                var id = (link.getAttribute('href') || '').replace('#', '');
                return {
                    link: link,
                    el: id ? document.getElementById(id) : null
                };
            }).filter(function(item) {
                return item.el !== null;
            });

            function setActive(link) {
                var wasActive = link && link.classList.contains('is-active');
                links.forEach(function(l) {
                    l.classList.remove('is-active');
                });
                if (link) {
                    link.classList.add('is-active');
                    if (!wasActive) {
                        var box = document.getElementById('v3TocLinks');
                        if (box && box.scrollWidth > box.clientWidth) {
                            var targetLeft = link === links[0] ? 0 : (link.offsetLeft - (box.clientWidth / 2) + (link.offsetWidth / 2));
                            box.scrollTo({
                                left: Math.max(0, targetLeft),
                                behavior: 'smooth'
                            });
                        }
                    }
                }
            }

            var tocBox = document.getElementById('v3TocLinks');
            var prevBtn = document.getElementById('v3TocPrev');
            var nextBtn = document.getElementById('v3TocNext');

            function updateTocArrows() {
                if (!tocBox || !prevBtn || !nextBtn) return;
                var canScroll = tocBox.scrollWidth > tocBox.clientWidth + 2;
                prevBtn.hidden = !canScroll || tocBox.scrollLeft <= 2;
                nextBtn.hidden = !canScroll || (tocBox.scrollLeft + tocBox.clientWidth >= tocBox.scrollWidth - 2);
            }

            if (tocBox) {
                tocBox.addEventListener('wheel', function(e) {
                    if (tocBox.scrollWidth <= tocBox.clientWidth) return;
                    if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                        e.preventDefault();
                        tocBox.scrollLeft += e.deltaY;
                    }
                }, {
                    passive: false
                });

                var isDown = false;
                var startX = 0;
                var startScroll = 0;
                var dragged = false;

                tocBox.addEventListener('mousedown', function(e) {
                    isDown = true;
                    dragged = false;
                    startX = e.pageX;
                    startScroll = tocBox.scrollLeft;
                    tocBox.classList.add('is-dragging');
                });

                window.addEventListener('mousemove', function(e) {
                    if (!isDown) return;
                    var dx = e.pageX - startX;
                    if (Math.abs(dx) > 4) dragged = true;
                    tocBox.scrollLeft = startScroll - dx;
                });

                window.addEventListener('mouseup', function() {
                    if (!isDown) return;
                    isDown = false;
                    tocBox.classList.remove('is-dragging');
                });

                tocBox.addEventListener('scroll', updateTocArrows, {
                    passive: true
                });
                window.addEventListener('resize', updateTocArrows);
                updateTocArrows();
            }

            if (prevBtn && tocBox) {
                prevBtn.addEventListener('click', function() {
                    tocBox.scrollBy({
                        left: -240,
                        behavior: 'smooth'
                    });
                });
            }
            if (nextBtn && tocBox) {
                nextBtn.addEventListener('click', function() {
                    tocBox.scrollBy({
                        left: 240,
                        behavior: 'smooth'
                    });
                });
            }

            links.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if (dragged) {
                        e.preventDefault();
                        dragged = false;
                        return;
                    }
                    setActive(link);
                });
            });

            function onScrollSpy() {
                var headerH = header ? header.offsetHeight : 92;
                var tocH = toc ? toc.offsetHeight : 90;
                var offset = headerH + tocH + 36;
                var current = targets[0] ? targets[0].link : null;
                for (var i = 0; i < targets.length; i++) {
                    var rect = targets[i].el.getBoundingClientRect();
                    if (rect.top <= offset) {
                        current = targets[i].link;
                    }
                }
                setActive(current);
            }

            window.addEventListener('scroll', onScrollSpy, {
                passive: true
            });
            onScrollSpy();
        }
    })();

    if (typeof $ !== 'undefined' && $.fn.slick && $('.fade-slider').length) {
        $('.fade-slider').slick({
            autoplay: true,
            dots: true,
            infinite: true,
            speed: 500,
            fade: true,
            cssEase: 'linear'
        });
    }
</script>
@endsection