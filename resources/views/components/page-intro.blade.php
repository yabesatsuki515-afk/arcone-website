@props(['label', 'heading' => 'h1'])

<section {{ $attributes->class('page-intro scene') }} data-hero data-hero-secondary data-hero-logo="{{ asset('images/logo-arc-one-transparent.png') }}">
    <canvas class="scene-canvas" aria-hidden="true"></canvas>
    <div class="page-intro-inner">
        <div class="page-intro-copy">
            <p class="section-label">{{ $label }}</p>
            <{{ $heading }} class="page-intro-title">{{ $title }}</{{ $heading }}>
            @isset($lead)
                <div class="page-intro-lead">{{ $lead }}</div>
            @endisset
        </div>
        <div class="page-intro-art" data-hero-stage aria-hidden="true"></div>
    </div>
</section>
