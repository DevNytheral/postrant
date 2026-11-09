---
id: DOC-060
titulo: "Matriz de Trazabilidad Integral del Sistema PostRant"
version: 2.1.0
fecha: 2026-11-02
tags: [trazabilidad, auditoria, ingenieria-software, rtm]
---

# Matriz de Trazabilidad de Requisitos (RTM)

La siguiente matriz constituye la **evidencia de consistencia y coherencia total** del sistema **PostRant**, demostrando la correspondencia 1 a 1 entre los Requisitos de Negocio, el Modelado Funcional UML (Casos de Uso, Actividades y Secuencia), la Base de Datos Relacional y los Contratos de Integración de Software:

| ID Requisito | Nombre del Módulo / Requisito | Actor | Caso de Uso | Diagrama Actividad | Diagrama Secuencia | Tablas Afectadas (3FN) | Endpoint API REST | Estado |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **[[RF_requerimientos_funcionales#RF-001|RF-001]]** | Registro y Gestión de Empleados | Administrador | [[CU-01_registro_empleado|CU-01]] | [[diagramas_de_actividades#ACT-01|ACT-01]] | [[diagramas_de_secuencia#SEC-01|SEC-01]] | `empleado`, `rol` | `POST /api/v1/empleados` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-002|RF-002]]** | Autenticación y Control de Sesión | Empleado | [[CU-02_autenticacion_sesion|CU-02]] | [[diagramas_de_actividades#ACT-02|ACT-02]] | [[diagramas_de_secuencia#SEC-02|SEC-02]] | `empleado`, `rol` | `POST /api/v1/auth/login` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-003|RF-003]]** | Recuperación Segura de Contraseña | Empleado | [[CU-03_recuperacion_contrasena|CU-03]] | [[diagramas_de_actividades#ACT-03|ACT-03]] | [[diagramas_de_secuencia#SEC-03|SEC-03]] | `empleado` | `POST /api/v1/auth/forgot-password` | Pospuesto |
| **[[RF_requerimientos_funcionales#RF-004|RF-004]]** | Gestión de Mesas y Salón | Administrador | [[CU-04_gestion_mesas|CU-04]] | [[diagramas_de_actividades#ACT-04|ACT-04]] | [[diagramas_de_secuencia#SEC-04|SEC-04]] | `mesa` | `POST /api/v1/mesas` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-005|RF-005]]** | Gestión de Menú y Productos | Administrador | [[CU-05_gestion_menu_productos|CU-05]] | [[diagramas_de_actividades#ACT-05|ACT-05]] | [[diagramas_de_secuencia#SEC-05|SEC-05]] | `categoria`, `producto` | `POST /api/v1/productos` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-006|RF-006]]** | Gestión de Insumos y Recetas | Administrador | [[CU-06_gestion_insumos_recetas|CU-06]] | [[diagramas_de_actividades#ACT-06|ACT-06]] | [[diagramas_de_secuencia#SEC-06|SEC-06]] | `insumo`, `producto_insumo` | `POST /api/v1/producto-insumos` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-007|RF-007]]** | Gestión de Proveedores y Compras | Administrador | [[CU-07_gestion_proveedores_compras|CU-07]] | [[diagramas_de_actividades#ACT-07|ACT-07]] | [[diagramas_de_secuencia#SEC-07|SEC-07]] | `proveedor`, `compra`, `detalle_compra`, `insumo` | `POST /api/v1/compras` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-008|RF-008]]** | Toma y Gestión de Pedidos | Mesero | [[CU-08_toma_pedidos|CU-08]] | [[diagramas_de_actividades#ACT-08|ACT-08]] | [[diagramas_de_secuencia#SEC-08|SEC-08]] | `pedidos`, `detalle_pedidos`, `mesa` | `POST /api/v1/pedidos` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-009|RF-009]]** | Monitoreo en Vivo de Mesas | Mesero / Admin | [[CU-09_monitoreo_mesas_pedidos|CU-09]] | [[diagramas_de_actividades#ACT-09|ACT-09]] | [[diagramas_de_secuencia#SEC-09|SEC-09]] | `mesa`, `pedidos` | `GET /api/v1/salon/mesas-activas` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-010|RF-010]]** | Facturación y Liquidación Pagos | Cajero | [[CU-10_facturacion_pagos|CU-10]] | [[diagramas_de_actividades#ACT-10|ACT-10]] | [[diagramas_de_secuencia#SEC-10|SEC-10]] | `pagos`, `pedidos`, `mesa` | `POST /api/v1/pagos` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-011|RF-011]]** | Arqueo de Caja e Historial | Cajero / Admin | [[CU-11_historial_pagos_arqueo|CU-11]] | [[diagramas_de_actividades#ACT-11|ACT-11]] | [[diagramas_de_secuencia#SEC-11|SEC-11]] | `pagos`, `empleado` | `GET /api/v1/pagos` | **Implementado** |
| **[[RF_requerimientos_funcionales#RF-012|RF-012]]** | Generación de Reportes Financieros | Administrador | [[CU-12_generacion_reportes|CU-12]] | [[diagramas_de_actividades#ACT-12|ACT-12]] | [[diagramas_de_secuencia#SEC-12|SEC-12]] | `pedidos`, `detalle_pedidos`, `pagos` | `GET /api/v1/reportes/ventas` | Diseñado |
| **[[RF_requerimientos_funcionales#RF-013|RF-013]]** | Exportación y Descarga Reportes | Administrador | [[CU-13_exportacion_reportes|CU-13]] | [[diagramas_de_actividades#ACT-13|ACT-13]] | [[diagramas_de_secuencia#SEC-13|SEC-13]] | `pedidos`, `pagos` | `GET /api/v1/reportes/exportar` | Diseñado |
| **[[RF_requerimientos_funcionales#RF-014|RF-014]]** | Predicción de Stock con IA | Admin / Cron | [[CU-14_prediccion_stock_ia|CU-14]] | [[diagramas_de_actividades#ACT-14|ACT-14]] | [[diagramas_de_secuencia#SEC-14|SEC-14]] | `prediccion_ia`, `insumo`, `detalle_pedidos` | `POST /api/v1/predicciones-ia` | **Implementado** |

---

## 🔍 Conclusiones de Auditoría de Coherencia

1. **Cero Requisitos Huérfanos**: Todos los 14 requerimientos funcionales (`RF-001` a `RF-014`) cuentan con caso de uso (`CU-01` a `CU-14`), diagrama de actividad (`ACT-01` a `ACT-14`), diagrama de secuencia (`SEC-01` a `SEC-14`) y ruta REST.
2. **Cero Entidades Aisladas**: Todas las 14 tablas de la base de datos normalizada participan en al menos una transacción operativa del sistema.
3. **Consistencia de Nomenclatura**: Coincidencia exacta entre el Diccionario de Datos, el DER Conceptual, los Contratos JSON de la API y el Script DDL SQL.
