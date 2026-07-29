<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;

// Rutas públicas
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas por Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']); //perfil
    Route::apiResource('categorias', CategoriaController::class)->except(['show']);
    Route::get('productos/buscar/{codigo}', [ProductoController::class, 'buscarPorCodigo']); // Buscar por código de barras (para el escáner del celular)
    Route::apiResource('productos', ProductoController::class)->except(['show']); // CRUD completo de productos (omitimos show porque index trae todo)
    Route::get('ventas', [VentaController::class, 'index']); //Todas las ventas
    Route::post('ventas', [VentaController::class, 'store']); //Nueva venta
});
