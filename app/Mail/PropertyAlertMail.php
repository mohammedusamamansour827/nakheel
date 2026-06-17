<?php

namespace App\Mail;

use App\Models\Property;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PropertyAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Property $property,
        public User $recipient
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🏠 وحدة جديدة تناسبك في كمبوند النخيل',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.property-alert',
        );
    }
}