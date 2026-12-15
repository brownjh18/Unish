<?php

namespace App\Mail;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SchoolVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Tenant $tenant,
        public string $status = 'verified',
        public ?string $recipientName = null,
    ) {
        //
    }

    public function envelope(): Envelope
    {
        $subject = match ($this->status) {
            'verified' => 'Your school is verified on Unish',
            'pending' => 'We received your school registration',
            default => 'Update on your school verification',
        };

        return new Envelope(
            from: new Address(
                config('mail.from.address', 'brownjh18@gmail.com'),
                config('mail.from.name', 'Unish')
            ),
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.school-verification',
            with: [
                'tenant' => $this->tenant,
                'status' => $this->status,
                'recipientName' => $this->recipientName,
                'loginUrl' => route('login'),
                'contactEmail' => config('mail.from.address', 'brownjh18@gmail.com'),
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
