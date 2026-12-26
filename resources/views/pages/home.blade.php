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
