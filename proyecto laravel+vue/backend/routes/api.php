<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\TareaController;
use App\Http\Controllers\Api\ReporteController;

Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas por Sanctum (opcional, puedes descomentar el middleware si ya lo configuraste en Kernel)
// Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('usuarios', UsuarioController::class);
    Route::get('tareas', [TareaController::class, 'index']);
    Route::post('tareas', [TareaController::class, 'store']);
    Route::get('tareas/exportar', [ReporteController::class, 'exportarPendientes']);
// });
