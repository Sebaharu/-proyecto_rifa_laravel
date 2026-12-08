<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\RifaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'mostrarLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.procesar');

});

Route::middleware('auth')->group(function () {

    Route::get('/panel', [PanelController::class, 'index'])
        ->name('panel');

    Route::post('/salir', [AuthController::class, 'salir'])
        ->name('salir');

    Route::get('/rifa', [RifaController::class, 'index'])
        ->name('rifa');

    Route::post('/rifa', [RifaController::class, 'gestionar'])
        ->name('rifa.gestionar');

    Route::get('/buscar', function () {
        return 'Busqueda de participantes en desarrollo';
    })->name('buscar');

    Route::get('/subir-comprobante', function () {
        return 'Carga de comprobantes en desarrollo';
    })->name('comprobantes.subir');

    Route::get('/archivos', function () {
        return 'Visualizacion de comprobantes en desarrollo';
    })->name('comprobantes.archivos');

});