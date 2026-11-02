---
id: DOC-032
titulo: "Diccionario de Datos Detallado del Sistema PostRant"
version: 2.0.0
fecha: 2026-11-02
tags: [base-de-datos, diccionario, sql, catalogo]
---

# Diccionario de Datos del Sistema PostRant

A continuación se detalla la especificación técnica de cada columna, tipo de dato, longitud, restricciones de nulidad, claves y descripción para las 14 tablas del modelo:

---

### 1. Tabla: `rol`
Almacena los perfiles de acceso y permisos predeterminados en el sistema.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_rol` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del rol. |
| `nombre_rol` | VARCHAR(50) | NO | UK | - | Nombre del rol (`Administrador`, `Mesero`, `Cajero`). |
| `descripcion` | VARCHAR(255) | SÍ | - | NULL | Explicación de las responsabilidades del rol. |

---

### 2. Tabla: `empleado`
Almacena la información de los trabajadores con credenciales de acceso al software.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_empleado` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del empleado. |
| `nombres` | VARCHAR(100) | NO | - | - | Nombres del empleado. |
| `apellidos` | VARCHAR(100) | NO | - | - | Apellidos del empleado. |
| `num_identificacion` | VARCHAR(20) | NO | UK | - | Cédula de ciudadanía o extranjería única. |
| `telefono` | VARCHAR(20) | SÍ | - | NULL | Número telefónico de contacto. |
| `correo` | VARCHAR(150) | NO | UK | - | Correo electrónico para notificaciones y login. |
| `nombre_usuario` | VARCHAR(50) | NO | UK | - | Nombre de usuario para iniciar sesión. |
| `password_hash` | VARCHAR(255) | NO | - | - | Hash criptográfico de la contraseña (Bcrypt/Argon2). |
| `estado` | ENUM('activo', 'inactivo') | NO | - | 'activo' | Estado operativo de la cuenta del trabajador. |
| `fecha_ingreso` | DATE | NO | - | CURRENT_DATE | Fecha de vinculación laboral. |
| `id_rol` | INT UNSIGNED | NO | FK | - | Clave foránea referenciando a `rol(id_rol)`. |

---

### 3. Tabla: `mesa`
Representa las mesas físicas del restaurante y su estado en tiempo real.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_mesa` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único de la mesa. |
| `numero_mesa` | VARCHAR(10) | NO | UK | - | Número o código visible de la mesa (ej. "M-01", "T-04"). |
| `capacidad` | SMALLINT UNSIGNED | NO | - | 4 | Capacidad máxima de comensales sentados. |
| `ubicacion` | VARCHAR(50) | NO | - | 'Salón Principal' | Zona física (`Salón`, `Terraza`, `Barra`). |
| `estado` | ENUM('disponible', 'ocupada', 'reservada', 'en_cuenta', 'mantenimiento') | NO | - | 'disponible' | Estado dinámico de la mesa en el salón. |

---

### 4. Tabla: `categoria`
Agrupa comercialmente los productos del menú.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_categoria` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único de la categoría. |
| `nombre_categoria` | VARCHAR(100) | NO | UK | - | Nombre descriptivo (`Entradas`, `Bebidas`, etc.). |
| `descripcion` | VARCHAR(255) | SÍ | - | NULL | Detalles de los productos que componen el grupo. |
| `activa` | BOOLEAN | NO | - | TRUE | Indica si la categoría está visible para la venta. |

---

### 5. Tabla: `producto`
Contiene los platos y bebidas listados en la carta para la venta al público.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_producto` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del producto. |
| `nombre_producto` | VARCHAR(150) | NO | - | - | Nombre comercial del plato o bebida. |
| `descripcion` | TEXT | SÍ | - | NULL | Detalle de ingredientes y preparación. |
| `precio` | DECIMAL(12, 2) | NO | - | - | Precio de venta al público en moneda local (COP). |
| `disponible` | BOOLEAN | NO | - | TRUE | Estado de disponibilidad en cocina. |
| `id_categoria` | INT UNSIGNED | NO | FK | - | Clave foránea referenciando a `categoria(id_categoria)`. |

---

### 6. Tabla: `insumo`
Registra las materias primas utilizadas en cocina o almacén.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_insumo` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del insumo. |
| `nombre_insumo` | VARCHAR(120) | NO | UK | - | Nombre del ingrediente o materia prima. |
| `unidad_medida` | VARCHAR(20) | NO | - | - | Unidad métrica (`kg`, `g`, `ml`, `l`, `unidad`). |
| `stock_actual` | DECIMAL(12, 3) | NO | - | 0.000 | Cantidad física disponible en bodega. |
| `stock_minimo` | DECIMAL(12, 3) | NO | - | 1.000 | Nivel crítico que dispara alerta de reabastecimiento. |
| `costo_unitario_promedio`| DECIMAL(12, 2) | NO | - | 0.00 | Costo promedio de adquisición por unidad de medida. |

