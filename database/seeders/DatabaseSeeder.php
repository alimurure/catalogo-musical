<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamamos al seeder personalizado que contiene los usuarios, géneros y álbumes de prueba
        $this->call(SistemaSeeder::class);
    }
}