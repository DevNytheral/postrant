---
id: DOC-030
titulo: "Modelo Conceptual - Diagrama Entidad-Relación (DER)"
version: 2.0.0
fecha: 2026-11-02
tags: [base-de-datos, der, mermaid, conceptual]
---

# Modelo Conceptual: Diagrama Entidad-Relación (DER)

A continuación se presenta el Diagrama Entidad-Relación de **PostRant**, normalizado en Tercera Forma Normal (3FN), conteniendo las 14 entidades del sistema y sus relaciones cardinales:

```mermaid
erDiagram
    ROL ||--o{ EMPLEADO : "clasifica (1:N)"
    EMPLEADO ||--o{ PEDIDO : "atiende como mesero (1:N)"
    EMPLEADO ||--o{ PAGO : "liquida como cajero (1:N)"
    EMPLEADO ||--o{ COMPRA : "recibe compra (1:N)"
    EMPLEADO ||--o{ PASSWORD_RESET_TOKENS : "solicita recuperacion (1:N)"

    MESA ||--o{ PEDIDO : "aloja a lo largo del tiempo (1:N)"

    CATEGORIA ||--o{ PRODUCTO : "agrupa (1:N)"
    PRODUCTO ||--o{ DETALLE_PEDIDO : "se vende en (1:N)"
    PEDIDO ||--|{ DETALLE_PEDIDO : "contiene (1:N)"

    PEDIDO ||--|| PAGO : "se liquida con (1:1)"

    PRODUCTO ||--o{ PRODUCTO_INSUMO : "receta (1:N)"
    INSUMO ||--o{ PRODUCTO_INSUMO : "es ingrediente de (1:N)"

    PROVEEDOR ||--o{ COMPRA : "abastece (1:N)"
    COMPRA ||--|{ DETALLE_COMPRA : "desglosa (1:N)"
    INSUMO ||--o{ DETALLE_COMPRA : "se abastece mediante (1:N)"

    INSUMO ||--o{ PREDICCION_IA : "recibe pronostico (1:N)"

    ROL {
        int id_rol PK
        string nombre_rol
        string descripcion
    }

    EMPLEADO {
        int id_empleado PK
        string nombres
        string apellidos
        string num_identificacion UK
        string telefono
        string correo UK
        string nombre_usuario UK
        string password_hash
        string estado
        date fecha_ingreso
        int id_rol FK
    }

    MESA {
        int id_mesa PK
        string numero_mesa UK
        int capacidad
        string ubicacion
        string estado
    }

    CATEGORIA {
        int id_categoria PK
        string nombre_categoria UK
        string descripcion
        boolean activa
    }

    PRODUCTO {
        int id_producto PK
        string nombre_producto
        string descripcion
        decimal precio
        boolean disponible
        int id_categoria FK
    }

    INSUMO {
        int id_insumo PK
        string nombre_insumo UK
        string unidad_medida
        decimal stock_actual
        decimal stock_minimo
        decimal costo_unitario_promedio
    }

    PRODUCTO_INSUMO {
        int id_producto_insumo PK
        int id_producto FK
        int id_insumo FK
        decimal cantidad_requerida
    }

    PROVEEDOR {
        int id_proveedor PK
        string nit UK
        string razon_social
        string contacto
        string telefono
        string correo
        string direccion
        string estado
    }

    COMPRA {
        int id_compra PK
        string numero_factura_proveedor
        datetime fecha_compra
        decimal total_compra
        int id_proveedor FK
        int id_empleado FK
    }

    DETALLE_COMPRA {
        int id_detalle_compra PK
        int id_compra FK
        int id_insumo FK
        decimal cantidad_comprada
        decimal precio_unitario
        decimal subtotal
    }

    PEDIDO {
        int id_pedido PK
        string codigo_pedido UK
        datetime fecha_hora_apertura
        datetime fecha_hora_cierre
        string estado
        decimal subtotal
        decimal total
        int id_mesa FK
        int id_mesero FK
    }

    DETALLE_PEDIDO {
        int id_detalle PK
        int id_pedido FK
        int id_producto FK
        int cantidad
        decimal precio_unitario
        decimal subtotal
        string observaciones
        string estado
    }

    PAGO {
        int id_pago PK
        string numero_comprobante UK
        string tipo_comprobante
        string metodo_pago
        decimal subtotal
        decimal impoconsumo
        decimal propina
        decimal total_pagado
        decimal monto_efectivo
        decimal monto_electronico
        datetime fecha_pago
        int id_pedido FK
        int id_cajero FK
        string cliente_documento
        string cliente_nombre
    }

    
    PASSWORD_RESET_TOKENS {
        string correo PK, FK
        string token
        datetime created_at
    }

    PREDICCION_IA {
        int id_prediccion PK
        int id_insumo FK
        datetime fecha_generacion
        int horizonte_dias
        decimal consumo_estimado
        decimal stock_recomendado
        string nivel_riesgo
        string estado
        string observacion
    }
```
