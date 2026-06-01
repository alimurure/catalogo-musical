<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    // RF-02: Forzamos el nombre de la tabla en español ya que por defecto buscaría "albums"
    protected $table = 'albumes';

    // Campos permitidos para asignación masiva desde los formularios (RF-18 al RF-22)
    protected $fillable = [
        'titulo', 
        'artista', 
        'anio', 
        'precio', 
        'portada', 
        'genero_id'
    ];

    /**
     * Relación inversa (Muchos a Uno): Un Álbum pertenece a un Género (RF-04)
     */
    public function genero()
    {
        return $this->belongsTo(Genero::class, 'genero_id');
    }
}