<?php

use App\Http\Controllers\Api\PokemonController;
use Illuminate\Support\Facades\Route;

Route::get('/pokemon', [PokemonController::class, 'index']);
Route::post('/pokemon', [PokemonController::class, 'store']);
Route::delete('/pokemon/{id}', [PokemonController::class, 'destroy']);
