<?php

use App\Http\Controllers\CompraController;
use App\Http\Controllers\DetalleCompraController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PrediccionIaController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // -------------------------------------------------------------------------
    // Rutas de Camilo Aricapa (Ventas, Comandas y Facturación POS)
    // -------------------------------------------------------------------------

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

    // -------------------------------------------------------------------------
    // Rutas de Jonnathan Maldonado (Abastecimiento, Inventario e Inteligencia Artificial)
    // -------------------------------------------------------------------------

    // Rutas para Proveedores
    Route::apiResource('proveedores', ProveedorController::class);
    Route::get('proveedores/estado/{estado}', [ProveedorController::class, 'getByEstado']);
    Route::get('proveedores/nit/{nit}', [ProveedorController::class, 'findByNit']);
    Route::get('proveedores/razon-social/{razon_social}', [ProveedorController::class, 'findByRazonSocial']);
    Route::get('proveedores/correo/{correo}', [ProveedorController::class, 'findByCorreo']);

    // Rutas para Compras
    Route::apiResource('compras', CompraController::class);
    Route::get('compras/proveedor/{id_proveedor}', [CompraController::class, 'getByProveedor']);
    Route::get('compras/empleado/{id_empleado}', [CompraController::class, 'getByEmpleado']);
    Route::get('compras/fecha/{fecha_compra}', [CompraController::class, 'getByFecha']);
    Route::get('compras/factura/{numero_factura_proveedor}', [CompraController::class, 'findByNumeroFactura']);

    // Rutas para Detalle Compras
    Route::apiResource('detalles-compra', DetalleCompraController::class);
    Route::get('detalles-compra/compra/{id_compra}', [DetalleCompraController::class, 'getByCompra']);
    Route::get('detalles-compra/insumo/{id_insumo}', [DetalleCompraController::class, 'getByInsumo']);

    // Rutas para Predicciones IA
    Route::apiResource('predicciones-ia', PrediccionIaController::class);
    Route::get('predicciones-ia/insumo/{id_insumo}', [PrediccionIaController::class, 'getByInsumo']);
    Route::get('predicciones-ia/riesgo/{nivel_riesgo}', [PrediccionIaController::class, 'getByNivelRiesgo']);
    Route::get('predicciones-ia/estado/{estado}', [PrediccionIaController::class, 'getByEstado']);
    Route::get('predicciones-ia/horizonte/{horizonte_dias}', [PrediccionIaController::class, 'getByHorizonteDias']);
});
