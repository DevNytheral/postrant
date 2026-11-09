<?php

use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // Rutas para Pedidos
    Route::apiResource('pedidos', PedidoController::class);
    Route::get('pedidos/codigo/{codigo}', [PedidoController::class, 'findByCodigo']);
    Route::get('pedidos/mesa/{idMesa}', [PedidoController::class, 'findByMesa']);
    Route::get('pedidos/estado/{estado}', [PedidoController::class, 'findByEstado']);
    Route::post('pedidos/{id}/solicitar-cuenta', [PedidoController::class, 'solicitarCuenta']);
    Route::post('pedidos/{id}/cancelar', [PedidoController::class, 'cancelar']);

    // Rutas para Detalles de Pedidos
    Route::apiResource('detalles-pedido', DetallePedidoController::class);
    Route::get('detalles-pedido/pedido/{idPedido}', [DetallePedidoController::class, 'findByPedido']);

    // Rutas para Pagos y Facturación POS
    Route::apiResource('pagos', PagoController::class);
    Route::get('pagos/pedido/{idPedido}', [PagoController::class, 'findByPedido']);
    Route::get('pagos/comprobante/{comprobante}', [PagoController::class, 'findByComprobante']);
});
