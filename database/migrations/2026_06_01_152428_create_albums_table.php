<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cambiamos 'albums' a 'albumes' para trabajar en español
        Schema::create('albumes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('artista');
            $table->integer('anio');
            $table->decimal('precio', 8, 2);
            $table->string('portada')->nullable(); // Guardará el nombre físico del archivo de imagen (RF-22)
            
            // Relación con la tabla principal (generos) con eliminación en cascada (RF-23)
            $table->foreignId('genero_id')->constrained('generos')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albumes');
    }
};