<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'email'
    ];
    
    public function reservas(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(Reserva::class);
    }
    
}
