<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductoInsumosController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Categorías
    Route::get('categorias/activas', [CategoriaController::class, 'activas']);

    Route::apiResource('categorias', CategoriaController::class);

    Route::patch('categorias/{categoria}/estado', [CategoriaController::class, 'cambiarEstado'])
        ->whereNumber('categoria');

    // Productos
    Route::get('productos/disponibles', [ProductoController::class, 'disponibles']);

    Route::get('productos/categoria/{idCategoria}', [ProductoController::class, 'porCategoria'])
        ->whereNumber('idCategoria');

    Route::apiResource('productos', ProductoController::class);

    Route::patch('productos/{producto}/disponibilidad', [ProductoController::class, 'cambiarDisponibilidad'])
        ->whereNumber('producto');

    // Insumos
    Route::get('insumos/stock-bajo', [InsumoController::class, 'stockBajo']);

    Route::apiResource('insumos', InsumoController::class);

    Route::patch('insumos/{insumo}/stock', [InsumoController::class, 'ajustarStock'])
        ->whereNumber('insumo');

    Route::post('insumos/{insumo}/compras', [InsumoController::class, 'registrarCompra'])
        ->whereNumber('insumo');

    // producto_insumo
    Route::get('producto-insumos/producto/{idProducto}', [ProductoInsumosController::class, 'porProducto'])
        ->whereNumber('idProducto');

    Route::get('producto-insumos/insumo/{idInsumo}', [ProductoInsumosController::class, 'porInsumo'])
        ->whereNumber('idInsumo');

    Route::apiResource('producto-insumos', ProductoInsumosController::class)
        ->parameters(['producto-insumos' => 'productoInsumo']);
});