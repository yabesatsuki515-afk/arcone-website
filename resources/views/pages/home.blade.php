@extends('layouts.site')

@section('title', 'ARC ONE（アークワン）｜ホームページ制作')

@section('meta-description', 'ARC ONE（アークワン）は中小企業向けホームページ制作サービスです。まだ知られていない価値を、未来の出会いへ。高品質・低価格・短納期で御社の魅力を伝えるホームページをお届けします。')

@section('canonical', url('/'))

@section('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebSite",
    "name": "ARC ONE（アークワン）",
    "alternateName": ["ARCONE", "アークワン", "ARC ONE"],
    "url": "https://arcone-web.jp/",
    "description": "ARC ONE（アークワン）は中小企業向けホームページ制作サービスです。高品質・低価格・短納期で本物のホームページをお届けします。",
    "inLanguage": "ja"
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Organization",
    "name": "ARC ONE",
    "alternateName": ["ARCONE", "アークワン"],
    "url": "https://arcone-web.jp/",
    "logo": "https://arcone-web.jp/images/logo-arc-one.png",
    "description": "中小企業の価値を伝える、本物のホームページ制作。",
    "contactPoint": {
        "@@type": "ContactPoint",
        "contactType": "customer service",
        "url": "https://arcone-web.jp/contact",
        "availableLanguage": "Japanese"
    },
    "sameAs": []
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "ProfessionalService",
    "name": "ARC ONE（アークワン）",
    "alternateName": ["ARCONE", "アークワン"],
    "url": "https://arcone-web.jp/",
    "logo": "https://arcone-web.jp/images/logo-arc-one.png",
    "image": "https://arcone-web.jp/images/logo-arc-one.png",
    "description": "中小企業向けホームページ制作サービス。高品質・低価格・短納期でフルカスタムのWebサイトを提供。",
    "priceRange": "¥100,000〜",
    "serviceType": ["ホームページ制作", "LP制作", "Webサイト制作", "ロゴ制作", "名刺制作"],
    "areaServed": {
        "@@type": "Country",
        "name": "Japan"
    }
}
</script>
@endsection

@section('page-title', 'ARC ONE（アークワン）')

