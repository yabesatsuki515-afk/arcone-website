<?php

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('requires basic auth for blog admin', function (): void {
    config()->set('blog.admin_user', 'admin');
    config()->set('blog.admin_password', 'secret-pass');

    $this->get(route('blog.admin.index'))
        ->assertStatus(401);
});

it('can create blog post from admin with basic auth', function (): void {
    config()->set('blog.admin_user', 'admin');
    config()->set('blog.admin_password', 'secret-pass');

    $this->withHeaders([
        'Authorization' => 'Basic '.base64_encode('admin:secret-pass'),
    ])->post(route('blog.admin.store'), [
        'title' => 'SEOで成果を出すブログ設計',
        'slug' => 'seo-blog-design',
        'excerpt' => '記事設計の考え方',
        'body' => '本文です',
        'meta_description' => 'ブログ運用でSEO成果を高める設計方法',
        'is_published' => '1',
    ])->assertRedirect();

    $this->assertDatabaseHas('blog_posts', [
        'title' => 'SEOで成果を出すブログ設計',
        'slug' => 'seo-blog-design',
        'is_published' => true,
    ]);
});

it('can update blog post from admin with basic auth', function (): void {
    config()->set('blog.admin_user', 'admin');
    config()->set('blog.admin_password', 'secret-pass');

    $post = BlogPost::factory()->draft()->create([
        'title' => 'Before',
        'slug' => 'before-slug',
    ]);

    $this->withHeaders([
        'Authorization' => 'Basic '.base64_encode('admin:secret-pass'),
    ])->put(route('blog.admin.update', $post), [
        'title' => 'After',
        'slug' => 'after-slug',
        'excerpt' => '更新済み',
        'body' => '更新本文',
        'meta_description' => '更新されたSEO説明文',
        'is_published' => '1',
    ])->assertRedirect();

    $this->assertDatabaseHas('blog_posts', [
        'id' => $post->id,
        'title' => 'After',
        'slug' => 'after-slug',
        'is_published' => true,
    ]);
});
