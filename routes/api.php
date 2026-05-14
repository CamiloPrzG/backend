<?php

use App\Http\Controllers\Api\AgenteController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\ContactoController;
use App\Http\Controllers\Api\EventoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'API REST Agenda Cultural Rural - Fundacion AlmaNatura',
        'version' => '1.0',
        'endpoints' => [
            'auth' => ['POST /login', 'POST /logout', 'GET /me'],
            'eventos' => [
                'GET /eventos',
                'POST /eventos',
                'GET /eventos/{id}',
                'PUT /eventos/{id}',
                'DELETE /eventos/{id}',
            ],
            'catalogo' => ['GET /categorias'],
            'contacto' => ['POST /contacto'],
            'agentes' => ['GET /agentes', 'POST /agentes', 'GET /agentes/{id}', 'PUT /agentes/{id}', 'DELETE /agentes/{id}'],
        ],
    ]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::get('/eventos', [EventoController::class, 'index']);
Route::get('/eventos/{id}', [EventoController::class, 'show']);
Route::get('/categorias', [CatalogoController::class, 'categorias']);
Route::post('/contacto', [ContactoController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/eventos', [EventoController::class, 'store']);
    Route::put('/eventos/{id}', [EventoController::class, 'update']);
    Route::patch('/eventos/{id}', [EventoController::class, 'update']);
    Route::delete('/eventos/{id}', [EventoController::class, 'destroy']);

    Route::middleware('soloAdmin')->group(function () {
        Route::apiResource('agentes', AgenteController::class);
    });
});
