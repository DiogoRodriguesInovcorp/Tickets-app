<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $fillable = [
        'nome',
        'funcao',
        'email',
        'telefone',
        'telemovel',
        'notas_internas',
    ];

    public function entidades()
    {
        return $this->belongsToMany(Entidade::class, 'contacto_entidade')
            ->withTimestamps();
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
