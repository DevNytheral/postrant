<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Matriz de Control de Acceso Basado en Roles (RBAC)
    |--------------------------------------------------------------------------
    |
    | Define los roles predefinidos del sistema y sus permisos asignados
    | según la documentación de arquitectura (DOC-003 / matriz_rbac.md).
    |
    */

    'roles' => [
        'Administrador' => [
            '*', // Acceso total irrestricto
        ],

        'Mesero' => [
            // Salón y Mesas
            'mesas.read',

            // Menú y Categorías
            'categorias.read',
            'productos.read',

            // Gestión de Pedidos y Comandas
            'pedidos.create',
            'pedidos.read',
            'pedidos.update',
            'detalles-pedido.create',
            'detalles-pedido.read',
            'detalles-pedido.update',
            'detalles-pedido.delete',
        ],

        'Cajero' => [
            // Salón y Mesas
            'mesas.read',

            // Menú y Categorías
            'categorias.read',
            'productos.read',

            // Consulta de Pedidos
            'pedidos.read',
            'detalles-pedido.read',

            // Liquidación y Cobro
            'pagos.create',
            'pagos.read',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Catálogo Maestro de Permisos del Sistema
    |--------------------------------------------------------------------------
    */
    'permissions' => [
        // Autenticación
        'auth.login' => 'Iniciar sesión en el sistema',
        'auth.me' => 'Consultar perfil de usuario autenticado',

        // Usuarios y Empleados
        'usuarios.create' => 'Crear usuarios/empleados',
        'usuarios.read' => 'Consultar usuarios/empleados',
        'usuarios.update' => 'Actualizar usuarios/empleados',
        'usuarios.delete' => 'Eliminar o inactivar usuarios/empleados',

        // Roles
        'roles.read' => 'Consultar roles predefinidos',

        // Mesas
        'mesas.create' => 'Crear mesas físicas',
        'mesas.read' => 'Consultar mesas físicas',
        'mesas.update' => 'Actualizar mesas físicas',
        'mesas.delete' => 'Eliminar mesas físicas',

        // Categorías y Productos
        'categorias.create' => 'Crear categorías de menú',
        'categorias.read' => 'Consultar categorías de menú',
        'categorias.update' => 'Actualizar categorías de menú',
        'categorias.delete' => 'Eliminar categorías de menú',
        'productos.create' => 'Crear productos del menú',
        'productos.read' => 'Consultar productos del menú',
        'productos.update' => 'Actualizar productos del menú',
        'productos.delete' => 'Eliminar productos del menú',

        // Insumos y Recetas
        'insumos.create' => 'Crear insumos de inventario',
        'insumos.read' => 'Consultar insumos de inventario',
        'insumos.update' => 'Actualizar insumos de inventario',
        'insumos.delete' => 'Eliminar insumos de inventario',
        'recetas.create' => 'Crear recetas de productos',
        'recetas.read' => 'Consultar recetas de productos',
        'recetas.update' => 'Actualizar recetas de productos',
        'recetas.delete' => 'Eliminar recetas de productos',

        // Proveedores y Compras
        'proveedores.create' => 'Crear proveedores',
        'proveedores.read' => 'Consultar proveedores',
        'proveedores.update' => 'Actualizar proveedores',
        'proveedores.delete' => 'Eliminar proveedores',
        'compras.create' => 'Registrar compras a proveedores',
        'compras.read' => 'Consultar compras a proveedores',
        'compras.update' => 'Actualizar compras a proveedores',
        'compras.delete' => 'Eliminar compras a proveedores',

        // Pedidos y Comandas
        'pedidos.create' => 'Crear pedidos/comandas',
        'pedidos.read' => 'Consultar pedidos/comandas',
        'pedidos.update' => 'Actualizar pedidos/comandas',
        'pedidos.delete' => 'Cancelar pedidos/comandas',
        'detalles-pedido.create' => 'Agregar ítems a comandas',
        'detalles-pedido.read' => 'Consultar ítems de comandas',
        'detalles-pedido.update' => 'Actualizar ítems de comandas',
        'detalles-pedido.delete' => 'Remover ítems de comandas',

        // Pagos y Facturación
        'pagos.create' => 'Registrar pagos y liquidar cuentas',
        'pagos.read' => 'Consultar pagos y facturación POS',

        // Inteligencia Artificial y Predicciones
        'predicciones.create' => 'Generar predicciones de IA',
        'predicciones.read' => 'Consultar predicciones y alertas de stock de IA',
        'predicciones.update' => 'Actualizar estado de predicciones de IA',
        'predicciones.delete' => 'Eliminar predicciones de IA',
    ],

];
