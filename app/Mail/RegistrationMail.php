<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fullName;
    public $otp;

    public function __construct($fullName, $otp)
    {
        $this->fullName = $fullName;
        $this->otp = $otp;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SINERGI Account Registration Verification Code',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.registration',
        );
    }
}
