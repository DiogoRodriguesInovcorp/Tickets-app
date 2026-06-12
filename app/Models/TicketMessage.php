<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'contacto_id',
        'sender_type',
        'body',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contacto()
    {
        return $this->belongsTo(Contacto::class);
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }
}
