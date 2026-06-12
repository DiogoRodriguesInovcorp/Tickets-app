<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
