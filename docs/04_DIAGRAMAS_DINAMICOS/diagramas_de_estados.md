---
id: DOC-042
titulo: "Diagramas de Estados del Sistema PostRant (UML)"
version: 2.0.0
fecha: 2026-11-02
tags: [uml, estados, ciclo-de-vida, mermaid, maquinas-estados]
---

# Diagramas de Estados del Sistema PostRant

A continuación se modelan los ciclos de vida y las transiciones de estado para las entidades dinámicas clave del restaurante:

---

## 1. Ciclo de Vida de la Entidad `MESA`

```mermaid
stateDiagram-v2
    [*] --> disponible : Creación de mesa física

    disponible --> ocupada : Mesero abre pedido (CU-08)
    disponible --> reservada : Cliente solicita reserva previa
    disponible --> mantenimiento : Daño o reparación física

    reservada --> ocupada : Comensales llegan y se abre pedido
    reservada --> disponible : Cancelación de reserva / Expiración

    ocupada --> en_cuenta : Mesero solicita pre-cuenta para cobro
    en_cuenta --> ocupada : Cliente solicita productos adicionales
    en_cuenta --> disponible : Cajero registra pago total (CU-10)

    ocupada --> disponible : Administrador anula pedido sin consumos

    mantenimiento --> disponible : Finaliza reparación y limpieza
```

---

## 2. Ciclo de Vida de la Entidad `PEDIDO`

```mermaid
stateDiagram-v2
    [*] --> abierto : Mesero inicializa comanda en mesa disponible

    abierto --> abierto : Adición de productos / Notas especiales
    abierto --> en_cuenta : Se solicita cierre para liquidación en caja

    en_cuenta --> abierto : El cliente pide un producto adicional
    en_cuenta --> pagado : Cajero registra transacción exitosa (CU-10)

    abierto --> cancelado : Cancelación autorizada por Administrador (revierte stock)
    en_cuenta --> cancelado : Cancelación justificada por fuerza mayor

    pagado --> [*] : Cierre contable definitivo e inmutable
    cancelado --> [*] : Archivo para auditoría interna
```

---

## 3. Ciclo de Vida del Stock de la Entidad `INSUMO`

```mermaid
stateDiagram-v2
    [*] --> StockNormal : Ingreso de compra inicial a bodega

    StockNormal --> StockNormal : Compras adicionales (+ stock)
    StockNormal --> BajoStockMinimo : Deducción por ventas (stock <= stock_minimo)

    BajoStockMinimo --> StockNormal : Compra de abastecimiento recibida (CU-07)
    BajoStockMinimo --> Desabastecido : Deducción por ventas continuas (stock = 0)

    Desabastecido --> StockNormal : Compra masiva recibida
    Desabastecido --> BajoStockMinimo : Compra parcial recibida

    note right of BajoStockMinimo
        El sistema emite alerta visual
        al Administrador y al módulo de IA.
    end note

    note right of Desabastecido
        El sistema inhabilita automáticamente
        los productos del menú que usan este insumo.
    end note
```
