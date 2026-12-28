<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailVerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public int $expiryMinutes,
        public string $userName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                (string) config('mail.from.address'),
                (string) __('oriel.brand'),
            ),
            subject: __('auth_api.email_verify_mail_subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.email-verification-code',
            text: 'emails.email-verification-code-text',
            with: [
                'code' => $this->code,
                'expiryMinutes' => $this->expiryMinutes,
                'userName' => $this->userName,
                'logoPath' => public_path('frontendassets/assets/img/oriel/logo.png'),
                'envelopePath' => public_path('frontendassets/assets/img/oriel/email-envelope.png'),
                'arcTopPath' => public_path('frontendassets/assets/img/oriel/email-arc-tl.png'),
                'arcBottomPath' => public_path('frontendassets/assets/img/oriel/email-arc-br.png'),
                'brand' => __('oriel.brand'),
                'tagline' => __('oriel.tagline'),
                'supportEmail' => __('oriel.footer.email'),
            ],
        );
    }
}
