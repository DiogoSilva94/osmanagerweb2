<?php

use App\Http\Controllers\Api\OrdemServicoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// acesso TOTALMENTE público
Route::get('/', [OrdemServicoController::class, 'index']);
Route::post('/store', [OrdemServicoController::class, 'store']);
Route::get('/GetById/{id}', [OrdemServicoController::class, 'show']);
Route::put('/update/{id}', [OrdemServicoController::class, 'update']);
Route::delete('/delete/{id}', [OrdemServicoController::class, 'destroy']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
