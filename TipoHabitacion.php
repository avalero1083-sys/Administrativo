<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoHabitacion extends Model
{
    protected $table = 'tipo_habitaciones'; // <-- AGREGA ESTO Y LISTO

    protected $fillable = ['nombre','descripcion','precio_noche'];

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class);
    }
}

