<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;
    public TicketMessage $ticketMessage;

    public function __construct(Ticket $ticket, TicketMessage $message)
    {
        $this->ticket = $ticket;
        $this->ticketMessage = $message;
    }

    public function build()
    {
        return $this->subject('Nova resposta no ticket - ' . $this->ticket->number)
            ->view('emails.ticket-reply');
    }
}
