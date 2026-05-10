<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Ejecuta los seeders necesarios para rellenar la base de datos con datos de prueba
     */
    public function run(): void
    {
        // Llamada al seeder de Ciclos formativos
        $this->call(CicloFormativoSeeder::class);
    }
}
