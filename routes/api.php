<?php

use App\Http\Controllers\FrasesMotivacionalesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;



//rutas para APIs que devuelven JSON (sin sesión).

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/frases_motivacionales', [FrasesMotivacionalesController::class, 'index']);//http://127.0.0.1:8000/api/frases_motivacionales
Route::post('/frases_motivacionales', [FrasesMotivacionalesController::class, 'store']);
Route::get('/siu-guarani/estudiante/{dni}',function($dni){
    $path=storage_path('app/public/estudiante.json');

    if(!file_exists($path)){
        return response()->json(['error'=>'No se encontró el archivo de datos'],404);
    }
    $json=json_decode(file_get_contents($path));

    switch($json->estado){
        case 'OK':
            break;
       case 'NOT_FOUND':
            return response()->json(['error'=>'No existe estudiante con el DNI indicado'],404);
       case 'FORBIDDEN':
            return response()->json(['error'=>'El usuario no posee permisos para acceder a este recurso'],403);
        case 'UNAUTHORIZED':
            return response()->json(['error'=>'Falló autenticación'],401);
        case 'SERVICE_UNAVAILABLE':
            return response()->json(['error'=>'SIU caido o en mantenimiento'],503);
        case 'INTERNAL_ERROR':
            return response()->json(['error'=>'Error inesperado en SIU Guaraní'],500);;
    }

    return response()->json($json);
});

