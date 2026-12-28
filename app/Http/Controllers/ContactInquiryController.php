<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\ContactInquiryMail;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class ContactInquiryController extends Controller
{
    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        $inquiry = ContactInquiry::query()->create($request->safe()->only([
            'company_name',
            'name',
            'email',
            'phone',
        ]));

        try {
            $recipient = config('mail.contact_to');

            if (! is_string($recipient) || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('CONTACT_MAIL_TO is not configured with a valid email address.');
            }

            if (app()->environment('production') && in_array(config('mail.default'), ['log', 'array'], true)) {
                throw new RuntimeException('A mail delivery service is not configured for production.');
            }

            Mail::to($recipient)->send(new ContactInquiryMail($inquiry));
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('contact')
                ->withErrors(['mail' => 'お問い合わせ内容は保存されましたが、メール通知の送信を確認できませんでした。お手数ですが、時間をおいて再度お試しください。'])
                ->withInput();
        }

        return redirect()
            ->route('contact')
            ->with('contact_submitted', true);
    }
}
