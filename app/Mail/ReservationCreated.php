<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
    }

    public function build(): self
    {
        return $this->subject('Confirmation de réservation')
            ->view('emails.reservation_created')
            ->with([
                'reservation' => $this->reservation,
                'resource' => $this->reservation->resource,
            ]);
    }
}
