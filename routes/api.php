<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CamisetaController;
use App\Http\Controllers\TallaController;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'project' => 'todocamisetas'
    ]);
});

Route::apiResource('clientes', ClienteController::class);
Route::get('/clientes/{cliente}/camisetas', [ClienteController::class, 'camisetas']);
Route::post('/clientes/{cliente}/camisetas', [ClienteController::class, 'asignarCamisetas']);

Route::apiResource('camisetas', CamisetaController::class);
Route::get('/camisetas/{camiseta}/precio-final', [CamisetaController::class, 'precioFinal']);
Route::post('/camisetas/{camiseta}/tallas', [CamisetaController::class, 'asignarTallas']);

Route::apiResource('tallas', TallaController::class);
