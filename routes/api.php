<?php

use App\Http\Controllers\AnuncioController;
use App\Http\Controllers\ApartadoController;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\FichaController;
use App\Http\Controllers\SocioController;
use Illuminate\Support\Facades\Route;

Route::apiResource('/anuncio', AnuncioController::class);
Route::apiResource('/socio', SocioController::class);
Route::apiResource('/ficha', FichaController::class);
Route::apiResource('/articulo', ArticuloController::class);
Route::apiResource('/apartado', ApartadoController::class);
Route::post('apartado/{apartado}/entrega', [ApartadoController::class, 'entrega']);
