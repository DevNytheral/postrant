<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductoInsumosController;
use Illuminate\Support\Facades\Route;

// Categorías
Route::apiResource('categorias', CategoriaController::class);
Route::patch('categorias/{categoria}/estado', [CategoriaController::class, 'cambiarEstado'])
    ->name('categorias.estado');

// Productos
Route::apiResource('productos', ProductoController::class);
Route::patch('productos/{producto}/disponibilidad', [ProductoController::class, 'cambiarDisponibilidad'])
    ->name('productos.disponibilidad');

// Insumos
Route::apiResource('insumos', InsumoController::class);
Route::patch('insumos/{insumo}/stock', [InsumoController::class, 'ajustarStock'])
    ->name('insumos.stock');
Route::post('insumos/{insumo}/compras', [InsumoController::class, 'registrarCompra'])
    ->name('insumos.compras');

// Recetas (producto_insumo)
Route::apiResource('producto-insumos', ProductoInsumosController::class)
    ->parameters(['producto-insumos' => 'productoInsumo']);