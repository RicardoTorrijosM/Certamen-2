<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ParticipanteApiController;
use App\Http\Controllers\Api\PremioApiController;
use Illuminate\Support\Facades\Route;

// Ruta pública para obtener el token JWT
Route::post('/login', [AuthApiController::class, 'login']);

// Rutas protegidas por JWT
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    Route::get('/participantes', [ParticipanteApiController::class, 'index']);
    Route::post('/participantes', [ParticipanteApiController::class, 'store']);
    Route::get('/participantes/{id}', [ParticipanteApiController::class, 'show']);
    Route::put('/participantes/{id}', [ParticipanteApiController::class, 'update']);
    Route::delete('/participantes/{id}', [ParticipanteApiController::class, 'destroy']);
    Route::post('/sortear', [ParticipanteApiController::class, 'sortear']);

    Route::get('/premios', [PremioApiController::class, 'index']);
});