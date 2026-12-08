<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake('ja_JP')->randomElement([
            'ホームページ制作で問い合わせを増やす方法',
            '中小企業のためのSEO対策入門',
            'LP制作で成果を出す構成のポイント',
            'スマホ対応サイトのチェックリスト',
            '公開後のホームページ運用でやるべきこと',
            'コーポレートサイトに必要なページ構成',
            '地域ビジネスのWeb集客の始め方',
            'メタディスクリプションの書き方と注意点',
        ]);

        $slugBase = fake()->unique()->bothify('blog-post-????-####');

        return [
            'title' => $title,
            'slug' => $slugBase,
            'excerpt' => fake('ja_JP')->realText(80),
            'body' => implode("\n\n", [
                '## '.fake('ja_JP')->realText(20),
                fake('ja_JP')->realText(160),
                '## '.fake('ja_JP')->realText(20),
                fake('ja_JP')->realText(180),
                fake('ja_JP')->realText(140),
            ]),
            'meta_description' => mb_substr(fake('ja_JP')->realText(120), 0, 150),
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(1, 90)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
