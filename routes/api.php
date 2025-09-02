<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\AspiranteFormularioController;



// Rutas de aspirantes
Route::prefix('aspirantes')->group(function () {
    Route::post('/', [AspiranteFormularioController::class, 'store']);
});

// Rutas de catálogos
Route::get('/generos', [CatalogoController::class, 'generos']);
Route::get('/tipos-documento', [CatalogoController::class, 'tiposDocumento']);
Route::get('/programas', [CatalogoController::class, 'programas']);
Route::get('/departamentos', [CatalogoController::class, 'departamentos']);
Route::get('/municipios', [CatalogoController::class, 'municipios']);
Route::get('/municipio', [CatalogoController::class, 'municipio']);
Route::get('/campanias', [CatalogoController::class, 'campanias']);