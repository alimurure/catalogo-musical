<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    // Nombre de la tabla asignada de forma explícita
    protected $table = 'generos';

    // Campos permitidos para rellenar desde formularios (RF-07 al RF-11)
    protected $fillable = [
        'nombre', 
        'descripcion'
    ];

    /**
     * Relación Uno a Muchos: Un Género musical posee muchos Álbumes (RF-04 y RF-27)
     */
    public function albumes()
    {
        return $this->hasMany(Album::class, 'genero_id');
    }
}