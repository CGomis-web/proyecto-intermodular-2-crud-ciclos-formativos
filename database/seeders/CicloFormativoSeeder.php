<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CicloFormativo;

class CicloFormativoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Inserta datos de prueba en la tabla ciclos_formativos.
     * Se incluyen diferentes modalidades y estados (activo/inactivo)
     * para poder comprobar correctamente la funcionalidad de filtros y búsqueda
     */
    public function run(): void
    {
        // Ciclos formativos de la familia de informática
        // Se incluyen variantes en modalidad (presencia / semipresencial)
        CicloFormativo::create([
            'nombre' => 'DAW',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Superior',
            'modalidad' => 'Presencial',
            'decreto_referencia' => 'BOE-A-2010-9269',
            'activo' => true
        ]);

        CicloFormativo::create([
            'nombre' => 'DAW',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Superior',
            'modalidad' => 'Semipresencial',
            'decreto_referencia' => 'BOE-A-2010-9269',
            'activo' => true
        ]);

        CicloFormativo::create([
            'nombre' => 'DAM',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Superior',
            'modalidad' => 'Presencial',
            'decreto_referencia' => 'BOE-A-2010-8067',
            'activo' => true
        ]);

        CicloFormativo::create([
            'nombre' => 'DAM',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Superior',
            'modalidad' => 'Semipresencial',
            'decreto_referencia' => 'BOE-A-2010-8067',
            'activo' => false
        ]);

        CicloFormativo::create([
            'nombre' => 'ASIR',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Superior',
            'modalidad' => 'Presencial',
            'decreto_referencia' => 'BOE-A-2009-18355',
            'activo' => true
        ]);

        CicloFormativo::create([
            'nombre' => 'ASIR',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Superior',
            'modalidad' => 'Semipresencial',
            'decreto_referencia' => 'BOE-A-2009-18355',
            'activo' => true
        ]);

        // CIclos de grado medio
        CicloFormativo::create([
            'nombre' => 'SMR',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Medio',
            'modalidad' => 'Presencial',
            'decreto_referencia' => 'BOE-A-2008-819',
            'activo' => true
        ]);

        CicloFormativo::create([
            'nombre' => 'SMR',
            'familia_profesional' => 'Informática y comunicaciones',
            'grado' => 'Medio',
            'modalidad' => 'Semipresencial',
            'decreto_referencia' => 'BOE-A-2008-819',
            'activo' => false
        ]);

        // Ejemplo de otra familia profesional para diversificar los datos
        CicloFormativo::create([
            'nombre' => 'Automatización y Robótica Industrial',
            'familia_profesional' => 'Electricidad y electrónica',
            'grado' => 'Superior',
            'modalidad' => 'Presencial',
            'decreto_referencia' => 'BOE-A-2011-19530',
            'activo' => false
        ]);
    }
}
