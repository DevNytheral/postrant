---
id: DOC-031
titulo: "Modelo Lógico Relacional y Proceso de Normalización (1FN, 2FN, 3FN)"
version: 2.0.0
fecha: 2026-11-02
tags: [base-de-datos, 3fn, normalizacion, relacional, logico]
---

# Modelo Lógico Relacional y Demostración de Normalización (3FN)

El diseño del modelo de datos de **PostRant** ha sido estructurado y auditado rigurosamente para alcanzar la **Tercera Forma Normal (3FN)**, eliminando anomalías de inserción, modificación y borrado.

---

## 1. Esquema Relacional Formal

A continuación se presenta la notación estándar del modelo lógico relacional:

- **`ROL`** (**`id_rol`**, nombre_rol, descripcion)
- **`USUARIO`** (**`id_usuario`**, nombres, apellidos, *num_identificacion*, telefono, *correo*, *nombre_usuario*, password_hash, estado, fecha_ingreso, *`id_rol`*) *(representa al empleado/usuario del sistema; en BD física tabla `empleado`)*
- **`MESA`** (**`id_mesa`**, *numero_mesa*, capacidad, ubicacion, estado)
- **`CATEGORIA`** (**`id_categoria`**, *nombre_categoria*, descripcion, activa)
- **`PRODUCTO`** (**`id_producto`**, nombre_producto, descripcion, precio, disponible, *`id_categoria`*)
- **`INSUMO`** (**`id_insumo`**, *nombre_insumo*, unidad_medida, stock_actual, stock_minimo, costo_unitario_promedio)
- **`PRODUCTO_INSUMO`** (**`id_producto_insumo`**, *`id_producto`*, *`id_insumo`*, cantidad_requerida)
- **`PROVEEDOR`** (**`id_proveedor`**, *nit*, razon_social, contacto, telefono, correo, direccion, estado)
- **`COMPRA`** (**`id_compra`**, numero_factura_proveedor, fecha_compra, total_compra, *`id_proveedor`*, *`id_usuario`* [id_empleado])
- **`DETALLE_COMPRA`** (**`id_detalle_compra`**, *`id_compra`*, *`id_insumo`*, cantidad_comprada, precio_unitario, subtotal)
- **`PEDIDO`** (**`id_pedido`**, *codigo_pedido*, fecha_hora_apertura, fecha_hora_cierre, estado, subtotal, total, *`id_mesa`*, *`id_usuario`* [id_mesero])
- **`DETALLE_PEDIDO`** (**`id_detalle`**, *`id_pedido`*, *`id_producto`*, cantidad, precio_unitario, subtotal, observaciones, estado)
- **`PAGO`** (**`id_pago`**, *numero_comprobante*, tipo_comprobante, metodo_pago, subtotal, impoconsumo, propina, total_pagado, monto_efectivo, monto_electronico, fecha_pago, *`id_pedido`*, *`id_usuario`* [id_cajero], cliente_documento, cliente_nombre)
- **`PREDICCION_IA`** (**`id_prediccion`**, *`id_insumo`*, fecha_generacion, horizonte_dias, consumo_estimado, stock_recomendado, nivel_riesgo, estado, observacion)

*Convenciones: **Negrita** = Clave Primaria (PK); Cursiva = Clave Única (UK); `id_fk` = Clave Foránea (FK).*

---

## 2. Demostración del Proceso de Normalización

### 2.1 Primera Forma Normal (1FN)
Una relación está en 1FN si y solo si todos los atributos son atómicos (indivisibles) y no existen grupos repetitivos ni atributos multivaluados:
- **Cumplimiento en PostRant**:
  - En lugar de almacenar múltiples platos o productos en una sola columna dentro de `PEDIDO`, se desacopló la entidad débil asociativa `DETALLE_PEDIDO`.
  - En lugar de guardar los ingredientes de un plato en una lista separada por comas, se creó la entidad intermedia asociativa `PRODUCTO_INSUMO`.
  - En compras, se eliminaron los registros con múltiples ítems creando la entidad `DETALLE_COMPRA`.
  - Nombres y apellidos se atomizaron en atributos individuales independientes (`nombres`, `apellidos`).

