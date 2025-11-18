<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'user_id',
        'fecha_inicio',
        'fecha_fin',
        'total'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'habitacion_reserva');
    }
}
