<?php

use App\Http\Controllers\AspiranteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CampaniaController;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InformeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SeguimientoController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Aspirante;


Route::get('/dashboard-aspirantes', function () {
    return view('dashboard-aspirantes');
})->middleware('auth');


Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard'); // Asegúrate de tener esta ruta definida
    }
    return view('welcome');
})->name('login');


Route::get('/formulario', function () {
    return view('osiris.formulario');
});


Route::get('/edwincastro', function () {
    return view('game'); // si está en resources/views/game.blade.php
});


// Rutas para la autenticación de Google
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Ruta para cerrar sesión
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); // Redirige a la página principal después de cerrar sesión
})->name('logout');


Route::middleware(['auth'])->group(function () {

    Route::middleware([AdminMiddleware::class])->group(function () {
       
    // Usuarios routes
    Route::get('/usuarios', [UserController::class, 'index'])->name('osiris.usuarios');
    Route::get('/usuarios/get', [UserController::class, 'getUsers'])->name('osiris.usuarios.get');
    Route::post('/usuarios', [UserController::class, 'store'])->name('osiris.usuarios.store');
    Route::put('/usuarios/{userId}', [UserController::class, 'update'])->name('osiris.usuarios.update');
    Route::post('/usuarios/{id}/activar', [UserController::class, 'activar'])->name('osiris.usuarios.activar');
    Route::post('/usuarios/{id}/inactivar', [UserController::class, 'inactivar'])->name('osiris.usuarios.inactivar');
    Route::put('/usuarios/{userId}/rol', [UserController::class, 'asignarRol'])->name('osiris.usuarios.rol');
    Route::get('usuarios/{id}', [UserController::class, 'getUser'])->name('osiris.usuarios.show');
    });

    Route::get('/programas', [ProgramaController::class, 'index'])->name('osiris.programas');
    Route::post('/programas/store', [ProgramaController::class, 'store'])->name('osiris.programas.store');
    Route::put('/programas/{id}', [ProgramaController::class, 'update'])->name('osiris.programas.update');
    Route::post('/programas/{id}/activar', [ProgramaController::class, 'activar'])->name('osiris.programas.activar');
    Route::post('/programas/{id}/inactivar', [ProgramaController::class, 'inactivar'])->name('osiris.programas.inactivar');
    Route::get('/programas/get', [ProgramaController::class, 'getProgramas'])->name('osiris.programas.get');
    Route::get('/programas/{id}', [ProgramaController::class, 'getPrograma'])->name('osiris.programas.show');

    Route::get('/campañas', [CampaniaController::class, 'index'])->name('osiris.campanias');
    Route::get('/api/campania', [CampaniaController::class, 'getCampanias'])->name('osiris.campanias.api');
    Route::post('/campañas/store', [CampaniaController::class, 'store'])->name('osiris.campanias.store');
    Route::put('/campañas/{cod_campania}', [CampaniaController::class, 'update'])->name('osiris.campanias.update');
    Route::post('/campañas/{cod_campania}/activar', [CampaniaController::class, 'activar'])->name('osiris.campanias.activar');
    Route::post('/campañas/{cod_campania}/inactivar', [CampaniaController::class, 'inactivar'])->name('osiris.campanias.inactivar');


    Route::get('/aspirantes-data', [AspiranteController::class, 'getData'])->name('aspirantes.data');
    Route::get('/aspirantes/{id}/edit-data', [AspiranteController::class, 'getEditData'])->name('aspirantes.edit-data');
Route::get('/aspirantes/exportar', [AspiranteController::class, 'exportarCSV'])->name('aspirantes.exportar');


    Route::get('/aspirantes', function () {
        return response()->json(Aspirante::all());
    });
 

    Route::get('/api', [AspiranteController::class, 'apiIndex'])->name('aspirantes.api');
    Route::get('/aspirantes', [AspiranteController::class, 'index'])->name('aspirantes.index');
    Route::post('/aspirantes', [AspiranteController::class, 'store'])->name('aspirantes.store');
    Route::get('/aspirantes/{id}', [AspiranteController::class, 'show'])->name('aspirantes.show');
    Route::put('/aspirantes/{id}', [AspiranteController::class, 'update'])->name('aspirantes.update');
    Route::delete('aspirantes/{id}', [AspiranteController::class, 'destroy'])->name('aspirantes.destroy');
    Route::post('/osiris/aspirantes/{id}/activar', [AspiranteController::class, 'activar'])->name('osiris.aspirantes.activar');
    Route::post('/osiris/aspirantes/{id}/inactivar', [AspiranteController::class, 'inactivar'])->name('osiris.aspirantes.inactivar');
    Route::get('/api/municipios/{cod_departamento}', [AspiranteController::class, 'obtenerMunicipios']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/top-municipios', [AspiranteController::class, 'topMunicipios'])->name('top.municipios');
    
    Route::get('/seguimientos', [SeguimientoController::class, 'index'])->name('seguimientos.index');
    Route::post('/seguimientos', [SeguimientoController::class, 'store'])->name('seguimientos.store');

    Route::get('/informes', [InformeController::class, 'index'])->name('informe.index');
    Route::post('/informes/data', [InformeController::class, 'getFilteredData'])->name('informes.data');
    Route::get('/informe/pdf', [InformeController::class, 'pdf'])->name('informe.pdf');
    

  
});


