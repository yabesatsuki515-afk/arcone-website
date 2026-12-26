<?php

use App\Models\ContactInquiry;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['mail.contact_to' => 'owner@example.com']);
});

it('displays the contact form on the contact page', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('無料相談・')
        ->assertSee('会社名')
        ->assertSee('送信する');
});

it('stores a contact inquiry', function () {
    $payload = [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'phone' => '03-1234-5678',
        'privacy' => '1',
    ];

    $this->post(route('contact.store'), $payload)
        ->assertRedirect(route('contact'))
        ->assertSessionHas('contact_submitted', true);

    $this->assertDatabaseHas('contact_inquiries', [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'phone' => '03-1234-5678',
    ]);
});

it('stores a contact inquiry without phone', function () {
    $payload = [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'privacy' => '1',
    ];

    $this->post(route('contact.store'), $payload)
        ->assertRedirect(route('contact'));

    expect(ContactInquiry::query()->count())->toBe(1)
        ->and(ContactInquiry::query()->first()->phone)->toBeNull();
});

it('validates required contact fields', function () {
    $this->post(route('contact.store'), [])
        ->assertSessionHasErrors(['company_name', 'name', 'email', 'privacy']);

    expect(ContactInquiry::query()->count())->toBe(0);
});

it('validates email format', function () {
    $this->post(route('contact.store'), [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'not-an-email',
        'privacy' => '1',
    ])->assertSessionHasErrors(['email']);
});

it('sends the inquiry details to the site owner with the sender as reply-to', function () {
    $this->post(route('contact.store'), [
        'company_name' => 'A&B株式会社',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'phone' => '03-1234-5678',
        'privacy' => '1',
    ])->assertRedirect(route('contact'))->assertSessionHas('contact_submitted', true);

    $messages = Mail::mailer()->getSymfonyTransport()->messages();

    expect($messages)->toHaveCount(1);

    $email = $messages->first()->getOriginalMessage();

    expect($email->getTo()[0]->getAddress())->toBe('owner@example.com')
        ->and($email->getReplyTo()[0]->getAddress())->toBe('taro@example.com')
        ->and($email->getSubject())->toBe('【ARC ONE】ホームページからお問い合わせがありました')
        ->and($email->getTextBody())->toContain('A&B株式会社')
        ->toContain('山田 太郎')
        ->toContain('taro@example.com')
        ->toContain('03-1234-5678')
        ->toContain('日本時間');
});

it('does not send an email for an invalid inquiry', function () {
    Mail::fake();

    $this->post(route('contact.store'), [])->assertSessionHasErrors('email');

    Mail::assertNothingSent();
});

it('keeps the inquiry and shows an error when email delivery fails', function () {
    Exceptions::fake();

    Mail::shouldReceive('to')
        ->once()
        ->with('owner@example.com')
        ->andThrow(new RuntimeException('SMTP unavailable'));

    $this->post(route('contact.store'), [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'privacy' => '1',
    ])
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors('mail')
        ->assertSessionMissing('contact_submitted')
        ->assertSessionHasInput('email', 'taro@example.com');

    expect(ContactInquiry::query()->count())->toBe(1);
    Exceptions::assertReported(RuntimeException::class);
});

it('shows an error when the notification recipient is missing', function () {
    Exceptions::fake();
    config(['mail.contact_to' => null]);

    $this->followingRedirects()->post(route('contact.store'), [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'privacy' => '1',
    ])
        ->assertOk()
        ->assertSee('メール通知の送信を確認できませんでした')
        ->assertDontSee('お問い合わせを受け付けました');

    expect(ContactInquiry::query()->count())->toBe(1);
});

it('does not report success in production when mail is only logged', function () {
    Exceptions::fake();
    app()['env'] = 'production';
    config(['mail.default' => 'log']);
    $this->withoutMiddleware([
        PreventRequestForgery::class,
        ValidateCsrfToken::class,
        VerifyCsrfToken::class,
    ]);

    $this->post(route('contact.store'), [
        'company_name' => '株式会社テスト',
        'name' => '山田 太郎',
        'email' => 'taro@example.com',
        'privacy' => '1',
    ])
        ->assertSessionHasErrors('mail')
        ->assertSessionMissing('contact_submitted');
});
