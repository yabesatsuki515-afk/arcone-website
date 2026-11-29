@extends('layouts.site', ['offsetHeader' => true])

@section('page-title', 'ブログ管理')
@section('meta-description', 'ブログ管理ページ')
@section('canonical', route('blog.admin.index'))

@section('main')
    <section class="py-20 sm:py-28 lg:py-36">
        <div class="mx-auto max-w-[1100px] px-5 sm:px-6 lg:px-10">
            <div class="reveal flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center" data-reveal>
                <div>
                    <p class="section-label">Blog Admin</p>
                    <h1 class="section-title mt-5">ブログ記事管理</h1>
                </div>
                <a href="{{ route('blog.admin.create') }}" class="btn-primary">新規記事を作成</a>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="mt-8 overflow-x-auto rounded-2xl border border-arcone-line bg-white">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-arcone-line bg-arcone-surface">
                        <tr>
                            <th class="px-4 py-3 font-semibold">タイトル</th>
                            <th class="px-4 py-3 font-semibold">スラッグ</th>
                            <th class="px-4 py-3 font-semibold">公開状態</th>
                            <th class="px-4 py-3 font-semibold">公開日</th>
                            <th class="px-4 py-3 font-semibold">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr class="border-b border-arcone-line last:border-b-0">
                                <td class="px-4 py-3 font-medium text-arcone-ink">{{ $post->title }}</td>
                                <td class="px-4 py-3 text-arcone-muted">{{ $post->slug }}</td>
                                <td class="px-4 py-3">
                                    @if ($post->is_published)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">公開中</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">下書き</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-arcone-muted">
                                    {{ optional($post->published_at)->format('Y-m-d H:i') ?: '未設定' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('blog.admin.edit', $post) }}" class="btn-outline !px-4 !py-2 !text-[10px]">編集</a>
                                        <form method="POST" action="{{ route('blog.admin.destroy', $post) }}" onsubmit="return confirm('この記事を削除しますか？');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-[10px] font-semibold tracking-[0.08em] text-rose-600 hover:bg-rose-50">
                                                削除
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-arcone-muted">記事がありません。</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
@endsection
