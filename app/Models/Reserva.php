<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'cancha_id',
        'cliente_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'estado',
        'precio_total',
    ];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
        'precio_total' => 'integer',
    ];

    public function cancha(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Cancha::class);
    }

    public function cliente(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
