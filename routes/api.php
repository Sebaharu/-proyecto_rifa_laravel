<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PremioController;

// Comprobar funcionamiento de la API
Route::get('/estado', function () {
    return response()->json([
        'mensaje' => 'API REST funcionando correctamente'
    ]);
});

// Inicio de sesion mediante JWT
Route::post('/login', [ApiAuthController::class, 'login'])
    ->middleware('throttle:10,1');

// Servicios protegidos mediante JWT
Route::middleware('auth:api')->group(function () {

    // Usuario autenticado
    Route::get('/usuario', [ApiAuthController::class, 'usuario']);

    // Listar participantes
    Route::get('/participantes', [ParticipanteController::class, 'index']);

    // Registrar participante
    Route::post('/participantes', [ParticipanteController::class, 'store']);

    // Actualizar participante
    Route::put('/participantes/{id}', [ParticipanteController::class, 'update'])
        ->whereNumber('id');

    // Eliminar participante
    Route::delete('/participantes/{id}', [ParticipanteController::class, 'destroy'])
        ->whereNumber('id');

    // Listar premios
    Route::get('/premios', [PremioController::class, 'index']);

    // Cerrar sesion e invalidar token
    Route::post('/logout', [ApiAuthController::class, 'logout']);

});