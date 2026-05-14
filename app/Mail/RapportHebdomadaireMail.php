<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RapportHebdomadaireMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $stats,
        public User $admin
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Rapport hebdomadaire GED — ' . now()->format('d/m/Y'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rapport-hebdomadaire',
        );
    }
}
