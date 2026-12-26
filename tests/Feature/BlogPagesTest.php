<?php

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows only published blog posts on index', function (): void {
    $published = BlogPost::factory()->create([
        'title' => '公開記事タイトル',
        'slug' => 'published-post',
        'is_published' => true,
        'published_at' => now()->subHour(),
    ]);

    $draft = BlogPost::factory()->draft()->create([
        'title' => '下書き記事タイトル',
        'slug' => 'draft-post',
    ]);

    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);
});

it('shows published blog post detail', function (): void {
    $post = BlogPost::factory()->create([
        'title' => 'SEO対策の基本',
        'slug' => 'seo-basic',
        'body' => "# 見出し\n\n本文",
        'is_published' => true,
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee('見出し');
});

it('returns 404 for unpublished blog post detail', function (): void {
    $post = BlogPost::factory()->draft()->create([
        'slug' => 'private-post',
    ]);

    $this->get(route('blog.show', $post))
        ->assertNotFound();
});

it('shows only published blog posts on the homepage', function (): void {
    $published = BlogPost::factory()->create([
        'title' => 'トップページに掲載する公開記事',
    ]);
    $draft = BlogPost::factory()->draft()->create([
        'title' => 'トップページに掲載しない下書き記事',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertSee(route('blog.show', $published), false)
        ->assertDontSee($draft->title);
});
