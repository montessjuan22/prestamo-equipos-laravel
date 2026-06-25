<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitante extends Model
{
    // Campos permitidos para guardar desde el formulario
    protected $fillable = ['documento', 'nombre', 'correo', 'telefono'];

    /**
     * Relación: Un solicitante puede tener muchos préstamos de equipos.
     */
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}