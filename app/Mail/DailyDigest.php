<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * The morning summary sent to the lawyer's own address: today's hearings,
 * deadlines ending today and today's reminders.
 */
class DailyDigest extends Mailable
{
    use Queueable;

    /**
     * @param  array<int, array{time: string, title: string, sub: string}>  $hearings
     * @param  array<int, array{title: string, sub: string}>  $deadlines
     * @param  array<int, array{time: string|null, title: string, sub: string}>  $reminders
     */
    public function __construct(
        public string $dateLabel,
        public string $officeName,
        public array $hearings,
        public array $deadlines,
        public array $reminders,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('reminders.digest_subject', ['date' => $this->dateLabel]));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.digest', with: ['url' => url('/danas')]);
    }
}
