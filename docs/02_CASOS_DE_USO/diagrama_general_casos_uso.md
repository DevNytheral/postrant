---
id: DOC-020
titulo: "Diagrama General de Casos de Uso (UML)"
version: 2.0.0
fecha: 2026-11-02
tags: [uml, casos-de-uso, actores, alcance]
---

# Diagrama General de Casos de Uso del Sistema PostRant

A continuación se presenta el modelado de Casos de Uso global, mapeando las interacciones entre los actores del restaurante y los 14 casos de uso del sistema:

```mermaid
flowchart LR
    %% Actores
    Admin(["🧑‍💼 Administrador"])
    Mesero(["🧑‍🍳 Mesero"])
    Cajero(["🧑‍💻 Cajero"])
    MotorIA(["⚙️ Motor Analítico IA"])

    %% Subgrafo Autenticación y Seguridad
    subgraph Modulo_Seguridad ["Módulo de Seguridad y Accesos"]
        CU01(["[[CU-01_registro_empleado|CU-01: Registro y Gestión de Empleados]]"])
        CU02(["[[CU-02_autenticacion_sesion|CU-02: Autenticación y Control de Sesión]]"])
        CU03(["[[CU-03_recuperacion_contrasena|CU-03: Recuperación de Contraseña]]"])
    end

    %% Subgrafo Administración y Menú
    subgraph Modulo_Admin ["Módulo de Salón y Catálogo"]
        CU04(["[[CU-04_gestion_mesas|CU-04: Gestión de Mesas]]"])
        CU05(["[[CU-05_gestion_menu_productos|CU-05: Gestión de Menú y Productos]]"])
        CU06(["[[CU-06_gestion_insumos_recetas|CU-06: Gestión de Insumos y Recetas]]"])
        CU07(["[[CU-07_gestion_proveedores_compras|CU-07: Gestión de Proveedores y Compras]]"])
    end

    %% Subgrafo Operaciones de Salón
    subgraph Modulo_POS ["Módulo de Pedidos y POS"]
        CU08(["[[CU-08_toma_pedidos|CU-08: Toma y Gestión de Pedidos]]"])
        CU09(["[[CU-09_monitoreo_mesas_pedidos|CU-09: Monitoreo de Mesas y Pedidos]]"])
    end

    %% Subgrafo Caja y Facturación
    subgraph Modulo_Caja ["Módulo de Caja y Facturación"]
        CU10(["[[CU-10_facturacion_pagos|CU-10: Facturación y Liquidación de Pagos]]"])
        CU11(["[[CU-11_historial_pagos_arqueo|CU-11: Arqueo de Caja e Historial]]"])
    end

    %% Subgrafo Analítica e Inteligencia
    subgraph Modulo_BI ["Módulo de Reportes e IA"]
        CU12(["[[CU-12_generacion_reportes|CU-12: Generación de Reportes]]"])
        CU13(["[[CU-13_exportacion_reportes|CU-13: Exportación de Reportes]]"])
        CU14(["[[CU-14_prediccion_stock_ia|CU-14: Predicción de Stock con IA]]"])
    end

    %% Relaciones Administrador
    Admin --> CU01
    Admin --> CU04
    Admin --> CU05
    Admin --> CU06
    Admin --> CU07
    Admin --> CU09
    Admin --> CU11
    Admin --> CU12
    Admin --> CU13
    Admin --> CU14

    %% Relaciones Mesero
    Mesero --> CU08
    Mesero --> CU09

    %% Relaciones Cajero
    Cajero --> CU10
    Cajero --> CU11
    Cajero --> CU09

    %% Acceso común a Seguridad
    Admin --> CU02
    Mesero --> CU02
    Cajero --> CU02

    Admin --> CU03
    Mesero --> CU03
    Cajero --> CU03

    %% Relaciones Internas (Includes / Extends)
    CU08 -.->|<<include>>| CU06
    CU10 -.->|<<include>>| CU08
    CU13 -.->|<<extend>>| CU12
    MotorIA --> CU14
```

---


---

## 2. Diagramas de Casos de Uso por Módulos del Sistema

Para el expediente técnico y evaluación modular (SENA ADSO), a continuación se presentan los diagramas de casos de uso segmentados por límites de subsistema:

### 2.1 Módulo: Autenticación y Seguridad
Involucra a todos los empleados del sistema para el acceso seguro y restablecimiento de credenciales:

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    Mesero(["🧑‍🍳 Mesero"])
    Cajero(["🧑‍💻 Cajero"])

    subgraph Sub_Autenticacion ["Subsistema: Autenticación y Seguridad"]
        CU01(["(CU-01: Registro de Empleados)"])
        CU02(["(CU-02: Autenticación y Control de Sesión)"])
        CU03(["(CU-03: Recuperación de Contraseña)"])
    end

    Admin --> CU01
    Admin --> CU02
    Mesero --> CU02
    Cajero --> CU02
    Admin --> CU03
    Mesero --> CU03
    Cajero --> CU03
