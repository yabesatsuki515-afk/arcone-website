<?php

namespace App\Mail;

use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactInquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $username = config('mail.mailers.smtp.username');
        $from = null;

        if (config('mail.default') === 'smtp' && is_string($username) && filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $from = new Address($username, 'ARC ONE');
        }

        return new Envelope(
            from: $from,
            subject: '【ARC ONE】ホームページからお問い合わせがありました',
            replyTo: [new Address($this->inquiry->email)],
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.contact-inquiry',
        );
    }
}
