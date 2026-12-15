<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public mixed $invoice = null,
    ) {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment reminder for your school account',
        );
    }

    public function content(): Content
    {
        $tenant = $this->user->tenant ?? null;

        return new Content(
            view: 'emails.payment-reminder',
            with: [
                'user' => $this->user,
                'invoice' => $this->invoice,
                'schoolName' => $tenant?->school_name ?? config('app.name', 'Unish'),
                'url' => url('/dashboard'),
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
