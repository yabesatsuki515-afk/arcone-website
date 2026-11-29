@extends('layouts.site', ['offsetHeader' => true])

@section('page-title', $post->exists ? 'ブログ記事編集' : 'ブログ記事作成')
@section('meta-description', 'ブログ管理フォーム')
@section('canonical', $post->exists ? route('blog.admin.edit', $post) : route('blog.admin.create'))

@section('main')
    <section class="py-20 sm:py-28 lg:py-36">
        <div class="mx-auto max-w-[980px] px-5 sm:px-6 lg:px-10">
            <div class="reveal" data-reveal>
                <p class="section-label">Blog Admin</p>
                <h1 class="section-title mt-5">{{ $post->exists ? 'ブログ記事編集' : 'ブログ記事作成' }}</h1>
                <p class="mt-4 text-sm text-arcone-muted">
                    SEO向けに、タイトル・スラッグ・meta description を設定して公開できます。
                </p>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    入力内容を確認してください。
                </div>
            @endif

            <form action="{{ $action }}" method="POST" class="mt-8 space-y-6 rounded-2xl border border-arcone-line bg-white p-6 sm:p-8">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div>
                    <label for="title" class="text-sm font-semibold text-arcone-ink">タイトル *</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" class="mt-2 w-full rounded-xl border border-arcone-line px-4 py-3 text-sm" required maxlength="120">
                    @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="slug" class="text-sm font-semibold text-arcone-ink">スラッグ（URL） *</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" class="mt-2 w-full rounded-xl border border-arcone-line px-4 py-3 text-sm" required maxlength="140">
                    @error('slug')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="excerpt" class="text-sm font-semibold text-arcone-ink">概要（一覧表示）</label>
                    <textarea id="excerpt" name="excerpt" rows="3" class="mt-2 w-full rounded-xl border border-arcone-line px-4 py-3 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="meta_description" class="text-sm font-semibold text-arcone-ink">SEO説明文（160文字以内）</label>
                    <input id="meta_description" name="meta_description" type="text" value="{{ old('meta_description', $post->meta_description) }}" class="mt-2 w-full rounded-xl border border-arcone-line px-4 py-3 text-sm" maxlength="160">
                    @error('meta_description')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="body" class="text-sm font-semibold text-arcone-ink">本文（Markdown可） *</label>
                    <textarea id="body" name="body" rows="16" class="mt-2 w-full rounded-xl border border-arcone-line px-4 py-3 text-sm" required>{{ old('body', $post->body) }}</textarea>
                    @error('body')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="flex items-center gap-2 rounded-xl border border-arcone-line px-4 py-3 text-sm">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
                        公開する
                    </label>
                    <div>
                        <label for="published_at" class="text-sm font-semibold text-arcone-ink">公開日時</label>
                        <input
                            id="published_at"
                            name="published_at"
                            type="datetime-local"
                            value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                            class="mt-2 w-full rounded-xl border border-arcone-line px-4 py-3 text-sm"
                        >
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
                    <a href="{{ route('blog.admin.index') }}" class="btn-outline">一覧に戻る</a>
                    @if ($post->exists)
                        <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="btn-outline">公開ページを確認</a>
                    @endif
                </div>
            </form>
        </div>
    </section>
@endsection
