<?php

use App\Http\Controllers\Api\CepController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rotas da API de Consulta de CEP
|
*/

Route::prefix('cep')->group(function () {
    Route::get('/{cep}', [CepController::class, 'show']);
    Route::post('/consultar', [CepController::class, 'consultar']);
});

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'message' => 'API de CEP funcionando']);
});