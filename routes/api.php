<?php

use App\Http\Controllers\FrasesMotivacionalesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



//rutas para APIs que devuelven JSON (sin sesión).

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/frases_motivacionales', [FrasesMotivacionalesController::class, 'index']);//http://127.0.0.1:8000/api/frases_motivacionales
Route::post('/frases_motivacionales', [FrasesMotivacionalesController::class, 'store']);