### 2.2 Segunda Forma Normal (2FN)
Una relación está en 2FN si está en 1FN y ningún atributo no clave depende parcialmente de una clave primaria compuesta (dependencia funcional completa):
- **Cumplimiento en PostRant**:
  - Todas las tablas del sistema utilizan **claves subrogadas simples** (`id_tabla PK AUTO_INCREMENT / SERIAL`). Al no existir claves primarias compuestas, se erradica por definición matemática cualquier riesgo de dependencia funcional parcial.
  - En tablas asociativas como `DETALLE_PEDIDO`, `PRODUCTO_INSUMO` y `DETALLE_COMPRA`, los atributos no clave (`cantidad`, `precio_unitario`, `subtotal`, `observaciones`) dependen unívocamente del identificador simple de la tupla (`id_detalle`, `id_producto_insumo`, `id_detalle_compra`).
  - El campo `precio_unitario` en `DETALLE_PEDIDO` no depende de la entidad `PRODUCTO`, sino que representa el **precio histórico transaccional** capturado en el instante de la venta.

### 2.3 Tercera Forma Normal (3FN)
Una relación está en 3FN si está en 2FN y ningún atributo no clave depende transitivamente de otro atributo no clave (cero dependencias transitivas):
- **Correcciones y Cumplimiento en PostRant**:
  - **Categorías**: Se separó `CATEGORIA` de `PRODUCTO`. El nombre de la categoría depende exclusivamente de `id_categoria`, evitando que dependa transitivamente de `id_producto`.
  - **Normalización de Compras y Proveedores**: En el diseño preliminar del proyecto, la compra contenía directamente los datos del insumo y del proveedor en una sola fila. En este modelo se crearon tres tablas independientes: `PROVEEDOR` $
ightarrow$ `COMPRA` $
ightarrow$ `DETALLE_COMPRA`. De esta forma, el NIT y razón social dependen de `id_proveedor`, no de la compra.
  - **Totales e Impuestos Históricos**: En `PAGO`, los campos `subtotal`, `impoconsumo`, `propina` y `total_pagado` no son redundancias transitivas respecto al pedido; constituyen un registro histórico inmutable de liquidación fiscal sujeto a auditoría y políticas de descuento aplicadas en caja.
  - **Predicciones IA**: `PREDICCION_IA` guarda una instantánea calculada por el motor analítico en un instante específico (`fecha_generacion`), garantizando que no se reescriba si las ventas futuras cambian.

---

## 3. Resumen de Correcciones Frente al Documento Original

| Aspecto | Diseño Anterior (Deficiente) | Solución Reestructurada (3FN) | Beneficio Operativo |
| :--- | :--- | :--- | :--- |
| **Compras** | `COMPRA_INSUMO` mezclaba la compra con un solo insumo. | Separación en `COMPRA` y `DETALLE_COMPRA`. | Permite registrar facturas reales con decenas de insumos en un solo movimiento. |
| **Proveedores** | Inexistente. No había registro de proveedores. | Entidad `PROVEEDOR` con NIT y datos de contacto. | Trazabilidad del origen de las materias primas y gestión de cuentas por pagar. |
| **Observaciones** | `DETALLE_PEDIDO` no permitía notas. | Atributo `observaciones` agregado. | Comandas con especificaciones de cocina ("sin sal", "término medio"). |
| **Facturación** | `PAGO` no desglosaba impuestos colombianos. | Atributos `impoconsumo` (8%) y `propina` (10%). | Cumplimiento legal y fiscal colombiano sin discrepancias contables. |
| **Identificación Cliente** | No permitía registrar datos fiscales del comprador. | Campos `cliente_documento` y `cliente_nombre`. | Emisión de comprobantes válidos para comensales que solicitan NIT. |
