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
        .fv {
            --fv-ink: #102b2a;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            min-height: 100svh;
            min-height: 100dvh;
            background:
                radial-gradient(ellipse at 15% 20%, #d8f8e9 0, transparent 48%),
                radial-gradient(ellipse at 85% 65%, #d5e8ff 0, transparent 50%),
                #f5f7f1;
            color: var(--fv-ink);
        }

        .fv *,
        .fv *::before,
        .fv *::after {
            box-sizing: border-box;
        }

        .fv-grid {
            position: absolute;
            inset: 0;
            z-index: -1;
            opacity: .45;
            background-image:
                linear-gradient(rgba(16, 75, 70, .07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(16, 75, 70, .07) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse at center, #000 10%, transparent 75%);
            pointer-events: none;
        }

        .fv-stage {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 1440px;
            min-height: 100svh;
            min-height: 100dvh;
            margin: auto;
            padding: calc(112px + env(safe-area-inset-top, 0px)) 24px calc(100px + env(safe-area-inset-bottom, 0px));
            text-align: center;
        }

        .fv-visual {
            position: relative;
            width: 100%;
            max-width: 1280px;
            height: clamp(300px, 31vw, 440px);
            display: grid;
            place-items: center;
            perspective: 1000px;
        }

        .fv-orbit {
            position: absolute;
            left: 50%;
            top: 50%;
            width: min(78vw, 900px);
            height: 88%;
            border: 1px solid rgba(0, 114, 150, .2);
            border-radius: 50%;
            transform: translate(-50%, -50%) rotate(-12deg);
            pointer-events: none;
        }

        .fv-orbit::before {
            content: '';
            position: absolute;
            inset: 9% 12%;
            border: 1px dashed rgba(0, 114, 150, .25);
            border-radius: 50%;
            animation: fv-spin 30s linear infinite;
        }

        .fv-blob {
            position: absolute;
            left: 50%;
            top: 50%;
            width: min(54vw, 700px);
            height: 90%;
            transform: translate(-50%, -50%);
            background: linear-gradient(125deg, #7ef0bc, #00c98b 42%, #1688df 100%);
            border-radius: 58% 42% 55% 45% / 45% 55% 45% 55%;
            animation: fv-morph 9s ease-in-out infinite alternate;
            opacity: .9;
        }

        .fv-brand-wrap {
            position: relative;
            z-index: 3;
            width: 100%;
            transform: translate3d(calc(var(--fv-x, 0) * -10px), calc(var(--fv-y, 0) * -8px), 0);
            transition: transform .4s ease-out;
        }

        .fv-reading {
            margin: 0 0 12px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .38em;
            color: var(--fv-ink);
        }

        .fv-brand {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: .16em;
            margin: 0;
            font-family: var(--font-display);
            font-size: clamp(56px, 8.6vw, 126px);
            font-weight: 800;
            line-height: .95;
            letter-spacing: -.065em;
            color: #102b2a;
            white-space: nowrap;
        }

        .fv-word {
            display: inline-flex;
        }

        .fv-letter {
            display: inline-block;
            animation:
                fv-letter-in 1s cubic-bezier(.16, 1, .3, 1) both,
                fv-letter-wave 4.8s ease-in-out infinite;
            animation-delay: calc(var(--i) * .08s), calc(1.2s + var(--i) * .16s);
            text-shadow: 0 5px 0 rgba(255, 255, 255, .65);
        }

        .fv-word:last-child .fv-letter {
            color: #fff;
            -webkit-text-stroke: 1px #102b2a;
            text-shadow: 0 2px 0 #102b2a, 0 4px 0 #102b2a, 0 7px 16px rgba(16, 43, 42, .22);
        }

        .fv-card-position {
            position: absolute;
            z-index: 2;
            width: clamp(140px, 17vw, 245px);
            transform: translate3d(calc(var(--fv-x, 0) * var(--depth, 20px)), calc(var(--fv-y, 0) * var(--depth, 20px)), 0);
            transition: transform .5s ease-out;
        }

        .fv-card {
            overflow: hidden;
            padding: 7px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 22px 45px rgba(16, 55, 65, .18);
            animation: fv-float var(--duration, 6s) ease-in-out infinite alternate;
        }

        .fv-card img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 11;
            object-fit: cover;
            border-radius: 12px;
        }

        .fv-card-one {
            left: 3%;
            top: 0;
            rotate: -12deg;
            --depth: 24px;
        }

        .fv-card-one img {
            object-position: 65% 100%;
        }

        .fv-card-two {
            right: 3%;
            top: 0;
            rotate: 10deg;
            --depth: -20px;
            --duration: 7s;
        }

        .fv-card-two .fv-card {
            animation-delay: -3s;
        }

        .fv-card-three {
            right: 13%;
            bottom: -2%;
            width: clamp(150px, 18vw, 260px);
            rotate: -5deg;
            z-index: 4;
            --depth: 16px;
            --duration: 5.5s;
        }

        .fv-card-three img {
            aspect-ratio: 16 / 10;
            object-fit: cover;
            object-position: top;
        }

        .fv-badge {
            position: absolute;
            z-index: 5;
            left: 17%;
            bottom: 0;
            width: 112px;
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #102b2a;
            color: #fff;
            animation: fv-spin 18s linear infinite;
        }

        .fv-badge::before {
            content: '';
            position: absolute;
            inset: 6px;
            border: 1px dashed rgba(255, 255, 255, .55);
            border-radius: 50%;
        }

        .fv-badge-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.3;
            animation: fv-spin-reverse 18s linear infinite;
        }

        .fv-badge svg {
            width: 22px;
            height: 22px;
        }

        @keyframes fv-spin-reverse {
            to { transform: rotate(-360deg); }
        }

        .fv-star {
            position: absolute;
            z-index: 4;
            width: 42px;
            height: 42px;
            color: #0072ce;
            animation: fv-star 5s ease-in-out infinite alternate;
        }

        .fv-star-one {
            top: 0;
            left: 29%;
        }

        .fv-star-two {
            right: 28%;
            bottom: 3%;
            width: 26px;
            height: 26px;
            color: #00a86a;
            animation-delay: -2s;
        }

        .fv-copy {
            position: relative;
            z-index: 6;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 18px;
            animation: fv-copy-in .9s .35s cubic-bezier(.16, 1, .3, 1) both;
        }

        .fv-title {
            margin: 0;
            font-family: var(--font-serif);
            font-size: clamp(25px, 3.1vw, 44px);
            font-weight: 700;
            line-height: 1.55;
            letter-spacing: .02em;
            color: var(--fv-ink);
        }

        .fv-title span {
            display: inline;
        }

        .fv-description {
            margin: 12px 0 0;
            font-size: 14px;
            line-height: 1.8;
            color: #425650;
        }

        .fv-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            margin-top: 24px;
        }

        .fv-works {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            color: var(--fv-ink);
            border-bottom: 1px solid currentColor;
            padding-bottom: 4px;
        }

        .fv-marquee {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            background: #102b2a;
            color: #f5f7f1;
            z-index: 7;
            padding: 15px 0;
        }

        .fv-marquee-track {
            display: flex;
            width: max-content;
            animation: fv-marquee 112s linear infinite;
        }

        .fv-marquee-group {
            display: flex;
            flex: none;
            align-items: center;
        }

        .fv-marquee-group span {
            padding-inline: 28px;
            white-space: nowrap;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .08em;
        }

        .fv-marquee-group i {
            width: 7px;
            height: 7px;
            background: #7ef0bc;
            transform: rotate(45deg);
        }

        .fv-pause {
            position: absolute;
            z-index: 8;
            right: 16px;
            bottom: 62px;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border: 1px solid rgba(16, 43, 42, .18);
            border-radius: 50%;
            background: rgba(255, 255, 255, .75);
            color: #102b2a;
            cursor: pointer;
        }

        .fv-pause svg {
            width: 14px;
            height: 14px;
        }

        .fv-pause [data-play] {
            display: none;
        }

        .fv.is-paused .fv-pause [data-play] {
            display: block;
        }

        .fv.is-paused .fv-pause [data-pause] {
            display: none;
        }

        .fv.is-paused *,
        .fv.is-paused *::before,
        .fv.is-paused *::after {
            animation-play-state: paused !important;
        }

        @keyframes fv-letter-in {
            from { opacity: 0; transform: translateY(80px) rotate(12deg) scale(.8); }
            to { opacity: 1; transform: translateY(0) rotate(0) scale(1); }
        }

        @keyframes fv-letter-wave {
            0%, 100% { transform: translateY(0) rotate(0); }
            35% { transform: translateY(-12px) rotate(-3deg); }
            65% { transform: translateY(4px) rotate(2deg); }
        }

        @keyframes fv-morph {
            0% { border-radius: 58% 42% 55% 45% / 45% 55% 45% 55%; transform: translate(-50%, -50%) rotate(-12deg) scale(.96); }
            50% { border-radius: 40% 60% 38% 62% / 60% 40% 60% 40%; transform: translate(-50%, -50%) rotate(8deg) scale(1.04); }
            100% { border-radius: 52% 48% 65% 35% / 38% 62% 38% 62%; transform: translate(-50%, -50%) rotate(18deg) scale(1); }
        }

        @keyframes fv-float {
            from { transform: translateY(-10px) rotate(-3deg); }
            to { transform: translateY(14px) rotate(4deg); }
        }

        @keyframes fv-spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fv-star {
            from { transform: rotate(0) scale(.75); }
            to { transform: rotate(90deg) scale(1.15); }
        }

        @keyframes fv-copy-in {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fv-marquee {
            to { transform: translateX(-50%); }
        }

        @media (min-width: 768px) {
            .fv-visual {
                height: clamp(330px, 49svh, 490px);
            }

            .fv-brand {
                flex-direction: column;
                gap: 0;
                font-size: min(9.8vw, 15svh, 140px);
                line-height: .94;
            }

            .fv-word:first-child {
                translate: -.06em 0;
            }

            .fv-word:last-child {
                translate: .06em 0;
            }

            .fv-card-position {
                width: clamp(120px, 15.5vw, 225px);
            }

            .fv-card-one {
                left: 3%;
                top: 5%;
            }

            .fv-card-two {
                right: 3%;
                top: 5%;
            }

            .fv-card-three {
                right: 4%;
                bottom: 5%;
                width: clamp(120px, 15.5vw, 225px);
            }

            .fv-badge {
                left: 12%;
                bottom: 4%;
            }

            .fv-star-one {
                left: 29%;
                top: 2%;
            }

            .fv-star-two {
                right: 29%;
                bottom: 2%;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) and (min-height: 801px) {
            .fv-visual {
                height: 560px;
            }

            .fv-brand {
                font-size: 12.5vw;
            }

            .fv-blob {
                width: 66vw;
                height: 76%;
            }

            .fv-card-position {
                width: 23vw;
            }

            .fv-card-one {
                top: 0;
            }

            .fv-card-two {
                top: 0;
            }

            .fv-card-three {
                bottom: 0;
            }

            .fv-badge {
                bottom: 0;
                left: 5%;
            }

            .fv-star-one {
                left: 50%;
            }

            .fv-star-two {
                right: 50%;
            }
        }

        @media (min-width: 768px) and (max-height: 800px) {
            .fv-stage {
                padding-top: 116px;
                padding-bottom: 68px;
            }

            .fv-visual {
                height: 330px;
            }

            .fv-brand {
                font-size: min(10vw, 112px);
            }

            .fv-card-position {
                width: clamp(120px, 14vw, 180px);
            }

            .fv-copy {
                margin-top: 12px;
            }

            .fv-title {
                font-size: 32px;
                line-height: 1.4;
            }

            .fv-description {
                margin-top: 6px;
            }

            .fv-actions {
                margin-top: 14px;
            }
        }

        @media (max-width: 767px) {
            .fv-stage {
                padding: calc(88px + env(safe-area-inset-top, 0px)) 20px calc(92px + env(safe-area-inset-bottom, 0px));
            }

            .fv-visual {
                height: min(104vw, 430px);
            }

            .fv-orbit {
                width: 110vw;
                height: 76%;
            }

            .fv-blob {
                width: 78vw;
            }

            .fv-brand {
                flex-direction: column;
                gap: 0;
                font-size: min(19vw, 100px);
                line-height: .98;
            }

            .fv-reading {
                margin-bottom: 14px;
                font-size: 11px;
            }

            .fv-card-position {
                width: 27vw;
                max-width: 140px;
            }

            .fv-card {
                padding: 4px;
                border-radius: 12px;
            }

            .fv-card img {
                border-radius: 8px;
            }

            .fv-card-one {
                left: 0;
                top: 2%;
            }

            .fv-card-two {
                right: 0;
                top: 5%;
                width: 26vw;
            }

            .fv-card-three {
                right: 0;
                bottom: 2%;
                width: 31vw;
            }

            .fv-card-one,
            .fv-card-two {
                z-index: 1;
            }

            .fv-badge {
                width: 76px;
                left: 2px;
                bottom: 2%;
            }

            .fv-badge-inner {
                font-size: 9px;
                gap: 1px;
            }

            .fv-badge svg {
                width: 14px;
                height: 14px;
            }

            .fv-star-one {
                top: 1%;
                left: 50%;
                translate: -50% 0;
                width: 28px;
                height: 28px;
            }

            .fv-star-two {
                display: none;
            }

            .fv-copy {
                margin-top: 22px;
            }

            .fv-title {
                font-size: min(6.6vw, 34px);
                line-height: 1.6;
                letter-spacing: 0;
            }

            .fv-title span {
                display: block;
                white-space: nowrap;
            }

            .fv-description {
                margin-top: 12px;
                font-size: min(3.4vw, 13px);
            }

            .fv-actions {
                flex-direction: column;
                gap: 16px;
                margin-top: 22px;
            }

            .fv-marquee {
                padding-block: 12px;
            }

            .fv-marquee-group span {
                padding-inline: 18px;
                font-size: 12px;
            }

            .fv-pause {
                bottom: 52px;
                right: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .fv *,
            .fv *::before,
            .fv *::after {
                animation: none !important;
                transition: none !important;
            }
            .fv-brand-wrap,
            .fv-card-position {
                transform: none !important;
            }
            .fv-pause {
                display: none;
            }
        }

        .work-case--fill-screen .device-screen img {
            display: block;
            width: 100%;
            min-width: 100%;
            max-width: none;
            height: auto;
            margin: 0 auto;
            object-fit: fill;
            object-position: top center;
            transform: none;
        }
    </style>

    {{-- Hero --}}
    <section class="fv" aria-label="ヒーロー">
        <div class="fv-grid" aria-hidden="true"></div>

        <div class="fv-stage">
            <div class="fv-visual">
                <div class="fv-orbit" aria-hidden="true"></div>
                <div class="fv-blob" aria-hidden="true"></div>

                <div class="fv-card-position fv-card-one" aria-hidden="true">
                    <div class="fv-card">
                        <img src="{{ asset('images/fv/sky-city.jpg') }}" alt="" width="1920" height="1280" decoding="async">
                    </div>
                </div>
                <div class="fv-card-position fv-card-two" aria-hidden="true">
                    <div class="fv-card">
                        <img src="{{ asset('images/fv/studio.jpg') }}" alt="" width="1920" height="1280" decoding="async">
                    </div>
                </div>
                <div class="fv-card-position fv-card-three" aria-hidden="true">
                    <div class="fv-card">
                        <img src="{{ asset('images/works/salesdata-lp-page.png') }}" alt="" width="1024" height="562" decoding="async">
                    </div>
                </div>

                <div class="fv-brand-wrap">
                    <p class="fv-reading">アークワン</p>
                    <p class="fv-brand" aria-label="ARC ONE">
                        @foreach (['ARC', 'ONE'] as $wordIndex => $word)
                            <span class="fv-word" aria-hidden="true">
                                @foreach (str_split($word) as $letterIndex => $letter)
                                    <span class="fv-letter" style="--i: {{ $wordIndex * 3 + $letterIndex }}">{{ $letter }}</span>
                                @endforeach
                            </span>
                        @endforeach
                    </p>
                </div>

                <div class="fv-badge" aria-hidden="true">
                    <div class="fv-badge-inner">
                        <svg viewBox="0 0 40 40"><path d="M20 0c2 13 7 18 20 20-13 2-18 7-20 20C18 27 13 22 0 20 13 18 18 13 20 0z" fill="#7ef0bc"></path></svg>
                        <span>アークワン</span>
                    </div>
                </div>

                @foreach (['one', 'two'] as $star)
                    <svg class="fv-star fv-star-{{ $star }}" viewBox="0 0 40 40" aria-hidden="true">
                        <path d="M20 0c2 13 7 18 20 20-13 2-18 7-20 20C18 27 13 22 0 20 13 18 18 13 20 0z" fill="currentColor"></path>
                    </svg>
                @endforeach
            </div>

            <div class="fv-copy">
                <h1 class="fv-title">
                    <span>まだ知られていない価値を、</span><span>未来の出会いへ</span>
                </h1>
                <p class="fv-description">中小企業の価値を伝える、本物のホームページ制作。</p>
                <div class="fv-actions">
                    <a href="{{ route('contact') }}" class="btn-primary">
                        無料相談する
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('works') }}" class="fv-works">制作実績を見る</a>
                </div>
            </div>
        </div>

        <button type="button" class="fv-pause" aria-label="アニメーションを停止" aria-pressed="false">
            <svg data-pause viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3 2h3v12H3zM10 2h3v12h-3z"/></svg>
            <svg data-play viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 2l10 6-10 6z"/></svg>
        </button>

        <div class="fv-marquee" aria-hidden="true">
            <div class="fv-marquee-track">
                @for ($repeat = 0; $repeat < 2; $repeat++)
                    <div class="fv-marquee-group">
                        @foreach (array_merge(...array_fill(0, 4, ['ホームページ制作', 'LP制作', 'ロゴ制作', '名刺制作', 'ARC ONE'])) as $item)
                            <span>{{ $item }}</span><i></i>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <script>
        (() => {
            const hero = document.querySelector('.fv');
            if (!hero) return;

            const pause = hero.querySelector('.fv-pause');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

            pause.addEventListener('click', () => {
                const paused = hero.classList.toggle('is-paused');
                pause.setAttribute('aria-pressed', String(paused));
                pause.setAttribute('aria-label', paused ? 'アニメーションを再生' : 'アニメーションを停止');
            });

            hero.addEventListener('pointermove', (event) => {
                if (event.pointerType !== 'mouse' || reducedMotion.matches || hero.classList.contains('is-paused')) return;
                const bounds = hero.getBoundingClientRect();
                hero.style.setProperty('--fv-x', ((event.clientX - bounds.left) / bounds.width - .5) * 2);
                hero.style.setProperty('--fv-y', ((event.clientY - bounds.top) / bounds.height - .5) * 2);
            });

            hero.addEventListener('pointerleave', () => {
                hero.style.setProperty('--fv-x', 0);
                hero.style.setProperty('--fv-y', 0);
            });
        })();
    </script>

    @include('partials.services-content', ['titleTag' => 'h2', 'showImportance' => false, 'showCta' => false, 'showOffers' => false])

    {{-- Works (制作実績) --}}
    @php
        $homeWorks = [
            [
                'client' => 'SalesData',
                'industry' => '営業支援・SaaS',
                'type' => 'LP制作',
                'description' => '全国の法人データ・求人情報・最新プレスリリースを活用し、営業リスト作成を効率化する営業支援サービスのLP。',
                'pc_image' => 'images/works/salesdata-pc-full.jpg',
                'sp_image' => 'images/works/salesdata-sp-full.jpg',
                'display_url' => 'salesdata.jp/lp/',
                'detail_url' => 'https://salesdata.jp/lp/',
                'pc_width' => 1280,
                'pc_height' => 18303,
                'sp_width' => 390,
                'sp_height' => 30015,
                'pc_scroll_start' => 72,
                'sp_scroll_start' => 56,
                'fill_screen' => true,
                'reverse' => false,
            ],
            [
                'client' => 'Coming Soon',
                'industry' => '準備中',
                'type' => '採用サイト',
                'description' => '公開準備中です。新しい実績は順次追加していきます。',
                'coming_soon' => true,
                'reverse' => true,
            ],
            [
                'client' => 'Coming Soon',
                'industry' => '準備中',
                'type' => '集客用LP',
                'description' => '公開準備中です。新しい実績は順次追加していきます。',
                'coming_soon' => true,
                'reverse' => false,
            ],
        ];
    @endphp

    <section class="py-14 sm:py-28 lg:py-40" aria-label="制作実績">
        <div class="mx-auto max-w-[1400px] px-5 sm:px-6 lg:px-12">
            <div class="flex flex-col justify-between gap-6 text-center sm:gap-8 sm:text-left lg:flex-row lg:items-end">
                <div class="reveal" data-reveal="skew-left">
                    <p class="section-label">Works</p>
                    <h2 class="section-title mt-6">制作実績</h2>
                </div>
                <p class="reveal max-w-sm text-[0.95rem] font-medium leading-[1.9] text-arcone-ink" data-reveal="skew-right">
                    戦略設計からデザイン・実装まで。PCとスマホ、両方の体験を丁寧に設計しています。
                </p>
            </div>

            <div class="mt-12 space-y-16 sm:mt-20 sm:space-y-28 lg:mt-28 lg:space-y-36">
                @foreach ($homeWorks as $work)
                    <x-work-case
                        :client="$work['client']"
                        :industry="$work['industry']"
                        :type="$work['type']"
                        :description="$work['description']"
                        :pc-image="$work['pc_image'] ?? null"
                        :sp-image="$work['sp_image'] ?? null"
                        :display-url="$work['display_url'] ?? ''"
                        :detail-url="$work['detail_url'] ?? '#'"
                        :pc-alt="($work['coming_soon'] ?? false) ? 'Coming Soon' : $work['client'].' PC版サイト'"
                        :sp-alt="($work['coming_soon'] ?? false) ? 'Coming Soon' : $work['client'].' スマホ版サイト'"
                        :pc-width="$work['pc_width'] ?? 1280"
                        :pc-height="$work['pc_height'] ?? 4200"
                        :sp-width="$work['sp_width'] ?? 390"
                        :sp-height="$work['sp_height'] ?? 5200"
                        :pc-scroll-start="$work['pc_scroll_start'] ?? 0"
                        :sp-scroll-start="$work['sp_scroll_start'] ?? 0"
                        :fill-screen="$work['fill_screen'] ?? false"
                        :reverse="$work['reverse']"
                        :coming-soon="$work['coming_soon'] ?? false"
                        :reveal="! empty($work['reverse']) ? 'skew-right' : 'skew-left'"
                    />
                @endforeach
            </div>

            <div class="mt-16 text-center lg:mt-20 reveal" data-reveal="up">
                <a href="{{ route('works') }}" class="btn-outline">すべての実績を見る</a>
            </div>
        </div>
    </section>

    <script>
        (() => {
            const applyScrollStart = (screen) => {
                const start = Number(screen.dataset.scrollStart || 0);
                if (!start) return;
                const img = screen.querySelector('img');
                const set = () => { screen.scrollTop = start; };
                if (img && !img.complete) {
                    img.addEventListener('load', set, { once: true });
                } else {
                    set();
                }
            };
            document.querySelectorAll('.device-screen[data-scroll-start]').forEach(applyScrollStart);
        })();
    </script>

    {{-- FAQ --}}
    <section class="py-14 sm:py-28 lg:py-40" aria-label="よくある質問">
        <div class="mx-auto max-w-[1100px] px-5 sm:px-6 lg:px-12">
            <div class="reveal text-center" data-reveal="scale">
                <h2 class="section-title">よくある質問</h2>
            </div>
            <div class="faq-list mt-10 sm:mt-14">
                @foreach ($faqs as $faq)
                    <x-faq-item
                        :question="$faq['q']"
                        :paragraphs="$faq['paragraphs']"
                        class="reveal reveal-delay-{{ min($loop->index, 3) }}"
                        data-reveal="{{ $loop->even ? 'skew-left' : 'skew-right' }}"
                    />
                @endforeach
            </div>
            <div class="mt-10 text-center reveal" data-reveal="fade">
                <a href="{{ route('faq') }}" class="btn-outline">すべての質問を見る</a>
            </div>
        </div>
    </section>
@endsection
