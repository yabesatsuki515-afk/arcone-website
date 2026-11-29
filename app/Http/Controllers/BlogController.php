<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::query()
            ->published()
            ->latest('published_at')
            ->paginate(10);

        return view('pages.blog.index', [
            'posts' => $posts,
        ]);
    }

    public function show(BlogPost $blogPost): View
    {
        if (! $blogPost->is_published || $blogPost->published_at === null || $blogPost->published_at->isFuture()) {
            abort(404);
        }

        $latestPosts = BlogPost::query()
            ->published()
            ->whereKeyNot($blogPost->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.blog.show', [
            'post' => $blogPost,
            'latestPosts' => $latestPosts,
        ]);
    }
}
