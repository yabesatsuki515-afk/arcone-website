<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogPostRequest;
use App\Http\Requests\UpdateBlogPostRequest;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogAdminController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::query()
            ->latest()
            ->paginate(20);

        return view('pages.blog.admin.index', [
            'posts' => $posts,
        ]);
    }

    public function create(): View
    {
        return view('pages.blog.admin.form', [
            'post' => new BlogPost,
            'action' => route('blog.admin.store'),
            'method' => 'POST',
            'submitLabel' => '記事を作成',
        ]);
    }

    public function store(StoreBlogPostRequest $request): RedirectResponse
    {
        $post = BlogPost::query()->create($this->payload($request->validated()));

        return redirect()
            ->route('blog.admin.edit', $post)
            ->with('status', '記事を作成しました。');
    }

    public function edit(BlogPost $blogPost): View
    {
        return view('pages.blog.admin.form', [
            'post' => $blogPost,
            'action' => route('blog.admin.update', $blogPost),
            'method' => 'PUT',
            'submitLabel' => '更新する',
        ]);
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $blogPost): RedirectResponse
    {
        $blogPost->update($this->payload($request->validated()));

        return back()->with('status', '記事を更新しました。');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $blogPost->delete();

        return redirect()
            ->route('blog.admin.index')
            ->with('status', '記事を削除しました。');
    }

    /**
     * @param array{
     *     title: string,
     *     slug: string,
     *     excerpt?: ?string,
     *     body: string,
     *     meta_description?: ?string,
     *     is_published?: bool|string|int,
     *     published_at?: ?string
     * } $validated
     * @return array{
     *     title: string,
     *     slug: string,
     *     excerpt: ?string,
     *     body: string,
     *     meta_description: ?string,
     *     is_published: bool,
     *     published_at: ?Carbon
     * }
     */
    private function payload(array $validated): array
    {
        $isPublished = (bool) ($validated['is_published'] ?? false);
        $publishedAt = $validated['published_at'] ?? null;

        return [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $isPublished,
            'published_at' => $isPublished
                ? ($publishedAt !== null ? Carbon::parse($publishedAt) : now())
                : null,
        ];
    }
}
