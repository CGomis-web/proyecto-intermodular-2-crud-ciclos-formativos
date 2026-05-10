<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla 'ciclos_formativos' con los campaos necesarios para almacenar la información de los ciclos
     */
    public function up(): void
    {
        Schema::create('ciclos_formativos', function (Blueprint $table) {
            $table->id();                                    // Clave primaria autoincremental
            $table->string('nombre', 150);                   // Nombre del ciclo formativo
            $table->string('familia_profesional', 100);      // Familia profesional a la que pertenece el ciclo
            $table->string('grado', 50);                     // Tipo de grado (medio o superior)
            $table->string('modalidad', 80);                 // Modalidad (presencial o semipresencial)
            $table->string('decreto_referencia', 250);       // Referencia del decreto oficial (BOE)
            $table->boolean('activo')->default(true);        // Indica si el ciclo está activo o no
            $table->timestamps();                            // Campos de fecha de creación y actualización
        });
    }

    /**
     * Reverse the migrations.
     * Elimina la tabla 'ciclos_formativos' cuando se deshacen los cambios de la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('ciclos_formativos');
    }
};
