---
id: CU-10
titulo: "CU-10: Facturación y Liquidación de Pagos"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-010|RF-010]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-10|ACT-10]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-10|SEC-10]]"
tablas_relacionadas: [\"pago\", \"pedido\", \"mesa\"]
actor_principal: "Cajero"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-10 – Facturación y Liquidación de Pagos

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-10` |
| **Nombre** | Facturación y Liquidación de Pagos |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-010|RF-010]] |
| **Actor Principal** | Cajero |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-10|SEC-10: Facturación y Liquidación de Pagos]] |
| **Tablas Afectadas** | `pago`, `pedido`, `mesa` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Cajero(["🧑‍💻 Cajero"])
    subgraph Sistema ["Límite del Sistema: PostRant (Facturación)"]
        CU10(["(CU-10: Facturación y Liquidación de Pagos)"])
        CU08Cierre(["(CU-08: Cierre de Comanda y Liberar Mesa)"])
        CU10 -.->|&laquo;include&raquo;| CU08Cierre
    end
    Cajero --> CU10
```

## 1. Precondiciones
El pedido debe estar en estado `en_cuenta` (o solicitado para pago) con sus ítems consolidados.

---

## 2. Flujo Principal (Happy Path)
1. El Cajero selecciona la mesa o pedido a liquidar.
2. El sistema recupera los detalles del pedido, calcula el subtotal y aplica la base de liquidación.
3. El sistema desglosa automáticamente el Impuesto Nacional al Consumo (8%) y calcula el valor de propina voluntaria sugerida (10%).
4. El Cajero consulta al comensal si desea incluir la propina voluntaria y solicita datos fiscales si requiere factura con identificación (Cédula/NIT, Nombre).
5. El Cajero selecciona el método de pago: Efectivo, Tarjeta Débito, Tarjeta Crédito o Transferencia Digital.
6. Si el pago es en efectivo, el Cajero digita el monto recibido y el sistema calcula inmediatamente el cambio o devuelta.
7. El Cajero confirma la transacción.
8. El sistema ejecuta una transacción ACID: persiste el registro en `pago` con número de comprobante único, actualiza el pedido a `pagado` y libera la mesa a estado `disponible`.
9. El sistema genera y muestra el comprobante fiscal listo para imprimir.

---

## 3. Flujos Alternativos y Excepciones
- **Monto en efectivo inferior al total**: El sistema rechaza la operación e indica "Monto recibido insuficiente".
- **Pago Mixto**: El sistema permite registrar partes pagadas con tarjeta y partes en efectivo asegurando que la suma coincida con el total.

---

## 4. Postcondiciones
El pedido queda cerrado contablemente, el pago registrado como inmutable y la mesa queda libre para nuevos clientes.
