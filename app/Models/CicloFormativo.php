<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo que representa la tabla 'ciclos_formativos'.
 * Permite interactuar con la base de datos mediante Eloquent ORM.
 */
class CicloFormativo extends Model
{
    // NOmbre de la tabla asociada al modelo
    protected $table = 'ciclos_formativos';

    /**
     * Atributos que pueden ser asignados
     * Se utiliza para permitir la inserción y actualización de datos desde formularios.
     */
    protected $fillable = [
        'nombre',
        'familia_profesional',
        'grado',
        'modalidad',
        'decreto_referencia',
        'activo'
    ];
}
