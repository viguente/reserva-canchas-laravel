<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CanchaController;
use App\Http\Controllers\ReservaController;

Route::get('/canchas', [App\Http\Controllers\CanchaController::class, 'index']);
Route::get('/canchas/{id}',[CanchaController::class, 'show']);
Route::post('/canchas',[CanchaController::class, 'store']);
Route::delete('canchas/{id}', [CanchaController::class, 'remove']);
Route::patch('/canchas/{id}' , [CanchaController:: class , 'update']);

Route::post('/reservas',[ReservaController::class, 'store']);
Route::get('/reservas', [ReservaController::class, 'index']);