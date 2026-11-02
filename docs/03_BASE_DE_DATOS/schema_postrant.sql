-- =============================================================================
-- PROYECTO: PostRant - Sistema Integral de Gestión para Restaurantes
-- INSTITUCIÓN: SENA - Centro de Diseño y Metrología (Ficha 3230985 - ADSO)
-- FECHA: 2026-11-02
-- VERSIÓN: 2.0.0 (Normalizado en 3FN)
-- =============================================================================

DROP DATABASE IF EXISTS postrant_db;
CREATE DATABASE postrant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE postrant_db;

-- -----------------------------------------------------------------------------
-- 1. TABLA: rol
-- -----------------------------------------------------------------------------
CREATE TABLE rol (
    id_rol INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 2. TABLA: empleado
-- -----------------------------------------------------------------------------
CREATE TABLE empleado (
    id_empleado INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    num_identificacion VARCHAR(20) NOT NULL UNIQUE,
    telefono VARCHAR(20) NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_ingreso DATE NOT NULL,
    id_rol INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_empleado_rol FOREIGN KEY (id_rol) REFERENCES rol(id_rol) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 3. TABLA: mesa
-- -----------------------------------------------------------------------------
CREATE TABLE mesa (
    id_mesa INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_mesa VARCHAR(10) NOT NULL UNIQUE,
    capacidad SMALLINT UNSIGNED NOT NULL DEFAULT 4,
    ubicacion VARCHAR(50) NOT NULL DEFAULT 'Salón Principal',
    estado ENUM('disponible', 'ocupada', 'reservada', 'en_cuenta', 'mantenimiento') NOT NULL DEFAULT 'disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 4. TABLA: categoria
-- -----------------------------------------------------------------------------
CREATE TABLE categoria (
    id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL,
    activa BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 5. TABLA: producto
-- -----------------------------------------------------------------------------
CREATE TABLE producto (
    id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_producto VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    precio DECIMAL(12, 2) NOT NULL,
    disponible BOOLEAN NOT NULL DEFAULT TRUE,
    id_categoria INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_producto_precio CHECK (precio >= 0),
    CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 6. TABLA: insumo
-- -----------------------------------------------------------------------------
CREATE TABLE insumo (
    id_insumo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_insumo VARCHAR(120) NOT NULL UNIQUE,
    unidad_medida VARCHAR(20) NOT NULL,
    stock_actual DECIMAL(12, 3) NOT NULL DEFAULT 0.000,
    stock_minimo DECIMAL(12, 3) NOT NULL DEFAULT 1.000,
    costo_unitario_promedio DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_insumo_stock CHECK (stock_actual >= 0)
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 7. TABLA: producto_insumo (Recetas / Ficha Técnica)
-- -----------------------------------------------------------------------------
CREATE TABLE producto_insumo (
    id_producto_insumo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_producto INT UNSIGNED NOT NULL,
    id_insumo INT UNSIGNED NOT NULL,
    cantidad_requerida DECIMAL(12, 3) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_producto_insumo UNIQUE (id_producto, id_insumo),
    CONSTRAINT chk_receta_cantidad CHECK (cantidad_requerida > 0),
    CONSTRAINT fk_pi_producto FOREIGN KEY (id_producto) REFERENCES producto(id_producto) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_pi_insumo FOREIGN KEY (id_insumo) REFERENCES insumo(id_insumo) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 8. TABLA: proveedor
-- -----------------------------------------------------------------------------
CREATE TABLE proveedor (
    id_proveedor INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nit VARCHAR(30) NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    contacto VARCHAR(100) NULL,
    telefono VARCHAR(30) NOT NULL,
    correo VARCHAR(150) NULL,
    direccion VARCHAR(200) NULL,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 9. TABLA: compra
-- -----------------------------------------------------------------------------
CREATE TABLE compra (
    id_compra INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_factura_proveedor VARCHAR(50) NOT NULL,
    fecha_compra DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_compra DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    id_proveedor INT UNSIGNED NOT NULL,
    id_empleado INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_compra_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor(id_proveedor) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_compra_empleado FOREIGN KEY (id_empleado) REFERENCES empleado(id_empleado) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 10. TABLA: detalle_compra
-- -----------------------------------------------------------------------------
CREATE TABLE detalle_compra (
    id_detalle_compra INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_compra INT UNSIGNED NOT NULL,
    id_insumo INT UNSIGNED NOT NULL,
    cantidad_comprada DECIMAL(12, 3) NOT NULL,
    precio_unitario DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    CONSTRAINT chk_dc_cantidad CHECK (cantidad_comprada > 0),
    CONSTRAINT fk_dc_compra FOREIGN KEY (id_compra) REFERENCES compra(id_compra) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_dc_insumo FOREIGN KEY (id_insumo) REFERENCES insumo(id_insumo) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 11. TABLA: pedido
-- -----------------------------------------------------------------------------
CREATE TABLE pedido (
    id_pedido INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo_pedido VARCHAR(20) NOT NULL UNIQUE,
    fecha_hora_apertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_hora_cierre DATETIME NULL,
    estado ENUM('abierto', 'en_cuenta', 'pagado', 'cancelado') NOT NULL DEFAULT 'abierto',
    subtotal DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    id_mesa INT UNSIGNED NOT NULL,
    id_mesero INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedido_mesa FOREIGN KEY (id_mesa) REFERENCES mesa(id_mesa) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pedido_mesero FOREIGN KEY (id_mesero) REFERENCES empleado(id_empleado) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 12. TABLA: detalle_pedido
-- -----------------------------------------------------------------------------
CREATE TABLE detalle_pedido (
    id_detalle INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    observaciones VARCHAR(255) NULL,
    estado ENUM('solicitado', 'en_preparacion', 'servido', 'cancelado') NOT NULL DEFAULT 'solicitado',
    CONSTRAINT chk_dp_cantidad CHECK (cantidad > 0),
    CONSTRAINT fk_dp_pedido FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_dp_producto FOREIGN KEY (id_producto) REFERENCES producto(id_producto) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 13. TABLA: pago
-- -----------------------------------------------------------------------------
CREATE TABLE pago (
    id_pago INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_comprobante VARCHAR(50) NOT NULL UNIQUE,
    tipo_comprobante ENUM('ticket_pos', 'factura_electronica') NOT NULL DEFAULT 'ticket_pos',
    metodo_pago ENUM('efectivo', 'tarjeta_debito', 'tarjeta_credito', 'transferencia_qr', 'mixto') NOT NULL DEFAULT 'efectivo',
    subtotal DECIMAL(12, 2) NOT NULL,
    impoconsumo DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    propina DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    total_pagado DECIMAL(12, 2) NOT NULL,
    monto_efectivo DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    monto_electronico DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_pedido INT UNSIGNED NOT NULL UNIQUE,
    id_cajero INT UNSIGNED NOT NULL,
    cliente_documento VARCHAR(30) NULL,
    cliente_nombre VARCHAR(150) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pago_pedido FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pago_cajero FOREIGN KEY (id_cajero) REFERENCES empleado(id_empleado) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 14. TABLA: prediccion_ia
-- -----------------------------------------------------------------------------
CREATE TABLE prediccion_ia (
    id_prediccion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_insumo INT UNSIGNED NOT NULL,
    fecha_generacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    horizonte_dias INT NOT NULL DEFAULT 7,
    consumo_estimado DECIMAL(12, 3) NOT NULL,
    stock_recomendado DECIMAL(12, 3) NOT NULL,
    nivel_riesgo ENUM('bajo', 'medio', 'critico') NOT NULL DEFAULT 'bajo',
    estado ENUM('pendiente', 'aplicada', 'descartada') NOT NULL DEFAULT 'pendiente',
    observacion TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prediccion_insumo FOREIGN KEY (id_insumo) REFERENCES insumo(id_insumo) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------

-- -----------------------------------------------------------------------------
-- 15. TABLA: password_reset_tokens (Soporte RF-003 / CU-03)
-- -----------------------------------------------------------------------------
CREATE TABLE password_reset_tokens (
    correo VARCHAR(150) NOT NULL PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pwd_correo FOREIGN KEY (correo) REFERENCES empleado(correo) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ÍNDICES DE RENDIMIENTO Y CONSULTA
-- -----------------------------------------------------------------------------
CREATE INDEX idx_empleado_correo ON empleado(correo);
CREATE INDEX idx_pedido_estado_fecha ON pedido(estado, fecha_hora_apertura);
CREATE INDEX idx_pago_fecha ON pago(fecha_pago);
CREATE INDEX idx_insumo_stock ON insumo(stock_actual, stock_minimo);
CREATE INDEX idx_prediccion_fecha ON prediccion_ia(fecha_generacion);
