<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Genero;
use App\Models\Album;
use Illuminate\Support\Facades\Hash;

class SistemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. RF-05: Carga de usuarios de prueba (un Administrador y un Usuario normal)
        User::create([
            'name' => 'Profesor Admin',
            'email' => 'admin@musical.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin' // Rol con acceso total
        ]);

        User::create([
            'name' => 'Alumno User',
            'email' => 'user@musical.com',
            'password' => Hash::make('user123'),
            'role' => 'user' // Rol de usuario normal con carrito
        ]);

        // 2. RF-06: Insertar al menos 3 registros en la tabla principal (Generos)
        $rock = Genero::create([
            'nombre' => 'Rock',
            'descripcion' => 'Género enfocado en la guitarra eléctrica, batería y ritmos enérgicos.'
        ]);

        $pop = Genero::create([
            'nombre' => 'Pop',
            'descripcion' => 'Música popular con estructuras sencillas y estribillos pegadizos.'
        ]);

        $jazz = Genero::create([
            'nombre' => 'Jazz',
            'descripcion' => 'Basado en la improvisación, ritmos sincopados y armonías complejas.'
        ]);

        // 3. RF-06: Insertar al menos 5 registros en la tabla secundaria (Albumes)
        // Dejamos el campo 'portada' en null para que simulen usar un placeholder por defecto
        Album::create([
            'titulo' => 'Abbey Road',
            'artista' => 'The Beatles',
            'anio' => 1969,
            'precio' => 45.50,
            'portada' => null,
            'genero_id' => $rock->id
        ]);

        Album::create([
            'titulo' => 'Thriller',
            'artista' => 'Michael Jackson',
            'anio' => 1982,
            'precio' => 39.90,
            'portada' => null,
            'genero_id' => $pop->id
        ]);

        Album::create([
            'titulo' => 'Kind of Blue',
            'artista' => 'Miles Davis',
            'anio' => 1959,
            'precio' => 52.00,
            'portada' => null,
            'genero_id' => $jazz->id
        ]);

        Album::create([
            'titulo' => 'Back in Black',
            'artista' => 'AC/DC',
            'anio' => 1980,
            'precio' => 42.00,
            'portada' => null,
            'genero_id' => $rock->id
        ]);

        Album::create([
            'titulo' => 'Future Nostalgia',
            'artista' => 'Dua Lipa',
            'anio' => 2020,
            'precio' => 35.00,
            'portada' => null,
            'genero_id' => $pop->id
        ]);
    }
}