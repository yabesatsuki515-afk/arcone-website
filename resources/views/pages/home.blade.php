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
            --fv-header: calc(73px + env(safe-area-inset-top, 0px));
            --fv-pad: clamp(22px, 7.5vw, 48px);
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            width: 100%;
            min-height: 100vh;
            min-height: 100svh;
            padding-top: var(--fv-header);
            background: linear-gradient(160deg, #e2f8ef, #eaf8f6 45%, #cfe5fa);
            cursor: grab;
            touch-action: pan-y;
            user-select: none;
            -webkit-user-select: none;
        }

        .fv:active {
            cursor: grabbing;
        }

        .fv canvas {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity .6s ease-out;
        }

        .fv.is-ready canvas {
            opacity: 1;
        }

        .fv-copy,
        .fv-stage,
        .fv-actions {
            position: relative;
            z-index: 1;
        }

        .fv-copy,
        .fv-stage {
            pointer-events: none;
        }

        .fv-copy {
            flex: none;
            padding: clamp(28px, 4.5svh, 48px) var(--fv-pad) 0;
            color: #07142d;
        }

        .fv-eyebrow {
            margin: 0;
            font-family: var(--font-sans);
            font-size: clamp(11px, 3.1vw, 14px);
            font-weight: 700;
            line-height: 1.4;
            letter-spacing: .055em;
        }

        .fv-eyebrow::after {
            content: '';
            display: block;
            width: clamp(64px, 19vw, 96px);
            height: 3px;
            margin-top: 12px;
            background: linear-gradient(90deg, #00c98b, #0072ce);
        }

        .fv-title {
            margin: clamp(20px, 3svh, 30px) 0 0;
            color: #07142d;
            font-family: var(--font-sans);
            font-size: min(10.65vw, 72px);
            font-weight: 900;
            line-height: 1.23;
            letter-spacing: -.025em;
        }

        .fv-title > span {
            display: block;
            white-space: nowrap;
        }

        .fv-description {
            margin: clamp(12px, 1.8svh, 18px) 0 0;
            font-size: min(4.65vw, 24px);
            font-weight: 500;
            line-height: 1.6;
            letter-spacing: -.01em;
            white-space: nowrap;
        }

        .fv-stage {
            flex: 1 1 0;
            min-height: 250px;
            margin: 12px 0;
        }

        .fv.is-static .fv-stage {
            container-type: size;
        }

        .fv.is-static .fv-stage::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 50%;
            height: min(104cqh, 104cqw);
            aspect-ratio: 16 / 9;
            transform: translate(-50%, -50%);
            background: url('{{ asset('images/fv/sculpture.jpg') }}') center / cover no-repeat;
            mask-image: radial-gradient(ellipse 30% 50% at center, #000 72%, transparent 100%);
        }

        .fv-actions {
            flex: none;
            display: flex;
            padding: 0 var(--fv-pad) calc(clamp(64px, 8.5svh, 88px) + env(safe-area-inset-bottom, 0px));
            pointer-events: none;
        }

        .fv-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            width: 100%;
            padding: 8px 0 12px;
            border-bottom: 1px solid #07142d;
            color: #07142d;
            text-decoration: none;
            pointer-events: auto;
            cursor: pointer;
            transition: color .2s, border-color .2s;
        }

        .fv-cta-title {
            display: block;
            font-size: clamp(16px, 4.3vw, 20px);
            font-weight: 500;
            line-height: 1.3;
            letter-spacing: .12em;
        }

        .fv-cta-subtitle {
            display: block;
            margin-top: 3px;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.4;
            letter-spacing: .04em;
        }

        .fv-cta-icon {
            display: grid;
            place-items: center;
            flex: none;
            width: 36px;
            height: 36px;
            border: 1px solid currentColor;
            border-radius: 50%;
            transition: background-color .2s, color .2s;
        }

        .fv-cta svg {
            width: 18px;
            height: 18px;
            transition: transform .2s;
        }

        .fv-cta:hover,
        .fv-cta:focus-visible {
            color: #0072ce;
            border-color: #0072ce;
        }

        .fv-cta:hover .fv-cta-icon,
        .fv-cta:focus-visible .fv-cta-icon {
            background: #0072ce;
            color: #fff;
        }

        .fv-cta:hover svg {
            transform: translate(2px, -2px);
        }

        .fv-toggle {
            position: absolute;
            z-index: 2;
            left: 16px;
            bottom: calc(12px + env(safe-area-inset-bottom, 0px));
            display: none;
            place-items: center;
            width: 44px;
            height: 44px;
            color: #1a4a8c;
            opacity: .45;
            cursor: pointer;
            transition: opacity .2s;
        }

        .fv.is-ready .fv-toggle {
            display: grid;
        }

        .fv-toggle:hover,
        .fv-toggle:focus-visible {
            opacity: 1;
        }

        .fv-toggle svg {
            width: 14px;
            height: 14px;
        }

        .fv:not(.is-paused) [data-play],
        .fv.is-paused [data-pause] {
            display: none;
        }

        @media (min-width: 640px) {
            .fv {
                --fv-header: calc(89px + env(safe-area-inset-top, 0px));
            }

            .fv-description {
                font-size: 22px;
            }
        }

        @media (min-width: 1024px) {
            .fv {
                --fv-header: calc(105px + env(safe-area-inset-top, 0px));
                --fv-pad: max(48px, calc((100% - 1400px) / 2 + 48px));
                display: grid;
                grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
                grid-template-rows: .55fr auto auto 1.45fr;
            }

            .fv-copy {
                grid-column: 1;
                grid-row: 2;
                padding: 0 0 0 var(--fv-pad);
            }

            .fv-eyebrow {
                font-size: 13px;
                letter-spacing: .08em;
            }

            .fv-eyebrow::after {
                width: 88px;
                margin-top: 16px;
            }

            .fv-title {
                margin-top: 32px;
                font-size: clamp(40px, 4.65vw, 76px);
            }

            .fv-description {
                margin-top: 24px;
                font-size: clamp(16px, 1.45vw, 21px);
                letter-spacing: 0;
            }

            .fv-stage {
                grid-column: 2;
                grid-row: 1 / -1;
                min-height: 400px;
                margin: 40px 64px 48px 24px;
            }

            .fv-actions {
                grid-column: 1;
                grid-row: 3;
                padding: 40px 48px 0 var(--fv-pad);
            }

            .fv-cta-title {
                font-size: 20px;
            }

            .fv-cta-subtitle {
                font-size: 13px;
            }

            .fv-cta-icon {
                width: 42px;
                height: 42px;
            }

            .fv-toggle {
                left: 24px;
                bottom: 20px;
            }
        }

        @media (max-height: 700px) and (max-width: 1023px) {
            .fv-copy {
                padding-top: 22px;
            }

            .fv-title {
                margin-top: 16px;
                font-size: min(9.5vw, 56px);
            }

            .fv-actions {
                padding-bottom: calc(52px + env(safe-area-inset-bottom, 0px));
            }

        }

        @media (max-height: 620px) and (orientation: portrait) {
            .fv-copy {
                padding-top: 16px;
            }

            .fv-eyebrow::after {
                margin-top: 8px;
            }

            .fv-title {
                margin-top: 12px;
                font-size: min(9vw, 48px);
            }

            .fv-description {
                margin-top: 8px;
            }

            .fv-stage {
                min-height: 180px;
                margin: 4px 0;
            }

            .fv-actions {
                padding-bottom: calc(40px + env(safe-area-inset-bottom, 0px));
            }

            .fv-toggle {
                bottom: 0;
                height: 36px;
            }
        }

        @media (max-height: 540px) and (orientation: landscape) and (max-width: 1023px) {
            .fv {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-template-rows: 1fr auto auto 1fr;
            }

            .fv-copy {
                grid-column: 1;
                grid-row: 2;
                padding: 16px 0 0 28px;
            }

            .fv-title {
                font-size: clamp(28px, 5vw, 44px);
            }

            .fv-description {
                font-size: 14px;
            }

            .fv-stage {
                grid-column: 2;
                grid-row: 1 / -1;
                min-height: 0;
            }

            .fv-actions {
                grid-column: 1;
                grid-row: 3;
                padding: 16px 20px 16px 28px;
            }

            .fv-toggle {
                left: auto;
                right: 8px;
                bottom: 4px;
            }

        }

        @media (prefers-reduced-motion: no-preference) {
            .fv-copy > *,
            .fv-actions {
                animation: fv-enter .9s cubic-bezier(.16, .8, .24, 1) both;
            }

            .fv-copy > :nth-child(2) { animation-delay: .08s; }
            .fv-copy > :nth-child(3) { animation-delay: .16s; }
            .fv-actions { animation-delay: .24s; }
        }

        @keyframes fv-enter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .fv.is-ready .fv-toggle {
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
    <section class="fv" data-hero data-hero-logo="{{ asset('images/logo-arc-one-transparent.png') }}" aria-labelledby="hero-title">
        <canvas aria-hidden="true"></canvas>
        <div class="fv-copy">
            <p class="fv-eyebrow" lang="en">WEB DESIGN &amp; DEVELOPMENT</p>
            <h1 id="hero-title" class="fv-title"><span>そのビジネスに、</span><span>次の進化を。</span></h1>
            <p class="fv-description">企業の未来をつくるホームページ制作。</p>
        </div>
        <div class="fv-stage" data-hero-stage aria-hidden="true"></div>
        <div class="fv-actions">
            <a href="{{ route('contact') }}" class="fv-cta">
                <span>
                    <span class="fv-cta-title" lang="en">CONTACT</span>
                    <span class="fv-cta-subtitle">制作のご相談</span>
                </span>
                <span class="fv-cta-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6h12v12"/></svg>
                </span>
            </a>
        </div>
        <button type="button" class="fv-toggle" data-hero-toggle aria-label="アニメーションを停止">
            <svg data-pause viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3 2h3v12H3zM10 2h3v12h-3z"/></svg>
            <svg data-play viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 2l10 6-10 6z"/></svg>
        </button>
    </section>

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