---

### 7. Tabla: `producto_insumo` (Receta)
Tabla asociativa que define la ficha técnica y composición de cada producto.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_producto_insumo` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único de la regla de receta. |
| `id_producto` | INT UNSIGNED | NO | FK | - | Referencia al producto preparado. |
| `id_insumo` | INT UNSIGNED | NO | FK | - | Referencia al insumo requerido. |
| `cantidad_requerida` | DECIMAL(12, 3) | NO | - | - | Cantidad exacta consumida por unidad de producto. |

---

### 8. Tabla: `proveedor`
Catálogo de distribuidores y empresas suministradoras de materias primas.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_proveedor` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del proveedor. |
| `nit` | VARCHAR(30) | NO | UK | - | Número de Identificación Tributaria con dígito. |
| `razon_social` | VARCHAR(150) | NO | - | - | Nombre comercial o razón social legal. |
| `contacto` | VARCHAR(100) | SÍ | - | NULL | Nombre de la persona o asesor de ventas. |
| `telefono` | VARCHAR(30) | NO | - | - | Línea telefónica directa o WhatsApp. |
| `correo` | VARCHAR(150) | SÍ | - | NULL | Correo de contacto comercial. |
| `direccion` | VARCHAR(200) | SÍ | - | NULL | Ubicación física o sede del proveedor. |
| `estado` | ENUM('activo', 'inactivo') | NO | - | 'activo' | Estado comercial del proveedor. |

---

### 9. Tabla: `compra`
Cabecera de facturas de adquisición de insumos para bodega.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_compra` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único de la transacción de compra. |
| `numero_factura_proveedor`| VARCHAR(50) | NO | - | - | Folio o número fiscal de la factura física. |
| `fecha_compra` | DATETIME | NO | - | CURRENT_TIMESTAMP | Fecha y hora en que se ingresó la compra. |
| `total_compra` | DECIMAL(12, 2) | NO | - | 0.00 | Importe total liquidado de la factura. |
| `id_proveedor` | INT UNSIGNED | NO | FK | - | Referencia a `proveedor(id_proveedor)`. |
| `id_empleado` | INT UNSIGNED | NO | FK | - | Referencia al empleado receptor en bodega. |

---

### 10. Tabla: `detalle_compra`
Líneas de insumos adquiridos en una factura de compra.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_detalle_compra` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del renglón de compra. |
| `id_compra` | INT UNSIGNED | NO | FK | - | Referencia a la compra cabecera. |
| `id_insumo` | INT UNSIGNED | NO | FK | - | Referencia al insumo abastecido. |
| `cantidad_comprada`| DECIMAL(12, 3) | NO | - | - | Cantidad neta que ingresa a inventario. |
| `precio_unitario` | DECIMAL(12, 2) | NO | - | - | Costo pactado por unidad adquirida. |
| `subtotal` | DECIMAL(12, 2) | NO | - | - | Resultado de `cantidad * precio_unitario`. |

---

### 11. Tabla: `pedido`
Registra la orden activa o comanda de consumo asociada a una mesa.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_pedido` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador numérico del pedido. |
| `codigo_pedido` | VARCHAR(20) | NO | UK | - | Código visible de comanda (ej. "ORD-20261102-01"). |
| `fecha_hora_apertura`| DATETIME | NO | - | CURRENT_TIMESTAMP | Momento exacto en que se abrió la mesa. |
| `fecha_hora_cierre` | DATETIME | SÍ | - | NULL | Momento en que se pagó o canceló el pedido. |
| `estado` | ENUM('abierto', 'en_cuenta', 'pagado', 'cancelado') | NO | - | 'abierto' | Ciclo de vida operativo de la orden. |
| `subtotal` | DECIMAL(12, 2) | NO | - | 0.00 | Sumatoria de los detalles de pedido. |
| `total` | DECIMAL(12, 2) | NO | - | 0.00 | Total proyectado con impuestos incluidos. |
| `id_mesa` | INT UNSIGNED | NO | FK | - | Referencia a `mesa(id_mesa)`. |
| `id_mesero` | INT UNSIGNED | NO | FK | - | Referencia a `empleado(id_empleado)`. |

---

### 12. Tabla: `detalle_pedido`
Renglones individuales de productos solicitados en una orden.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_detalle` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único del ítem ordenado. |
| `id_pedido` | INT UNSIGNED | NO | FK | - | Referencia al pedido contenedor. |
| `id_producto` | INT UNSIGNED | NO | FK | - | Referencia al producto del menú. |
| `cantidad` | INT UNSIGNED | NO | - | 1 | Cantidad de porciones solicitadas. |
| `precio_unitario` | DECIMAL(12, 2) | NO | - | - | Precio histórico capturado en el momento de pedir. |
| `subtotal` | DECIMAL(12, 2) | NO | - | - | Cálculo de `cantidad * precio_unitario`. |
| `observaciones` | VARCHAR(255) | SÍ | - | NULL | Notas especiales de cocina ("sin cebolla", "término medio"). |
| `estado` | ENUM('solicitado', 'en_preparacion', 'servido', 'cancelado') | NO | - | 'solicitado' | Estado del plato en cocina/servicio (permite cancelaciones parciales). |