@section('main')
    <style>
    .ah {
        --ah-dark: #111c19;
        --ah-paper: #f3f0e7;
        --ah-ink: #17201c;
        --ah-muted: #59615b;
        --ah-line: rgba(23, 32, 28, .17);
        --ah-blue: #1748c8;
        --ah-mint: #c5efd5;
    }

    .ah {
        background: var(--ah-paper);
        color: var(--ah-ink);
        overflow: clip;
        font-family: var(--font-sans);
    }

    .ah *,
    .ah *::before,
    .ah *::after {
        box-sizing: border-box;
    }

    .ah h1,
    .ah h2,
    .ah h3,
    .ah p,
    .ah dl,
    .ah dd,
    .ah ul {
        margin: 0;
    }

    .ah section {
        scroll-margin-top: 112px;
    }

    .ah-wrap {
        width: 100%;
        max-width: 1440px;
        margin-inline: auto;
        padding-inline: clamp(24px, 5vw, 80px);
    }.ah-hero {
        position: relative;
        background: var(--ah-dark);
        color: var(--ah-paper);
        overflow: hidden;
    }

    .ah-hero-inner {
        min-height: 100svh;
        display: flex;
        flex-direction: column;
        padding-top: 108px;
    }

    .ah-hero-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding-bottom: 18px;
        border-bottom: 1px solid rgba(255, 255, 255, .16);
        font-size: 12px;
        letter-spacing: .08em;
        color: #d5ddd5;
    }

    .ah-hero-top p:first-child {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ah-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--ah-mint);
    }

    .ah-hero-grid {
        display: grid;
        grid-template-columns: 1.15fr .85fr;
        align-items: center;
        gap: 32px;
        flex: 1;
        padding-block: 28px 12px;
    }

    .ah .ah-hero-title {
        font-family: var(--font-serif);
        font-size: clamp(44px, 5.65vw, 88px);
        font-weight: 600;
        line-height: 1.32;
        letter-spacing: -.035em;
        color: var(--ah-paper);
    }

    .ah-hero-title > span {
        display: block;
        overflow: hidden;
        padding-bottom: .06em;
    }

    .ah-hero-title > span > span {
        display: block;
        white-space: nowrap;
        animation: ah-enter 1.1s var(--ease-out-expo) both;
    }

    .ah-hero-title > span:nth-child(2) > span { animation-delay: .1s; }
    .ah-hero-title > span:nth-child(3) > span { animation-delay: .2s; }

    .ah-accent {
        color: var(--ah-mint);
    }

    .ah .ah-hero-lead {
        margin-top: 28px;
        color: #cbd3cc;
        font-size: 14px;
        line-height: 2;
        letter-spacing: .03em;
    }

    .ah-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 28px;
        margin-top: 32px;
    }

    .ah-btn {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 36px;
        min-height: 54px;
        padding: 12px 24px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 700;
        transition: background .25s, color .25s, transform .25s;
    }

    .ah-btn span {
        font-size: 20px;
        font-weight: 400;
        line-height: 1;
    }

    .ah-btn-light {
        background: var(--ah-mint);
        color: var(--ah-dark);
    }

    .ah-btn:hover {
        background: #fff;
        transform: translateY(-2px);
    }

    .ah-textlink {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding-bottom: 8px;
        border-bottom: 1px solid currentColor;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        transition: opacity .2s;
    }

    .ah-textlink:hover {
        opacity: .6;
    }

    .ah-textlink-light {
        color: var(--ah-paper);
    }

    .ah-hero-art {
        position: relative;
        width: 100%;
        max-width: 540px;
        height: clamp(390px, 39vw, 540px);
        justify-self: end;
        animation: ah-fade 1.3s .15s var(--ease-out-expo) both;
    }

    .ah-art-orbit {
        position: absolute;
        width: 100%;
        aspect-ratio: 1;
        border: 1px solid rgba(243, 240, 231, .18);
        border-radius: 50%;
        top: 0;
        right: -3%;
    }

    .ah-art-arch {
        position: absolute;
        border-radius: 999px 999px 0 0;
        overflow: hidden;
    }

    .ah-art-arch-back {
        width: 65%;
        height: 94%;
        right: 3%;
        top: 0;
        background: var(--ah-blue);
        transform: rotate(12deg);
        transform-origin: bottom center;
    }

    .ah-art-arch-front {
        width: 65%;
        height: 94%;
        right: 13%;
        top: 5%;
        background: #c5efd5;
    }

    .ah-art-arch-front img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 70% 100%;
        filter: saturate(.8);
    }

    .ah-art-arch-front::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(23, 72, 200, .05), rgba(17, 28, 25, .3));
    }

    .ah-window-bar {
        display: flex;
        align-items: center;
        gap: 5px;
        height: 27px;
        padding: 0 12px;
        background: #faf9f5;
        border-bottom: 1px solid #e5e4dc;
    }

    .ah-window-bar i {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #c9cbc3;
    }

    .ah-window-bar span {
        margin-left: 10px;
        color: #737970;
        font-size: 9px;
        letter-spacing: .03em;
    }

    .ah-art-window {
        position: absolute;
        z-index: 2;
        left: -5%;
        bottom: 9%;
        width: 83%;
        overflow: hidden;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 30px 60px rgba(0, 0, 0, .4);
        transform: rotate(-4deg);
    }

    .ah-art-window img,
    .ah-work-window img {
        display: block;
        width: 100%;
        height: auto;
    }

    .ah-art-seal {
        position: absolute;
        z-index: 3;
        right: 0;
        bottom: 0;
        display: grid;
        place-items: center;
        width: 112px;
        aspect-ratio: 1;
        border-radius: 50%;
        background: var(--ah-mint);
        color: var(--ah-dark);
        text-align: center;
        font-family: var(--font-serif);
        font-size: 14px;
        line-height: 1.6;
        transform: rotate(10deg);
    }

    .ah-hero-bottom {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 20px;
        padding-block: 20px;
        border-top: 1px solid rgba(255, 255, 255, .16);
        font-size: 11px;
        color: #cbd3cc;
    }

    .ah-scroll {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .ah-scroll > span {
        width: 32px;
        height: 1px;
        background: var(--ah-mint);
    }

    .ah .ah-hero-word {
        font-family: var(--font-display);
        font-size: 22px;
        font-weight: 700;
        letter-spacing: .16em;
        color: var(--ah-paper);
    }

    .ah-hero-price {
        text-align: right;
    }

    .ah-hero-price strong {
        margin-left: 10px;
        font-size: 16px;
        color: var(--ah-paper);
        font-weight: 500;
    }

    .ah-ticker {
        overflow: hidden;
        background: var(--ah-mint);
        color: var(--ah-dark);
        padding-block: 20px;
    }

    .ah-ticker-track {
        display: flex;
        width: max-content;
        animation: ah-ticker 36s linear infinite;
    }

    .ah-ticker-group {
        display: flex;
        flex: none;
        align-items: center;
    }

    .ah-ticker-group span {
        padding-inline: 36px;
        font-family: var(--font-serif);
        font-size: clamp(22px, 2.5vw, 36px);
        white-space: nowrap;
    }

    .ah-ticker-group i {
        font-style: normal;
        font-size: 22px;
    }

    .ah-section {
        padding-block: clamp(80px, 9vw, 144px);
    }

    .ah-label {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 40px;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: .12em;
    }

    .ah-label > span {
        font-family: var(--font-display);
        font-size: 12px;
        color: var(--ah-blue);
        letter-spacing: .04em;
    }

    .ah-label::after {
        content: '';
        height: 1px;
        flex: 1;
        background: currentColor;
        opacity: .2;
    }

    .ah .ah-h2 {
        font-family: var(--font-serif);
        font-size: clamp(32px, 3.7vw, 56px);
        font-weight: 600;
        line-height: 1.5;
        letter-spacing: -.025em;
    }

    .ah .ah-body {
        font-size: 14px;
        line-height: 2.1;
        color: var(--ah-muted);
    }

    .ah-concept-grid {
        display: grid;
        grid-template-columns: 1.35fr .65fr;
        gap: clamp(40px, 8vw, 120px);
        align-items: center;
    }

    .ah .ah-concept-title {
        font-family: var(--font-serif);
        font-size: clamp(30px, 4.1vw, 62px);
        line-height: 1.65;
        letter-spacing: -.035em;
        font-weight: 600;
    }

    .ah-concept-title span {
        color: var(--ah-blue);
    }

    .ah-concept-photo {
        overflow: hidden;
        aspect-ratio: 4 / 3;
        margin-bottom: 28px;
    }

    .ah-concept-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: saturate(.65);
    }

    .ah-concept-side > p {
        font-size: 14px;
        line-height: 2.1;
        color: var(--ah-muted);
    }

    .ah-works {
        background: #e8e5da;
    }

    .ah-heading-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 32px;
        margin-bottom: 56px;
    }

    .ah-heading-row > .ah-body {
        max-width: 380px;
    }

    .ah-work-visual {
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        overflow: hidden;
        background: var(--ah-blue);
        padding: clamp(40px, 6vw, 90px) 10% 0;
        isolation: isolate;
    }

    .ah-work-arch {
        position: absolute;
        z-index: -1;
        width: 52%;
        height: 90%;
        bottom: 0;
        border: 1px solid rgba(255, 255, 255, .45);
        border-bottom: 0;
        border-radius: 999px 999px 0 0;
        box-shadow: 0 0 0 36px rgba(255, 255, 255, .04), 0 0 0 72px rgba(255, 255, 255, .035);
    }

    .ah-work-window {
        width: 100%;
        max-width: 960px;
        overflow: hidden;
        border-radius: 10px 10px 0 0;
        background: white;
        box-shadow: 0 20px 70px rgba(5, 18, 55, .35);
        transition: transform .7s var(--ease-out-expo);
    }

    .ah-work-visual:hover .ah-work-window {
        transform: translateY(-12px);
    }

    .ah-work-info {
        display: grid;
        grid-template-columns: 1fr 1.2fr auto;
        align-items: center;
        gap: 40px;
        padding-block: 32px;
        border-bottom: 1px solid var(--ah-line);
    }

    .ah-tags {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    .ah-tags span {
        border: 1px solid var(--ah-line);
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 11px;
    }

    .ah-work-info h3 {
        font-family: var(--font-display);
        font-size: 36px;
        line-height: 1.2;
        letter-spacing: -.03em;
    }

    .ah-work-info > p {
        font-size: 14px;
        line-height: 2;
        color: var(--ah-muted);
    }

    .ah-circle {
        display: grid;
        place-items: center;
        width: 64px;
        height: 64px;
        border: 1px solid var(--ah-ink);
        border-radius: 50%;
        font-size: 24px;
        transition: background .25s, color .25s;
    }

    .ah-circle:hover {
        background: var(--ah-ink);
        color: var(--ah-paper);
    }

    .ah-services-grid {
        display: grid;
        grid-template-columns: .8fr 1.2fr;
        gap: clamp(40px, 8vw, 120px);
    }

    .ah-services-head .ah-h2 {
        margin-bottom: 28px;
    }

    .ah-services-head .ah-textlink {
        margin-top: 36px;
    }

    .ah-service {
        display: grid;
        grid-template-columns: 36px 1fr 32px;
        gap: 20px;
        align-items: start;
        padding: 32px 0;
        border-top: 1px solid var(--ah-line);
        transition: padding .35s var(--ease-out-expo), background .35s, color .35s;
    }

    .ah-service:last-child {
        border-bottom: 1px solid var(--ah-line);
    }

    .ah-service-num {
        padding-top: 10px;
        font-family: var(--font-display);
        font-size: 12px;
        color: var(--ah-blue);
    }

    .ah-service h3 {
        font-family: var(--font-serif);
        font-size: clamp(25px, 2.5vw, 36px);
        font-weight: 600;
        line-height: 1.5;
    }

    .ah-service p {
        margin-top: 10px;
        font-size: 13px;
        line-height: 1.9;
        color: var(--ah-muted);
    }

    .ah-service-arrow {
        align-self: center;
        font-size: 25px;
        transition: transform .3s;
    }

    @media (hover: hover) {
        .ah-service:hover {
            padding-inline: 20px;
            background: #e8e5da;
            color: var(--ah-blue);
        }

        .ah-service:hover .ah-service-arrow {
            transform: translate(3px, -3px);
        }
    }

    .ah-strengths {
        background: var(--ah-dark);
        color: var(--ah-paper);
    }

    .ah-strengths .ah-label > span {
        color: var(--ah-mint);
    }

    .ah-strengths .ah-body {
        color: #bdc7bf;
    }

    .ah-strength-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
    }

    .ah-strength {
        padding: 28px 28px 8px;
        border-top: 1px solid rgba(255, 255, 255, .25);
    }

    .ah-strength:first-child {
        padding-left: 0;
    }

    .ah-strength:last-child {
        padding-right: 0;
    }

    .ah-strength + .ah-strength {
        border-left: 1px solid rgba(255, 255, 255, .14);
    }

    .ah-strength-num {
        display: block;
        margin-bottom: 48px;
        font-family: var(--font-display);
        color: var(--ah-mint);
        font-size: 13px;
    }

    .ah-strength h3 {
        font-family: var(--font-serif);
        font-size: clamp(28px, 2.8vw, 40px);
        font-weight: 600;
        line-height: 1.4;
    }

    .ah .ah-strength-hook {
        margin-top: 16px;
        color: var(--ah-mint);
        font-size: 13px;
    }

    .ah-strength > p:last-child {
        margin-top: 18px;
        color: #bdc7bf;
        font-size: 13px;
        line-height: 2;
    }

    .ah-support-grid {
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        gap: clamp(40px, 6vw, 96px);
        align-items: start;
    }

    .ah-support .ah-h2 {
        font-size: clamp(28px, 3vw, 44px);
    }

    .ah .ah-support-lead {
        margin: 32px 0 12px;
        font-size: 18px;
        font-weight: 700;
    }

    .ah-support-list {
        margin-top: 36px !important;
    }

    .ah-support-list > div {
        display: grid;
        grid-template-columns: 110px 1fr;
        gap: 16px;
        padding-block: 18px;
        border-top: 1px solid var(--ah-line);
        font-size: 13px;
        line-height: 1.8;
    }

    .ah-support-list > div:last-child {
        border-bottom: 1px solid var(--ah-line);
    }

    .ah-support-list dt {
        font-weight: 700;
    }

    .ah-support-list dd {
        color: var(--ah-muted);
    }

    .ah-compare {
        min-width: 0;
        background: #faf8f1;
        padding: 32px;
    }

    .ah-compare h3 {
        font-family: var(--font-serif);
        font-size: 23px;
        margin-bottom: 24px;
    }

    .ah-table-scroll {
        overflow-x: auto;
    }

    .ah-compare table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 12px;
        line-height: 1.7;
        text-align: center;
    }

    .ah-compare th,
    .ah-compare td {
        padding: 17px 8px;
        border-bottom: 1px solid var(--ah-line);
        overflow-wrap: anywhere;
    }

    .ah-compare thead th {
        font-weight: 500;
        vertical-align: bottom;
    }

    .ah-compare tbody th {
        text-align: left;
        font-weight: 500;
        padding-left: 0;
    }

    .ah-compare td {
        color: var(--ah-muted);
    }

    .ah-compare .ah-compare-us {
        background: #e3ebfa;
        color: var(--ah-blue);
        font-weight: 700;
    }

    .ah-compare thead .ah-compare-us {
        background: var(--ah-blue);
        color: white;
        font-family: var(--font-display);
    }

    .ah .ah-table-hint {
        display: none;
        margin-top: 14px;
        font-size: 11px;
        color: var(--ah-muted);
    }

    .ah-blog {
        background: #e8e5da;
    }

    .ah-blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }

    .ah-blog-card {
        display: block;
        padding-top: 22px;
        border-top: 1px solid rgba(23, 32, 28, .35);
    }

    .ah-blog-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        font-size: 12px;
        color: var(--ah-muted);
    }

    .ah-blog-meta > span {
        font-size: 22px;
        color: var(--ah-ink);
        transition: transform .25s;
    }

    .ah-blog-card h3 {
        font-family: var(--font-serif);
        font-size: 23px;
        font-weight: 600;
        line-height: 1.65;
        transition: color .25s;
    }

    .ah-blog-card > p {
        margin-top: 16px;
        font-size: 13px;
        line-height: 2;
        color: var(--ah-muted);
    }

    .ah-blog-card:hover h3 {
        color: var(--ah-blue);
    }

    .ah-blog-card:hover .ah-blog-meta > span {
        transform: translate(3px, -3px);
    }

    .ah-faq-grid {
        display: grid;
        grid-template-columns: .8fr 1.2fr;
        gap: clamp(40px, 8vw, 120px);
    }

    .ah-faq-grid .ah-textlink {
        margin-top: 32px;
    }

    .ah-faq-list {
        border-top: 1px solid var(--ah-line);
    }

    .ah-faq-list .faq-item {
        border-bottom: 1px solid var(--ah-line);
    }

    .ah-faq-list .faq-trigger {
        align-items: center;
        min-height: 88px;
        padding: 20px 0;
        background: transparent;
        color: var(--ah-ink);
        cursor: pointer;
    }

    .ah-faq-list .faq-q {
        min-width: 40px;
        padding: 0;
        justify-content: flex-start;
        background: none;
        clip-path: none;
        color: var(--ah-blue);
        font-family: var(--font-display);
        font-weight: 600;
    }

    .ah-faq-list .faq-question {
        padding: 0 12px 0 0;
        font-size: 15px;
        font-weight: 500;
    }

    .ah-faq-list .faq-chevron {
        color: var(--ah-ink);
    }

    .ah-faq-list .faq-panel {
        background: transparent;
    }

    .ah-faq-list .faq-answer {
        padding: 0 24px 24px 40px;
        color: var(--ah-muted);
        font-weight: 400;
    }

    .ah-contact {
        position: relative;
        overflow: hidden;
        background: var(--ah-blue);
        color: #fff;
        text-align: center;
        padding-block: clamp(90px, 11vw, 160px);
    }

    .ah-contact-inner {
        position: relative;
        z-index: 1;
    }

    .ah .ah-contact-kicker {
        font-size: 12px;
        letter-spacing: .16em;
        margin-bottom: 28px;
    }

    .ah-contact h2 {
        font-family: var(--font-serif);
        font-size: clamp(40px, 6vw, 88px);
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -.03em;
    }

    .ah .ah-contact-lead {
        margin: 28px 0 36px;
        font-size: 14px;
        line-height: 2;
    }

    .ah-contact ul {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px 28px;
        padding: 0;
        margin-top: 28px;
        list-style: none;
        font-size: 12px;
    }

    .ah-contact-arches {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .ah-contact-arches i {
        position: absolute;
        bottom: -30%;
        left: 50%;
        width: 1400px;
        height: 1400px;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        transform: translateX(-50%);
    }

    .ah-contact-arches i:nth-child(2) { width: 1100px; height: 1100px; bottom: -20%; }
    .ah-contact-arches i:nth-child(3) { width: 800px; height: 800px; bottom: -10%; }
    .ah-contact-arches i:nth-child(4) { width: 500px; height: 500px; bottom: 0; }

    .ah .ah-reveal {
        transition: opacity .8s var(--ease-out-expo), transform .8s var(--ease-out-expo);
    }

    @media (scripting: enabled) {
        .ah .ah-reveal:not(.is-visible) {
            opacity: 0;
            transform: translateY(24px);
        }
    }

    .ah a:focus-visible,
    .ah [tabindex]:focus-visible {
        outline: 2px solid #1748c8;
        outline-offset: 5px;
    }

    .ah-hero a:focus-visible,
    .ah-contact a:focus-visible {
        outline-color: #fff;
    }

    @keyframes ah-enter {
        from { opacity: 0; transform: translateY(100%); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes ah-fade {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes ah-ticker {
        to { transform: translateX(-50%); }
    }

    @media (min-width: 1024px) and (max-width: 1200px) {
        .ah .ah-hero-title {
            font-size: 5.1vw;
        }

        .ah-hero-grid {
            grid-template-columns: 1.2fr .8fr;
        }
    }

    @media (max-width: 1023px) {
        .ah-hero-inner {
            padding-top: 96px;
        }

        .ah-hero-grid {
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .ah .ah-hero-title {
            font-size: clamp(36px, 6.4vw, 60px);
        }

        .ah-hero-art {
            height: 420px;
        }

        .ah-support-grid {
            grid-template-columns: 1fr;
        }

        .ah-strength {
            padding-inline: 16px;
        }

        .ah-strength h3 {
            font-size: 28px;
        }

        .ah-services-grid {
            gap: 40px;
        }
    }

    @media (max-width: 767px) {
        .ah-wrap {
            padding-inline: 22px;
        }.ah-hero-inner {
            padding-top: 82px;
        }

        .ah-hero-top {
            font-size: 10px;
            letter-spacing: .02em;
            padding-bottom: 14px;
        }

        .ah-hero-grid {
            grid-template-columns: 1fr;
            gap: 36px;
            padding-block: 40px 36px;
        }

        .ah .ah-hero-title {
            font-size: clamp(32px, 10.1vw, 64px);
            line-height: 1.4;
        }

        .ah .ah-hero-lead {
            margin-top: 22px;
            font-size: 13px;
            line-height: 1.9;
        }

        .ah-actions {
            gap: 22px;
            margin-top: 26px;
        }

        .ah-btn {
            min-height: 50px;
            gap: 24px;
            padding: 12px 22px;
        }

        .ah-hero-art {
            width: 90%;
            height: auto;
            aspect-ratio: 1 / .95;
            justify-self: center;
            margin-left: 4%;
        }

        .ah-art-seal {
            width: 80px;
            font-size: 11px;
        }

        .ah-hero-bottom {
            grid-template-columns: 1fr 1fr;
            padding-block: 18px;
            gap: 12px;
            font-size: 10px;
        }

        .ah .ah-hero-word {
            display: none;
        }

        .ah-hero-price strong {
            font-size: 14px;
            margin-left: 4px;
        }

        .ah-ticker {
            padding-block: 14px;
        }

        .ah-ticker-group span {
            padding-inline: 22px;
        }

        .ah-section {
            padding-block: 76px;
        }

        .ah-label {
            margin-bottom: 28px;
        }

        .ah .ah-h2 {
            font-size: clamp(28px, 7.5vw, 44px);
        }

        .ah-concept-grid,
        .ah-services-grid,
        .ah-faq-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .ah .ah-concept-title {
            font-size: clamp(25px, 6.8vw, 42px);
            line-height: 1.7;
        }

        .ah-concept-photo {
            aspect-ratio: 16 / 9;
            margin-bottom: 22px;
        }

        .ah-heading-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 24px;
            margin-bottom: 36px;
        }

        .ah-work-visual {
            padding: 48px 16px 0;
        }

        .ah-work-arch {
            width: 80%;
        }

        .ah-work-info {
            grid-template-columns: 1fr auto;
            gap: 18px;
            padding-block: 24px;
        }

        .ah-work-info > p {
            grid-column: 1 / -1;
            grid-row: 2;
            font-size: 13px;
        }

        .ah-work-info h3 {
            font-size: 30px;
        }

        .ah-circle {
            width: 48px;
            height: 48px;
            font-size: 20px;
        }

        .ah-desktop-br {
            display: none;
        }

        .ah-service {
            grid-template-columns: 24px 1fr 20px;
            gap: 12px;
            padding-block: 26px;
        }

        .ah-service-num {
            padding-top: 7px;
        }

        .ah-strength-grid {
            grid-template-columns: 1fr 1fr;
        }

        .ah-strength,
        .ah-strength:first-child,
        .ah-strength:last-child {
            padding: 24px 16px 28px;
            border-left: 0;
        }

        .ah-strength:nth-child(odd) {
            padding-left: 0;
        }

        .ah-strength:nth-child(even) {
            border-left: 1px solid rgba(255, 255, 255, .14);
            padding-right: 0;
        }

        .ah-strength-num {
            margin-bottom: 24px;
        }

        .ah-strength h3 {
            font-size: 25px;
        }

        .ah-strength > p:last-child {
            font-size: 12px;
            line-height: 1.9;
        }

        .ah-support .ah-h2 {
            font-size: clamp(25px, 6.5vw, 40px);
        }

        .ah-compare {
            padding: 22px 16px;
        }

        .ah-compare table {
            min-width: 490px;
        }

        .ah .ah-table-hint {
            display: block;
        }

        .ah-blog-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .ah-blog-meta {
            margin-bottom: 14px;
        }

        .ah-blog-card h3 {
            font-size: 22px;
        }

        .ah-faq-grid {
            gap: 28px;
        }

        .ah-faq-list .faq-trigger {
            min-height: 72px;
        }

        .ah-faq-list .faq-q {
            min-width: 30px;
        }

        .ah-faq-list .faq-question {
            font-size: 14px;
        }

        .ah-faq-list .faq-answer {
            padding: 0 0 22px 30px;
        }

        .ah-contact h2 {
            font-size: clamp(34px, 9vw, 56px);
        }

        .ah-contact ul {
            gap: 8px 18px;
            font-size: 11px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ah *,
        .ah *::before,
        .ah *::after {
            animation: none !important;
            transition: none !important;
        }

        .ah .ah-reveal:not(.is-visible) {
            opacity: 1;
            transform: none;
        }

        .ah-work-visual:hover .ah-work-window,
        .ah-btn:hover {
            transform: none;
        }
    }

    .ah .ah-icon {
        display: inline-block;
        width: 18px;
        height: 18px;
        flex: none;
        vertical-align: middle;
    }

    .ah-ticker-group i {
        display: inline-flex;
    }

    .ah-ticker-group .ah-icon {
        width: 22px;
        height: 22px;
    }

    .ah-circle .ah-icon {
        width: 22px;
        height: 22px;
    }

    .ah-art-orbit {
        width: 88%;
        right: 4%;
        top: 2%;
    }

    .ah-art-arch-back {
        right: 8%;
        width: 61%;
        height: 90%;
        top: 5%;
        transform: rotate(7deg);
    }

    .ah-art-arch-front {
        right: 16%;
        width: 61%;
    }

    .ah-art-seal {
        right: 3%;
    }.ah p,
    .ah dd,
    .ah h2,
    .ah h3 {
        word-break: normal;
        overflow-wrap: break-word;
        line-break: strict;
    }

    .ah .ah-body,
    .ah-concept-side > p,
    .ah-strength > p,
    .ah-blog-card > p {
        text-wrap: pretty;
    }

    @media (min-width: 768px) {
        .ah-support .ah-h2 {
            max-width: 12em;
            text-wrap: balance;
        }
    }

    @media (max-width: 767px) {
        .ah .ah-strengths .ah-h2 {
            font-size: clamp(23px, 6.7vw, 40px);
        }

        .ah-compare table {
            min-width: 560px;
        }
    }

    .ah-faq-list .faq-q {
        font-family: var(--font-sans);
        line-height: 1;
    }

    .ah-nowrap { display: block; }

    @media (min-width: 768px) and (max-width: 1023px) {
        .ah-hero-inner {
            min-height: auto;
        }

        .ah-hero-grid {
            grid-template-columns: 1fr;
            gap: 40px;
            padding-block: 56px 40px;
        }

        .ah .ah-hero-title {
            font-size: clamp(52px, 8vw, 76px);
        }

        .ah-hero-art {
            width: 76%;
            height: 480px;
            justify-self: center;
        }
    }

    @media (min-width: 1024px) and (max-height: 800px) {
        .ah-hero-inner {
            padding-top: 90px;
        }

        .ah-hero-grid {
            padding-block: 20px;
        }

        .ah .ah-hero-title {
            font-size: clamp(42px, 4.8vw, 68px);
            line-height: 1.25;
        }

        .ah .ah-hero-lead {
            margin-top: 18px;
        }

        .ah-actions {
            margin-top: 22px;
        }

        .ah-hero-art {
            height: 420px;
        }

        .ah-hero-bottom {
            padding-block: 14px;
        }
    }

    @media (max-width: 359px) {
        .ah-hero-top {
            flex-wrap: wrap;
            gap: 6px;
        }

        .ah .ah-hero-lead br {
            display: none;
        }
    }
        .ah-hero-inner {
            padding-top: 128px;
        }

        @media (max-width: 1023px) {
            .ah-hero-inner {
                padding-top: 108px;
            }
        }

        @media (max-width: 767px) {
            .ah-hero-inner {
                padding-top: 92px;
            }
        }
    </style>

    <div class="ah">
        <section class="ah-hero" aria-labelledby="ah-title">
            <div class="ah-wrap ah-hero-inner">
                <div class="ah-hero-top">
                    <p><span class="ah-dot" aria-hidden="true"></span>ARC ONE（アークワン）</p>
                    <p>中小企業のためのホームページ制作</p>
                </div>

                <div class="ah-hero-grid">
                    <div class="ah-hero-copy">
                        <h1 id="ah-title" class="ah-hero-title">
                            <span><span>まだ知られていない</span></span>
                            <span><span>価値を、</span></span>
                            <span><span class="ah-accent">未来の出会いへ。</span></span>
                        </h1>
                        <p class="ah-hero-lead">
                            その会社にしかない魅力を、伝わるかたちに。<br>
                            一社ごとに設計する、オリジナルのホームページ。
                        </p>
                        <div class="ah-actions">
                            <a href="{{ route('contact') }}" class="ah-btn ah-btn-light">
                                無料相談する <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span>
                            </a>
                            <a href="#home-works" class="ah-textlink ah-textlink-light">
                                制作実績を見る <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v16m-6-6 6 6 6-6"/></svg></span>
                            </a>
                        </div>
                    </div>

                    <div class="ah-hero-art" aria-hidden="true">
                        <div class="ah-art-orbit"></div>
                        <div class="ah-art-arch ah-art-arch-back"></div>
                        <div class="ah-art-arch ah-art-arch-front">
                            <img src="{{ asset('images/fv/sky-city.jpg') }}" alt="" width="1920" height="1280" fetchpriority="high">
                        </div>
                        <div class="ah-art-window">
                            <div class="ah-window-bar"><i></i><i></i><i></i><span>salesdata.jp/lp/</span></div>
                            <img src="{{ asset('images/home/salesdata-pc.webp') }}" alt="" width="1280" height="800">
                        </div>
                        <div class="ah-art-seal">
                            <span>一社ごとに、<br>ひとつずつ。</span>
                        </div>
                    </div>
                </div>

                <div class="ah-hero-bottom">
                    <a href="#home-concept" class="ah-scroll"><span aria-hidden="true"></span>スクロールして見る</a>
                    <p class="ah-hero-word" aria-hidden="true">ARC ONE</p>
                    <p class="ah-hero-price">ホームページ制作 <strong>10万円〜</strong></p>
                </div>
            </div>
        </section>

        <div class="ah-ticker" aria-hidden="true">
            <div class="ah-ticker-track">
                @for ($repeat = 0; $repeat < 2; $repeat++)
                    <div class="ah-ticker-group">
                        @foreach (['ホームページ制作', 'LP制作', 'ロゴ制作', '名刺制作'] as $item)
                            <span>{{ $item }}</span><i><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M2 12h20M5 5l14 14M19 5 5 19"/></svg></i>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        <section id="home-concept" class="ah-section ah-concept" aria-labelledby="ah-concept-title">
            <div class="ah-wrap">
                <div class="ah-label"><span>01</span> アークワンのものづくり</div>
                <div class="ah-concept-grid">
                    <h2 id="ah-concept-title" class="ah-concept-title ah-reveal" data-reveal>
                        伝える価値は、<br>
                        すでに御社の中にある。<br>
                        <span>それを、届くデザインへ。</span>
                    </h2>
                    <div class="ah-concept-side ah-reveal" data-reveal>
                        <div class="ah-concept-photo">
                            <img src="{{ asset('images/fv/studio.jpg') }}" alt="デザイン資料を広げた制作スタジオ" width="1920" height="1280" loading="lazy" decoding="async">
                        </div>
                        <p>何を載せればいいかわからない。本業が忙しくて時間がない。制作費用が高い。そんな悩みから、一緒に整理していきます。AIで制作工程を効率化し、最後の仕上げは人が丁寧に確認します。</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="home-works" class="ah-section ah-works" aria-labelledby="ah-works-title">
            <div class="ah-wrap">
                <div class="ah-label"><span>02</span> 制作実績</div>
                <div class="ah-heading-row ah-reveal" data-reveal>
                    <h2 id="ah-works-title" class="ah-h2">かたちになった、<br>企業の魅力。</h2>
                    <a href="{{ route('works') }}" class="ah-textlink">すべての実績を見る <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span></a>
                </div>

                <article class="ah-work ah-reveal" data-reveal>
                    <a href="https://salesdata.jp/lp/" class="ah-work-visual" target="_blank" rel="noopener noreferrer" aria-label="SalesDataの制作サイトを見る（新しいタブで開きます）">
                        <div class="ah-work-arch" aria-hidden="true"></div>
                        <div class="ah-work-window">
                            <div class="ah-window-bar" aria-hidden="true"><i></i><i></i><i></i><span>salesdata.jp/lp/</span></div>
                            <img src="{{ asset('images/home/salesdata-pc.webp') }}" alt="SalesDataのランディングページ" width="1280" height="800" loading="lazy" decoding="async">
                        </div>
                    </a>
                    <div class="ah-work-info">
                        <div>
                            <div class="ah-tags"><span>営業支援・SaaS</span><span>LP制作</span></div>
                            <h3>SalesData</h3>
                        </div>
                        <p>全国の法人データ・求人情報・最新プレスリリースを活用し、営業リスト作成を効率化する営業支援サービスのLP。PCとスマホ、両方の体験を丁寧に設計しています。</p>
                        <a href="https://salesdata.jp/lp/" class="ah-circle" target="_blank" rel="noopener noreferrer" aria-label="SalesDataの詳細を見る（新しいタブで開きます）"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></a>
                    </div>
                </article>
            </div>
        </section>

        <section class="ah-section ah-services" aria-labelledby="ah-services-title">
            <div class="ah-wrap ah-services-grid">
                <div class="ah-services-head ah-reveal" data-reveal>
                    <div class="ah-label"><span>03</span> サービス</div>
                    <h2 id="ah-services-title" class="ah-h2">企業の魅力を、<br>ひとつの<br class="ah-desktop-br">世界観に。</h2>
                    <p class="ah-body">Webサイトからロゴ、名刺まで。会社の価値が伝わる体験を、一貫して設計します。</p>
                    <a href="{{ route('services') }}" class="ah-textlink">サービスを詳しく見る <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span></a>
                </div>
                <div class="ah-service-list">
                    @foreach ([
                        ['title' => 'ホームページ制作', 'text' => '企業の価値を伝えるコーポレートサイト制作。信頼と問い合わせにつながる設計を行います。'],
                        ['title' => 'LP制作', 'text' => 'お問い合わせ・売上につながるランディングページ制作。訴求と導線を一本化します。'],
                        ['title' => 'ロゴ制作', 'text' => '企業の想いを形にするロゴデザイン。長く使える、シンプルで強い記号を設計します。'],
                        ['title' => '名刺制作', 'text' => 'ブランドイメージを統一した名刺デザイン。第一印象から一貫した世界観をつくります。'],
                    ] as $service)
                        <a href="{{ route('services') }}" class="ah-service ah-reveal" data-reveal>
                            <span class="ah-service-num">0{{ $loop->iteration }}</span>
                            <div>
                                <h3>{{ $service['title'] }}</h3>
                                <p>{{ $service['text'] }}</p>
                            </div>
                            <span class="ah-service-arrow" aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ah-section ah-strengths" aria-labelledby="ah-strengths-title">
            <div class="ah-wrap">
                <div class="ah-label"><span>04</span> 選ばれる理由</div>
                <div class="ah-heading-row ah-reveal" data-reveal>
                    <h2 id="ah-strengths-title" class="ah-h2">ARC ONEだから実現できる<br>ホームページ制作</h2>
                    <p class="ah-body">品質にも、時間にも、予算にも。<br>中小企業が納得して任せられる制作を目指しています。</p>
                </div>
                <div class="ah-strength-grid">
                    @foreach ([
                        ['title' => '高品質', 'hook' => '人が最終確認', 'text' => 'デザイン・構成・文言まで、人が最終確認。妥協のない仕上がりを守ります。'],
                        ['title' => '短納期', 'hook' => 'AIで工程を短縮', 'text' => 'AIで制作工程を効率化しつつ、必要な確認は丁寧に。スピーディに公開まで導きます。'],
                        ['title' => '低価格', 'hook' => '無駄な工程をカット', 'text' => '無駄な工程を省き、中小企業が続けやすい価格で本格的なサイトを提供します。'],
                        ['title' => 'フルカスタム', 'hook' => '一社ごとの設計', 'text' => 'テンプレート任せではなく、御社の価値と業界に合わせた設計・デザインを行います。'],
                    ] as $strength)
                        <article class="ah-strength ah-reveal" data-reveal>
                            <span class="ah-strength-num">0{{ $loop->iteration }}</span>
                            <h3>{{ $strength['title'] }}</h3>
                            <p class="ah-strength-hook">{{ $strength['hook'] }}</p>
                            <p>{{ $strength['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ah-section ah-support" aria-labelledby="ah-support-title">
            <div class="ah-wrap">
                <div class="ah-label"><span>05</span> 公開後のサポート</div>
                <div class="ah-support-grid">
                    <div class="ah-reveal" data-reveal>
                        <h2 id="ah-support-title" class="ah-h2">選ぶのは、作り方ではなく付き合い方です。</h2>
                        <p class="ah-support-lead">公開後も、話せる相手がいます。</p>
                        <p class="ah-body">電話番号の変更、お知らせの追加、問い合わせが来ないときの相談まで。公開したあとも担当が対応し、会社の顔となるホームページを一緒に育てていきます。</p>
                        <dl class="ah-support-list">
                            <div><dt>修正対応</dt><dd>電話番号や営業時間、誤字などの修正を担当が受け取ります。</dd></div>
                            <div><dt>更新サポート</dt><dd>お知らせやスタッフ紹介など、伝えたい内容をこちらで反映します。</dd></div>
                            <div><dt>運用相談</dt><dd>公開後のデータやお悩みをもとに、次の改善を一緒に考えます。</dd></div>
                        </dl>
                    </div>
                    <div class="ah-compare ah-reveal" data-reveal>
                        <h3>制作方法ごとの比較</h3>
                        <div class="ah-table-scroll" tabindex="0" role="region" aria-label="制作方法ごとの比較表">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col"><span class="sr-only">比較項目</span></th>
                                        <th scope="col" class="ah-compare-us">ARC ONE</th>
                                        <th scope="col">AIで自分で作る</th>
                                        <th scope="col">一般的な制作会社</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ([
                                        ['制作費用', '10万円〜', 'ツール代のみ', '50万円〜'],
                                        ['運用費用', 'サポートプランあり', '自己対応', '別途保守契約'],
                                        ['デザイン', 'オリジナル', 'テンプレート中心', '案件による'],
                                        ['セキュリティ対策', 'SSL・公開後の管理相談', '自己設定', '納品時に対応'],
                                        ['分析・改善', 'AI × 人が伴走', '自分で検証', '追加費用になりやすい'],
                                        ['公開後', '担当と改善できる', '作って終わりになりやすい', '納品までが中心'],
                                    ] as $row)
                                        <tr>
                                            <th scope="row">{{ $row[0] }}</th>
                                            <td class="ah-compare-us">{{ $row[1] }}</td>
                                            <td>{{ $row[2] }}</td>
                                            <td>{{ $row[3] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="ah-table-hint">表は横にスクロールしてご覧いただけます。</p>
                    </div>
                </div>
            </div>
        </section>

        @if ($latestPosts->isNotEmpty())
            <section class="ah-section ah-blog" aria-labelledby="ah-blog-title">
                <div class="ah-wrap">
                    <div class="ah-label"><span>06</span> ブログ</div>
                    <div class="ah-heading-row ah-reveal" data-reveal>
                        <h2 id="ah-blog-title" class="ah-h2">Web制作の知見を、<br>わかりやすく。</h2>
                        <a href="{{ route('blog.index') }}" class="ah-textlink">ブログ一覧を見る <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span></a>
                    </div>
                    <div class="ah-blog-grid">
                        @foreach ($latestPosts as $post)
                            <a href="{{ route('blog.show', $post) }}" class="ah-blog-card ah-reveal" data-reveal>
                                <div class="ah-blog-meta">
                                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('Y.m.d') }}</time>
                                    <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span>
                                </div>
                                <h3>{{ $post->title }}</h3>
                                @if ($post->excerpt)
                                    <p>{{ $post->excerpt }}</p>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="ah-section ah-faq" aria-labelledby="ah-faq-title">
            <div class="ah-wrap ah-faq-grid">
                <div class="ah-reveal" data-reveal>
                    <div class="ah-label"><span>{{ $latestPosts->isNotEmpty() ? '07' : '06' }}</span> ご質問</div>
                    <h2 id="ah-faq-title" class="ah-h2">よくある質問</h2>
                    <a href="{{ route('faq') }}" class="ah-textlink">すべての質問を見る <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span></a>
                </div>
                <div class="ah-faq-list">
                    @foreach ($faqs as $faq)
                        <x-faq-item :question="$faq['q']" :paragraphs="$faq['paragraphs']" />
                    @endforeach
                </div>
            </div>
        </section>

        <section class="ah-contact" aria-labelledby="ah-contact-title">
            <div class="ah-contact-arches" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
            <div class="ah-wrap ah-contact-inner ah-reveal" data-reveal>
                <p class="ah-contact-kicker">ARC ONE（アークワン）</p>
                <h2 id="ah-contact-title">御社の価値を、<br>次の出会いへ。</h2>
                <p class="ah-contact-lead">現状の課題やご希望を伺いながら、最適なご提案をいたします。</p>
                <a href="{{ route('contact') }}" class="ah-btn ah-btn-light">無料相談する <span aria-hidden="true"><svg class="ah-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg></span></a>
                <ul><li>相談無料</li><li>オンライン可</li><li>無理な営業はしません</li></ul>
            </div>
        </section>
    </div>
@endsection
