<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\RifaController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\ComprobanteController;

// Ruta principal
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas para usuarios no autenticados
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'mostrarLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.procesar');

});

// Rutas protegidas
Route::middleware('auth')->group(function () {

    // Panel principal
    Route::get('/panel', [PanelController::class, 'index'])
        ->name('panel');

    // Cerrar sesion
    Route::post('/salir', [AuthController::class, 'salir'])
        ->name('salir');

    // Sistema de reservas
    Route::get('/rifa', [RifaController::class, 'index'])
        ->name('rifa');

    Route::post('/rifa', [RifaController::class, 'gestionar'])
        ->name('rifa.gestionar');

    // Busqueda de participantes
    Route::get('/buscar', [BusquedaController::class, 'index'])
        ->name('buscar');

    // Formulario de comprobantes
    Route::get('/subir-comprobante', [ComprobanteController::class, 'mostrarFormulario'])
        ->name('comprobantes.subir');

    // Guardar comprobante
    Route::post('/subir-comprobante', [ComprobanteController::class, 'guardar'])
        ->name('comprobantes.guardar');

    // Listar comprobantes
    Route::get('/archivos', [ComprobanteController::class, 'listar'])
        ->name('comprobantes.archivos');

    // Visualizar comprobante
    Route::get('/archivos/{nombre}', [ComprobanteController::class, 'ver'])
        ->name('comprobantes.ver');

});