<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'number',
        'subject',
        'inbox_id',
        'ticket_status_id',
        'ticket_type_id',
        'operator_id',
        'entidade_id',
        'contacto_id',
        'cc_emails',
    ];

    protected $casts = [
        'cc_emails' => 'array',
    ];

    public function inbox()
    {
        return $this->belongsTo(Inbox::class);
    }

    public function status()
    {
        return $this->belongsTo(TicketStatus::class, 'ticket_status_id');
    }

    public function type()
    {
        return $this->belongsTo(TicketType::class, 'ticket_type_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    public function contacto()
    {
        return $this->belongsTo(Contacto::class);
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function logs()
    {
        return $this->hasMany(TicketActivityLog::class);
    }
}
