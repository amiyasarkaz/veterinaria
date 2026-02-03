<?php

use App\Http\Controllers\DuenoController;
use App\Http\Controllers\AnimalController;

Route::apiResource('duenos', DuenoController::class);
Route::apiResource('animales', AnimalController::class);

// DUEÑOS
Route::get('/duenos', [DuenoController::class, 'index']);
Route::post('/duenos', [DuenoController::class, 'store']);
Route::get('/duenos/{id}', [DuenoController::class, 'show']);
Route::put('/duenos/{id}', [DuenoController::class, 'update']);
Route::delete('/duenos/{id}', [DuenoController::class, 'destroy']);

// ANIMALES
Route::get('/animales', [AnimalController::class, 'index']);
Route::post('/animales', [AnimalController::class, 'store']);
Route::get('/animales/{id}', [AnimalController::class, 'show']);
Route::put('/animales/{id}', [AnimalController::class, 'update']);
Route::delete('/animales/{id}', [AnimalController::class, 'destroy']);


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
