<?php

namespace App\Mail;

use App\Models\AppointmentBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public AppointmentBooking $booking,
        public ?string $note = null,
    ) {}

    public function envelope(): Envelope
    {
        $confirmed = $this->booking->status === AppointmentBooking::STATUS_CONFIRMED;
        $when = $this->booking->halfDaySummary() ?: ($this->booking->slot?->formattedRange() ?? '');
        $replyTo = (string) (config('brightshell.contact_recipient') ?: config('mail.from.address'));

        return new Envelope(
            subject: ($confirmed ? 'Rendez-vous confirmé' : 'Rendez-vous annulé').($when !== '' ? ' — '.$when : '').' · BrightShell',
            replyTo: $replyTo !== '' ? [new Address($replyTo, 'Lucas Espinar — BrightShell')] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment-status',
            text: 'emails.appointment-status-plain',
            with: [
                'booking' => $this->booking,
                'slot' => $this->booking->slot,
                'halfDays' => $this->booking->halfDayLines(),
                'confirmed' => $this->booking->status === AppointmentBooking::STATUS_CONFIRMED,
                'note' => $this->note,
            ],
        );
    }
}
