<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CidadeController;
use App\Http\Controllers\Api\UfController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Starter Laravel
|--------------------------------------------------------------------------
|
| Rotas da API REST equivalente ao starter_php
|
*/

// Rotas públicas
Route::post('/auth/login', [AuthController::class, 'login']);

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    
    // UFs
    Route::get('/ufs', [UfController::class, 'index']);
    Route::get('/ufs/{uf}', [UfController::class, 'show']);
    Route::get('/ufs/{uf}/cidades', [UfController::class, 'cidades']);
    
    // Cidades
    Route::get('/cidades', [CidadeController::class, 'index']);
    Route::get('/cidades/{cidade}', [CidadeController::class, 'show']);
});