```

---

### 2.2 Módulo: Administración de Salón y Catálogo de Menú
Control exclusivo del Administrador sobre la infraestructura física y los precios de venta:

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])

    subgraph Sub_Admin ["Subsistema: Administración y Salón"]
        CU04(["(CU-04: Gestión de Mesas y Salón)"])
        CU05(["(CU-05: Gestión de Menú y Productos)"])
    end

    Admin --> CU04
    Admin --> CU05
```

---

### 2.3 Módulo: Insumos, Recetas y Abastecimiento (Compras)
Control de materias primas, fichas técnicas y órdenes de compra a proveedores:

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])

    subgraph Sub_Inventario ["Subsistema: Abastecimiento e Inventario"]
        CU06(["(CU-06: Gestión de Insumos y Recetas)"])
        CU07(["(CU-07: Gestión de Proveedores y Compras)"])
        CU07 -.->|&laquo;include&raquo;| CU06
    end

    Admin --> CU06
    Admin --> CU07
```

---

### 2.4 Módulo: Operación de Salón y Pedidos (POS)
Gestión de comandas en mesas por parte del Mesero y supervisión visual:

```mermaid
flowchart LR
    Mesero(["🧑‍🍳 Mesero"])
    Admin(["🧑‍💼 Administrador"])

    subgraph Sub_Pedidos ["Subsistema: Salón y Comandas"]
        CU08(["(CU-08: Toma y Gestión de Pedidos)"])
        CU09(["(CU-09: Monitoreo en Vivo de Mesas)"])
        CU06Receta(["(Deducción de Insumos por Receta)"])
        CU08 -.->|&laquo;include&raquo;| CU06Receta
    end

    Mesero --> CU08
    Mesero --> CU09
    Admin --> CU09
```

---

### 2.5 Módulo: Caja y Facturación
Liquidación contable de órdenes, cálculo de impuestos colombianos (8%) y arqueo de turnos:

```mermaid
flowchart LR
    Cajero(["🧑‍💻 Cajero"])
    Admin(["🧑‍💼 Administrador"])

    subgraph Sub_Caja ["Subsistema: Facturación y Caja"]
        CU10(["(CU-10: Facturación y Liquidación de Pagos)"])
        CU11(["(CU-11: Arqueo de Caja e Historial)"])
        CU08Cierre(["(Cierre de Pedido y Liberar Mesa)"])
        CU10 -.->|&laquo;include&raquo;| CU08Cierre
    end

    Cajero --> CU10
    Cajero --> CU11
    Admin --> CU11
```

---

### 2.6 Módulo: Analítica, Reportes e Inteligencia Artificial
Generación de métricas de ventas y motor predictivo de compras futuras:

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    MotorIA(["⚙️ Motor Analítico IA"])

    subgraph Sub_BI ["Subsistema: Analítica y Predictivo"]
        CU12(["(CU-12: Generación de Reportes Financieros)"])
        CU13(["(CU-13: Exportación de Reportes a PDF/CSV)"])
        CU14(["(CU-14: Predicción de Consumo y Stock)"])
        CU13 -.->|&laquo;extend&raquo;| CU12
    end

    Admin --> CU12
    Admin --> CU13
    Admin --> CU14
    MotorIA --> CU14
```

---

## 3. Índice de Fichas de Especificación

1. [[CU-01_registro_empleado|CU-01: Registro y Gestión de Empleados]]
2. [[CU-02_autenticacion_sesion|CU-02: Autenticación y Control de Sesión]]
3. [[CU-03_recuperacion_contrasena|CU-03: Recuperación de Contraseña]]
4. [[CU-04_gestion_mesas|CU-04: Gestión de Mesas]]
5. [[CU-05_gestion_menu_productos|CU-05: Gestión de Menú y Productos]]
6. [[CU-06_gestion_insumos_recetas|CU-06: Gestión de Insumos y Recetas]]
7. [[CU-07_gestion_proveedores_compras|CU-07: Gestión de Proveedores y Compras]]
8. [[CU-08_toma_pedidos|CU-08: Toma y Gestión de Pedidos]]
9. [[CU-09_monitoreo_mesas_pedidos|CU-09: Monitoreo de Mesas y Pedidos]]
10. [[CU-10_facturacion_pagos|CU-10: Facturación y Liquidación de Pagos]]
11. [[CU-11_historial_pagos_arqueo|CU-11: Arqueo de Caja e Historial de Transacciones]]
12. [[CU-12_generacion_reportes|CU-12: Generación de Reportes Operativos y Financieros]]
13. [[CU-13_exportacion_reportes|CU-13: Exportación y Descarga de Reportes]]
14. [[CU-14_prediccion_stock_ia|CU-14: Predicción de Consumo y Sugerencia de Stock (IA)]]
