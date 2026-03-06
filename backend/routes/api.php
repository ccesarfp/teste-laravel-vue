<?php

use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\CompraController;
use App\Http\Controllers\Api\VendaController;
use Illuminate\Support\Facades\Route;

Route::prefix('produtos')->group(function () {
    Route::get('/', [ProdutoController::class, 'index']);
    Route::post('/', [ProdutoController::class, 'store']);
    Route::get('{id}', [ProdutoController::class, 'show']);
    Route::put('{id}', [ProdutoController::class, 'update']);
    Route::delete('{id}', [ProdutoController::class, 'destroy']);
});

Route::prefix('compras')->group(function () {
    Route::get('/', [CompraController::class, 'index']);
    Route::post('/', [CompraController::class, 'store']);
    Route::get('{id}', [CompraController::class, 'show']);
});

Route::prefix('vendas')->group(function () {
    Route::get('/', [VendaController::class, 'index']);
    Route::post('/', [VendaController::class, 'store']);
    Route::get('{id}', [VendaController::class, 'show']);
    Route::post('{id}/cancelar', [VendaController::class, 'cancelar']);
});
