---
id: DOC-001
titulo: "Visión y Alcance del Sistema PostRant"
version: 2.0.0
fecha: 2026-11-02
tags: [vision, alcance, objetivos, negocio]
---

# 1. Visión y Alcance del Producto: PostRant

## 1.1 Declaración de la Visión
Para restaurantes gastronómicos medianos y en crecimiento que buscan optimizar sus tiempos de atención, controlar con exactitud sus costos de materias primas y evitar quiebres de stock, **PostRant** es un sistema integral de Punto de Venta (POS) y Administración Operativa. A diferencia de las libretas de comandas manuales o sistemas POS genéricos desconectados del inventario, **PostRant** integra en una única solución la toma de pedidos en mesas, la liquidación en caja con cumplimiento fiscal colombiano (Impoconsumo/Facturación), la explosión de recetas contra el stock real y un módulo analítico de inteligencia artificial para la predicción de compras.

---

## 1.2 Justificación del Proyecto
Tradicionalmente, los restaurantes enfrentan tres cuellos de botella operativos:
1. **Pérdida de trazabilidad en pedidos**: Modificaciones verbales que generan errores de cocina, demoras en el servicio y discrepancias al momento del cobro.
2. **Descontrol en mermas e insumos**: Desconocimiento del costo real por plato e imposibilidad de conciliar lo vendido con el consumo real de ingredientes en bodega.
3. **Compras reactivas**: Compras de emergencia a sobreprecio por falta de previsión de la demanda según días de la semana y horas pico.

**PostRant** aborda estos problemas mediante una arquitectura cliente-servidor transaccional y normalizada, garantizando integridad referencial, cálculo automático de inventario por receta y auditoría total de operaciones por empleado.

---

## 1.3 Objetivos del Sistema

### 1.3.1 Objetivos Generales
Desarrollar e implementar un sistema web y cliente ligero para la gestión integral de operaciones de restaurantes que centralice autenticación, asignación de mesas, comandas, facturación y abastecimiento con predicción automatizada.

### 1.3.2 Objetivos Específicos
- **Control Operativo**: Reducir el tiempo promedio de toma y facturación de pedidos a menos de 2 minutos por mesa.
- **Seguridad y Auditoría**: Implementar control de acceso basado en roles (RBAC) con contraseñas cifradas y registros inalterables de auditoría.
- **Inventario Automatizado**: Descontar en tiempo real los insumos de cada producto vendido según su ficha técnica (receta) e incrementar stock al ingresar compras de proveedores.
- **Analítica Predictiva**: Entrenar y disponer de un algoritmo de predicción que proyecte el consumo de materias primas con un horizonte de 7 a 30 días con un margen de error menor al 10%.

---

## 1.4 Alcance del Sistema

### 1.4.1 Funcionalidades Incluidas (In-Scope)
- **Módulo de Autenticación y Seguridad**: Registro de empleados, inicio de sesión seguro, control de sesiones y recuperación de clave mediante token.
- **Módulo de Administración de Salón**: Configuración física de mesas (número, capacidad, ubicación) y monitoreo de estados en tiempo real (disponible, ocupada, reservada, mantenimiento).
- **Módulo de Menú y Catálogo**: Gestión de categorías de productos, precios de venta, estado de disponibilidad y vinculación con recetas.
- **Módulo de Pedidos (Comandas)**: Apertura de pedido por mesa asociada a un mesero, adición de ítems con notas personalizadas ("sin cebolla"), control de subtotales y cancelación controlada.
- **Módulo de Caja y Facturación**: Liquidación de cuentas, desglose legal de Impoconsumo (8%), propina voluntaria sugerida (10%), soporte para múltiples métodos de pago (efectivo, tarjeta débito/crédito, transferencia digital) y generación de comprobante.
- **Módulo de Proveedores y Abastecimiento**: Catálogo de proveedores y registro de facturas de compra con detalle de insumos para ingreso automático a bodega.
- **Módulo de Reportes**: Estadísticas de ventas por rango de fechas, productos más vendidos, rendimiento por mesero y exportación en formatos PDF y Excel/CSV.
- **Módulo de Inteligencia Artificial**: Generación de recomendaciones de compra basadas en demanda histórica.

### 1.4.2 Límites del Sistema (Out-of-Scope)
- No incluye procesamiento directo de pasarela de pagos con datáfono físico integrado (el cajero digita la confirmación de la transacción bancaria).
- No incluye módulo de pedidos a domicilio externos (Delivery apps como Rappi o UberEats).
- No incluye facturación electrónica ante la DIAN ni integración con proveedores tecnológicos de facturación electrónica (el sistema emite exclusivamente comprobantes/tickets POS de venta interna).
- No incluye nómina prestacional ni liquidación contable tributaria avanzada (se enfoca en la operación POS e inventario).
