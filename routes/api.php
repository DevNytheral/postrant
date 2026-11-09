<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductoInsumoController;

Route::prefix('v1')->group(function () {

    // RUTAS DE CATEGORÍAS

    Route::apiResource('categorias', CategoriaController::class)
        ->parameters(['categorias' => 'categoria']);

    Route::get(
        'categorias/nombre/{nombre_categoria}',
        [CategoriaController::class, 'findByName']
    );

    Route::get(
        'categorias/estado/{activa}',
        [CategoriaController::class, 'findByState']
    )->whereIn('activa', ['0', '1']);

    // RUTAS DE INSUMOS
    Route::apiResource('insumos', InsumoController::class)
        ->parameters(['insumos' => 'insumo']);

    Route::get(
        'insumos/nombre/{nombre_insumo}',
        [InsumoController::class, 'findByName']
    );

    Route::get(
        'insumos/unidad/{unidad_medida}',
        [InsumoController::class, 'findByUnit']
    );

    Route::get(
        'insumos/stock/{stock_actual}',
        [InsumoController::class, 'findByStock']
    )->whereNumber('stock_actual');

    // RUTAS DE PRODUCTOS
    Route::apiResource('productos', ProductoController::class)
        ->parameters(['productos' => 'producto']);

    Route::get(
        'productos/nombre/{nombre_producto}',
        [ProductoController::class, 'findByName']
    );

    Route::get(
        'productos/categoria/{id_categoria}',
        [ProductoController::class, 'findByCategory']
    )->whereNumber('id_categoria');

    Route::get(
        'productos/disponibilidad/{disponible}',
        [ProductoController::class, 'findByState']
    )->whereIn('disponible', ['true', 'false', '1', '0']);


    // RUTAS DE PRODUCTO - INSUMO (RECETAS)
    Route::apiResource('productos-insumos', ProductoInsumoController::class)
        ->parameters(['productos-insumos' => 'productoInsumo']);

    Route::get(
        'productos-insumos/producto/{id_producto}',
        [ProductoInsumoController::class, 'findByProduct']
    )->whereNumber('id_producto');

    Route::get(
        'productos-insumos/insumo/{id_insumo}',
        [ProductoInsumoController::class, 'findBySupply']
    )->whereNumber('id_insumo');

    Route::get(
        'productos-insumos/cantidad/{cantidad_requerida}',
        [ProductoInsumoController::class, 'findByQuantity']
    )->whereNumber('cantidad_requerida');

});
