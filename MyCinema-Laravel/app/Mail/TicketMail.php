<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
        $this->booking->loadMissing('screening.movie', 'screening.hall');
    }

    public function envelope(): Envelope
    {
        $screening = $this->booking->screening;

        return new Envelope(
            subject: "🎟️ Your tickets for {$screening->movie->title} — {$screening->starts_at->format('d M Y')}",
        );
    }

    public function content(): Content
    {
        $b = $this->booking;
        $s = $b->screening;

        $qrText = sprintf(
            'Booking #%d | Movie: %s | Date: %s | Hall: %s | Name: %s | Seats: %s | Total: %.2f EUR',
            $b->id, $s->movie->title, $s->starts_at->format('Y-m-d H:i'), $s->hall->name,
            $b->name, implode('; ', $b->seatLabels()), $b->total_price
        );

        return new Content(
            view: 'emails.ticket',
            text: 'emails.ticket-text',
            with: [
                'qrUrl' => 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data='.urlencode($qrText),
            ],
        );
    }
}
