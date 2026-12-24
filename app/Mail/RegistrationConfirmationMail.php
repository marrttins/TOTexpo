<?php

namespace App\Mail;

use App\Models\Registration;
use App\Services\BarcodeGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $barcodeSvg;

    public function __construct(public Registration $registration)
    {
        $this->barcodeSvg = BarcodeGenerator::svg($registration->reference_code, 56);
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        return new Envelope(
            subject: 'TOTEXPO 2027 Registration Confirmed — ' . $this->registration->reference_code,
            replyTo: $fromAddress ? [new Address($fromAddress, $fromName)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-confirmation',
        );
    }
}
