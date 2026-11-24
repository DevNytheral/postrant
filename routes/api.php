<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DetalleCompraController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PrediccionIaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductoInsumoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // -------------------------------------------------------------------------
    // Autenticación y Sesión (JWT / CU-02)
    // -------------------------------------------------------------------------
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
        });
    });

    // -------------------------------------------------------------------------
    // Rutas de Sergio Bermúdez (Seguridad, Identidad RBAC y Salón)
    // -------------------------------------------------------------------------

    // Roles (RBAC)
    Route::apiResource('roles', RolController::class);
    Route::get('roles/nombre/{nombre_rol}', [RolController::class, 'findByName']);

    // Usuarios
    Route::apiResource('usuarios', UsuarioController::class);
    Route::get('usuarios/rol/{id_rol}', [UsuarioController::class, 'findByRol']);
    Route::get('usuarios/estado/{estado}', [UsuarioController::class, 'findByEstado']);
    Route::get('usuarios/identificacion/{num_identificacion}', [UsuarioController::class, 'findByIdentificacion']);
    Route::get('usuarios/correo/{correo}', [UsuarioController::class, 'findByCorreo']);

    // Compatibilidad retroactiva /empleados
    Route::apiResource('empleados', UsuarioController::class);
    Route::get('empleados/rol/{id_rol}', [UsuarioController::class, 'findByRol']);
    Route::get('empleados/estado/{estado}', [UsuarioController::class, 'findByEstado']);
    Route::get('empleados/identificacion/{num_identificacion}', [UsuarioController::class, 'findByIdentificacion']);
    Route::get('empleados/correo/{correo}', [UsuarioController::class, 'findByCorreo']);

    // Salón y Mesas
    Route::apiResource('mesas', MesaController::class);
    Route::get('mesas/numero/{numero_mesa}', [MesaController::class, 'findByNumero']);
    Route::get('mesas/estado/{estado}', [MesaController::class, 'findByEstado']);
    Route::get('mesas/ubicacion/{ubicacion}', [MesaController::class, 'findByUbicacion']);
    Route::get('mesas/activas', [MesaController::class, 'mesasActivas']);
    Route::get('salon/mesas-activas', [MesaController::class, 'mesasActivas']);

    // -------------------------------------------------------------------------
    // Rutas de Sebastián Flórez (Menú, Inventario de Insumos y Recetas)
    // -------------------------------------------------------------------------

    // Categorías de productos
    Route::apiResource('categorias', CategoriaController::class);
    Route::get('categorias/nombre/{nombre_categoria}', [CategoriaController::class, 'findByName']);
    Route::get('categorias/estado/{activa}', [CategoriaController::class, 'findByState']);

    // Productos
    Route::apiResource('productos', ProductoController::class);
    Route::get('productos/nombre/{nombre_producto}', [ProductoController::class, 'findByName']);
    Route::get('productos/categoria/{id_categoria}', [ProductoController::class, 'findByCategory']);
    Route::get('productos/disponibilidad/{disponible}', [ProductoController::class, 'findByState']);

    // Insumos
    Route::apiResource('insumos', InsumoController::class);
    Route::get('insumos/nombre/{nombre_insumo}', [InsumoController::class, 'findByName']);
    Route::get('insumos/unidad/{unidad_medida}', [InsumoController::class, 'findByUnit']);
    Route::get('insumos/stock/{stock_actual}', [InsumoController::class, 'findByStock']);

    // Recetas (Producto - Insumos)
    Route::apiResource('producto-insumos', ProductoInsumoController::class);
    Route::get('producto-insumos/producto/{id_producto}', [ProductoInsumoController::class, 'findByProduct']);
    Route::get('producto-insumos/insumo/{id_insumo}', [ProductoInsumoController::class, 'findBySupply']);
    Route::get('producto-insumos/cantidad/{cantidad_requerida}', [ProductoInsumoController::class, 'findByQuantity']);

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
    Route::get('compras/usuario/{id_usuario}', [CompraController::class, 'getByEmpleado']);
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
