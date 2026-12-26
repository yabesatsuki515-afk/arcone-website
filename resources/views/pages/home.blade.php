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
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            height: 100vh;
            height: 100svh;
            min-height: 520px;
            background: linear-gradient(160deg, #e2f8ef, #f8fdfb 45%, #cfe5fa);
            cursor: grab;
            touch-action: pan-y;
            user-select: none;
            -webkit-user-select: none;
        }

        .fv.is-static {
            background: #d8ecf5 url('{{ asset('images/fv/sculpture.jpg') }}') center / cover no-repeat;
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

        .fv-toggle {
            position: absolute;
            left: 16px;
            bottom: calc(16px + env(safe-area-inset-bottom, 0px));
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
        <h1 id="hero-title" class="sr-only">ARC ONE（アークワン） まだ知られていない価値を、未来の出会いへ</h1>
        <canvas aria-hidden="true"></canvas>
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
