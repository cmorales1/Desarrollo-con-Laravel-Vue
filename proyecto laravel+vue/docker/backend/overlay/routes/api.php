<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\TareaController;

Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::get('/tareas',   [TareaController::class, 'index']); // ajusta al nombre real

