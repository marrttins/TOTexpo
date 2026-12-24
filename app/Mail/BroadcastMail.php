<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $emailSubject,
        public string $emailBody,
    ) {
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address', 'info@totexpo.com.ng');
        $fromName = config('mail.from.name', 'Titans of Tech Conference & Expo');

        return new Envelope(
            subject: $this->emailSubject,
            replyTo: [new Address($fromAddress, $fromName)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.broadcast',
            text: view()->exists('emails.broadcast-text') ? 'emails.broadcast-text' : null,
        );
    }
}
