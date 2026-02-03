<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnimalController;
use App\Http\Controllers\Api\DuenoController;

// Rutas CRUD - Animales
Route::apiResource('animales', AnimalController::class);

// Rutas CRUD - Dueños
Route::apiResource('duenos', DuenoController::class);