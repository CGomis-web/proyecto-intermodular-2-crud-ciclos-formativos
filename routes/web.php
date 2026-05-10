<?php

use App\Http\Controllers\CicloFormativoController;
use Illuminate\Support\Facades\Route;

// Ruta principal de la aplicación (vista de bienvenida)
Route::get('/', function () {
    return view('welcome');
});

// Rutas CRUD para la gestión de ciclos formativos
Route::resource('ciclos-formativos', CicloFormativoController::class);
