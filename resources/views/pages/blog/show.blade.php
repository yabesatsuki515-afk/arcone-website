@extends('layouts.site', ['offsetHeader' => true])

@section('title', $post->title.'｜ARC ONE（アークワン）ブログ')
@section('meta-description', $post->meta_description ?: ($post->excerpt ?: 'ARC ONE（アークワン）のブログ記事です。'))
@section('canonical', route('blog.show', $post))

@section('structured-data')
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "BlogPosting",
            "headline": @json($post->title),
            "description": @json($post->meta_description ?: ($post->excerpt ?: 'ARC ONE（アークワン）のブログ記事です。')),
            "datePublished": "{{ optional($post->published_at)->toIso8601String() }}",
            "dateModified": "{{ $post->updated_at->toIso8601String() }}",
            "mainEntityOfPage": {
                "@@type": "WebPage",
                "@id": "{{ route('blog.show', $post) }}"
            },
            "author": {
                "@@type": "Organization",
                "name": "ARC ONE"
            },
            "publisher": {
                "@@type": "Organization",
                "name": "ARC ONE"
            }
        }
    </script>
@endsection

@section('main')
    <section class="reading-page py-20 sm:py-28 lg:py-36">
        <article class="mx-auto max-w-[860px] px-5 sm:px-6 lg:px-0">
            <a href="{{ route('blog.index') }}" class="reveal text-xs tracking-[0.12em] text-arcone-blue hover:text-arcone-green" data-reveal>
                ← ブログ一覧へ戻る
            </a>

            <header class="article-header reveal mt-8" data-reveal>
                <p class="section-label">Blog</p>
                <p class="text-xs tracking-[0.12em] text-arcone-muted">
                    公開日: {{ optional($post->published_at)->format('Y.m.d') }}
                </p>
                <h1 class="mt-3 text-2xl font-bold leading-relaxed text-arcone-ink sm:text-4xl">
                    {{ $post->title }}
                </h1>
                @if ($post->excerpt)
                    <p class="mt-5 text-sm leading-8 text-arcone-ink-soft sm:text-base">
                        {{ $post->excerpt }}
                    </p>
                @endif
            </header>

            <div class="reveal prose prose-neutral mt-10 max-w-none" data-reveal>
                {!! \Illuminate\Support\Str::markdown($post->body) !!}
            </div>
        </article>

        @if ($latestPosts->isNotEmpty())
            <div class="mx-auto mt-16 max-w-[1100px] px-5 sm:px-6 lg:px-10">
                <div class="reveal border-t border-arcone-line pt-10" data-reveal>
                    <h2 class="section-title text-2xl">最新記事</h2>
                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        @foreach ($latestPosts as $latestPost)
                            <a href="{{ route('blog.show', $latestPost) }}" class="rounded-xl border border-arcone-line bg-white p-4 transition-colors hover:border-arcone-blue">
                                <p class="text-xs tracking-[0.12em] text-arcone-muted">
                                    {{ optional($latestPost->published_at)->format('Y.m.d') }}
                                </p>
                                <p class="mt-2 text-sm font-bold leading-7 text-arcone-ink">
                                    {{ $latestPost->title }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
