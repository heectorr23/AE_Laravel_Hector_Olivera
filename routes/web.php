<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_HOA_Controller;

/**
 * Rutas de la aplicación - Héctor Olivera (HOA)
 * 
 * Define todas las rutas web de la aplicación.
 * Organiza las rutas por funcionalidad y aplica nombres descriptivos.
 */

// Ruta principal - Redirige al listado de productos
Route::get('/', function () {
    return redirect()->route('productos.index');
});

// Rutas para productos - Utilizando Producto_HOA_Controller
// Se utiliza name() para dar nombres a las rutas y facilitar su uso en las vistas
Route::get('/productos', [Producto_HOA_Controller::class, 'index'])
    ->name('productos.index');

Route::get('/productos/{id}', [Producto_HOA_Controller::class, 'show'])
    ->name('productos.show');
