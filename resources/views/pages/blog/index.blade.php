@extends('layouts.site', ['offsetHeader' => true])

@section('page-title', 'ブログ')

@section('meta-description', 'ARC ONE（アークワン）のブログ一覧。ホームページ制作、SEO、Web集客、運用改善に役立つ最新情報を発信しています。')

@section('canonical', route('blog.index'))

@section('main')
    <section class="py-20 sm:py-28 lg:py-36">
        <div class="mx-auto max-w-[1100px] px-5 sm:px-6 lg:px-10">
            <div class="reveal text-center" data-reveal>
                <p class="section-label">Blog</p>
                <h1 class="section-title mt-6">SEO・Web制作ブログ</h1>
                <p class="mx-auto mt-6 max-w-2xl text-sm leading-8 text-arcone-ink-soft sm:text-base">
                    ホームページ制作やSEO対策、公開後の運用改善に役立つ情報を発信しています。
                </p>
            </div>

            <div class="mt-12 space-y-5 sm:mt-16">
                @forelse ($posts as $post)
                    <article class="reveal rounded-2xl border border-arcone-line bg-white p-6 sm:p-8" data-reveal>
                        <p class="text-xs tracking-[0.12em] text-arcone-muted">
                            公開日: {{ optional($post->published_at)->format('Y.m.d') }}
                        </p>
                        <h2 class="mt-3 text-xl font-bold leading-relaxed text-arcone-ink sm:text-2xl">
                            <a href="{{ route('blog.show', $post) }}" class="hover:text-arcone-blue">
                                {{ $post->title }}
                            </a>
                        </h2>
                        @if ($post->excerpt)
                            <p class="mt-4 text-sm leading-7 text-arcone-ink-soft sm:text-base">
                                {{ $post->excerpt }}
                            </p>
                        @endif
                        <div class="mt-5">
                            <a href="{{ route('blog.show', $post) }}" class="btn-outline !px-6 !py-2.5 !text-[11px]">
                                記事を読む
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-arcone-line bg-white p-8 text-center text-arcone-muted">
                        まだ公開記事がありません。
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
@endsection
