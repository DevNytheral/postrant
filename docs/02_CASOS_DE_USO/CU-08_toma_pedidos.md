---
id: CU-08
titulo: "CU-08: Toma y Gestión de Pedidos (Comandas)"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-008|RF-008]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-08|ACT-08]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-08|SEC-08]]"
tablas_relacionadas: [\"pedido\", \"detalle_pedido\", \"mesa\", \"producto\", \"insumo\", \"producto_insumo\"]
actor_principal: "Mesero"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-08 – Toma y Gestión de Pedidos (Comandas)

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-08` |
| **Nombre** | Toma y Gestión de Pedidos (Comandas) |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-008|RF-008]] |
| **Actor Principal** | Mesero |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-08|SEC-08: Toma y Gestión de Pedidos (Comandas)]] |
| **Tablas Afectadas** | `pedido`, `detalle_pedido`, `mesa`, `producto`, `insumo`, `producto_insumo` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Mesero(["🧑‍🍳 Mesero"])
    subgraph Sistema ["Límite del Sistema: PostRant (POS Salón)"]
        CU08(["(CU-08: Toma y Gestión de Pedidos)"])
        CU06Receta(["(CU-06: Deducción de Insumos por Receta)"])
        CU08 -.->|&laquo;include&raquo;| CU06Receta
    end
    Mesero --> CU08
```

## 1. Precondiciones
La mesa de destino debe estar en estado `disponible` (o con pedido abierto si es una adición) y el mesero debe estar autenticado.

---

## 2. Flujo Principal (Happy Path)
1. El Mesero selecciona una mesa en el mapa de salón.
2. El sistema verifica el estado de la mesa y abre la interfaz de comanda.
3. Si la mesa está disponible, el sistema inicializa un nuevo registro `pedido` en estado `abierto` y cambia la mesa a `ocupada`.
4. El Mesero navega por las categorías del menú y selecciona los productos solicitados por los clientes.
5. Para cada producto, el Mesero indica la cantidad y opcionalmente escribe observaciones especiales ("sin cebolla", "término medio").
6. El sistema valida que los productos estén marcados como `disponible = true`.
7. El Mesero presiona "Enviar Comanda".
8. El sistema registra los ítems en `detalle_pedido` (congelando el `precio_unitario` histórico), recalcula el subtotal del pedido y descuenta las cantidades de insumos según sus recetas activas.
9. El sistema confirma la orden y notifica el éxito.

---

## 3. Flujos Alternativos y Excepciones
- **6a. Insumos insuficientes o producto no disponible**: El sistema advierte al mesero que el plato no puede prepararse y bloquea su adición.
- **Adición a pedido existente**: El mesero selecciona una mesa ocupada, agrega nuevos ítems y se anexan a la misma comanda abierta.
- **Cancelación de comanda**: Solo el Administrador puede anular un pedido abierto, revirtiendo el estado de la mesa y el stock deducido.

---

## 4. Postcondiciones
El pedido queda abierto con sus ítems guardados, la mesa queda ocupada y el inventario de materias primas queda actualizado.
