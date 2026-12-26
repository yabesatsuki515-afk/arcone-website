<section class="site-contact scene" aria-labelledby="site-contact-title" data-hero data-hero-secondary data-hero-logo="{{ asset('images/logo-arc-one-transparent.png') }}">
    <canvas class="scene-canvas" aria-hidden="true"></canvas>
    <div class="site-contact-inner reveal" data-reveal="up">
        <div class="site-contact-copy">
            <p class="section-label">Let's talk</p>
            <h2 id="site-contact-title">まずはお気軽に<br>ご相談ください</h2>
            <p class="site-contact-lead">現状の課題やご希望を伺いながら、最適なご提案をいたします。無料相談から始められます。</p>
        </div>
        <div class="site-contact-art" data-hero-stage aria-hidden="true"></div>
        <a href="{{ route('contact') }}" class="site-contact-link">
            <span>
                <span class="site-contact-link-title" lang="en">CONTACT</span>
                <span class="site-contact-link-subtitle">制作のご相談</span>
            </span>
            <span class="site-contact-link-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6h12v12"/></svg>
            </span>
        </a>
    @if ($servicesContact ?? false)
        <div class="site-contact-extra">
            <ul>
                <li>相談無料</li>
                <li>オンライン可</li>
                <li>無理な営業はしません</li>
            </ul>
            <a href="{{ route('works') }}">制作実績を見る ↗</a>
        </div>
    @endif
    </div>
</section>
