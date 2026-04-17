<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\VenueController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::get('categorias/activas', [CategoriaController::class, 'activasConEventos']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('events', EventController::class)->middleware('auth:sanctum');
Route::apiResource('venues', VenueController::class)->middleware('auth:sanctum');

Route::post('/login', [LoginController::class, 'login']);
Route::apiResource('categorias', CategoriaController::class);
