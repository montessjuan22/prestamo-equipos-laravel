<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    // IMPORTANTE: Especificamos explícitamente qué campos se pueden llenar en masa
    protected $fillable = ['codigo', 'nombre', 'categoria', 'marca', 'estado'];

    /**
     * Relación inversa opcional: Un equipo puede tener muchos préstamos históricos.
     */
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}