<?php

namespace App\Mail;

use App\Models\Ad;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdPostedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ad $ad) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->ad->status === 'active'
                ? 'Your Ad is Live on Deep Escorts!'
                : 'Your Ad Has Been Submitted — Deep Escorts',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ad-posted',
        );
    }
}