---

### 13. Tabla: `pago`
Almacena la liquidación financiera y fiscal que cancela una comanda.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_pago` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador único de la transacción de pago. |
| `numero_comprobante` | VARCHAR(50) | NO | UK | - | Consecutivo fiscal de factura o recibo POS. |
| `tipo_comprobante` | ENUM('ticket_pos', 'factura_electronica') | NO | - | 'ticket_pos' | Tipo de documento emitido. |
| `metodo_pago` | ENUM('efectivo', 'tarjeta_debito', 'tarjeta_credito', 'transferencia_qr', 'mixto') | NO | - | 'efectivo' | Medio de cancelación del valor. |
| `subtotal` | DECIMAL(12, 2) | NO | - | - | Base imponible sin impuestos. |
| `impoconsumo` | DECIMAL(12, 2) | NO | - | 0.00 | Impuesto al consumo del 8% liquidado. |
| `propina` | DECIMAL(12, 2) | NO | - | 0.00 | Propina voluntaria cancelada (10% sugerido). |
| `total_pagado` | DECIMAL(12, 2) | NO | - | - | Total final desembolsado por el cliente. |
| `monto_efectivo` | DECIMAL(12, 2) | NO | - | 0.00 | Porción pagada en efectivo (para cuadre y arqueo exacto). |
| `monto_electronico` | DECIMAL(12, 2) | NO | - | 0.00 | Porción pagada por tarjeta o QR (para cuadre de datáfono). |
| `fecha_pago` | DATETIME | NO | - | CURRENT_TIMESTAMP | Fecha y hora exacta de la transacción. |
| `id_pedido` | INT UNSIGNED | NO | FK, UK | - | Referencia al pedido saldado (relación 1:1). |
| `id_cajero` | INT UNSIGNED | NO | FK | - | Empleado responsable del cobro en caja. |
| `cliente_documento` | VARCHAR(30) | SÍ | - | NULL | Documento fiscal del cliente (NIT/Cédula) para factura. |
| `cliente_nombre` | VARCHAR(150) | SÍ | - | NULL | Razón social o nombre del comensal facturado. |

---

### 14. Tabla: `prediccion_ia`
Almacena los pronósticos de consumo y compras generados por el algoritmo de IA.

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id_prediccion` | INT UNSIGNED AUTO_INCREMENT | NO | PK | - | Identificador del registro de pronóstico. |
| `id_insumo` | INT UNSIGNED | NO | FK | - | Materia prima evaluada por el modelo. |
| `fecha_generacion` | DATETIME | NO | - | CURRENT_TIMESTAMP | Fecha en que el algoritmo ejecutó el análisis. |
| `horizonte_dias` | INT | NO | - | 7 | Días proyectados a futuro (7, 15, 30). |
| `consumo_estimado` | DECIMAL(12, 3) | NO | - | - | Cantidad proyectada que se gastará según demanda. |
| `stock_recomendado` | DECIMAL(12, 3) | NO | - | - | Cantidad sugerida a comprar para evitar quiebre. |
| `nivel_riesgo` | ENUM('bajo', 'medio', 'critico') | NO | - | 'bajo' | Nivel de urgencia de adquisición. |
| `estado` | ENUM('pendiente', 'aplicada', 'descartada') | NO | - | 'pendiente' | Estado de gestión de la recomendación. |
| `observacion` | TEXT | SÍ | - | NULL | Explicación del modelo analítico. |

---

### 15. Tabla: `password_reset_tokens`
Almacena los tokens temporales criptográficos emitidos para el restablecimiento de contraseñas olvidadas (Soporte RF-003 / CU-03).

| Columna | Tipo de Dato | Nulo | Clave | Valor por Defecto | Descripción |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `correo` | VARCHAR(150) | NO | PK, FK | - | Correo del empleado solicitante (referencia a `empleado.correo`). |
| `token` | VARCHAR(255) | NO | - | - | Token hash unívoco con vigencia temporal de 15 minutos. |
| `created_at` | TIMESTAMP | NO | - | CURRENT_TIMESTAMP | Momento exacto de emisión para validar vencimiento. |
