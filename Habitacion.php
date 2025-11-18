<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    // ✔️ NOMBRE CORRECTO DE LA TABLA
    protected $table = 'habitaciones';

    protected $fillable = [
        'tipo_habitacion_id',
        'numero',
        'nombre',
        'descripcion',
        'activo'
    ];

    // ✔️ RELACIÓN CORRECTA
    public function tipo()
    {
        return $this->belongsTo(TipoHabitacion::class, 'tipo_habitacion_id');
    }

    public function reservas()
    {
        return $this->belongsToMany(Reserva::class, 'habitacion_reserva');
    }
}
