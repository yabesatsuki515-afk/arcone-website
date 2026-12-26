@props(['label', 'heading' => 'h1'])

<section {{ $attributes->class('page-intro') }}>
    <div class="page-intro-inner">
        <div class="page-intro-copy">
            <p class="section-label">{{ $label }}</p>
            <{{ $heading }} class="page-intro-title">{{ $title }}</{{ $heading }}>
            @isset($lead)
                <div class="page-intro-lead">{{ $lead }}</div>
            @endisset
        </div>
        <div class="page-intro-art" aria-hidden="true">
            <canvas data-arc-art></canvas>
        </div>
    </div>
</section>
