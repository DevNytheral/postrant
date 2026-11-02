---
id: CU-07
titulo: "CU-07: Gestión de Proveedores y Compras de Abastecimiento"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-007|RF-007]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-07|ACT-07]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-07|SEC-07]]"
tablas_relacionadas: [\"proveedor\", \"compra\", \"detalle_compra\", \"insumo\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-07 – Gestión de Proveedores y Compras de Abastecimiento

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-07` |
| **Nombre** | Gestión de Proveedores y Compras de Abastecimiento |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-007|RF-007]] |
| **Actor Principal** | Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-07|SEC-07: Gestión de Proveedores y Compras de Abastecimiento]] |
| **Tablas Afectadas** | `proveedor`, `compra`, `detalle_compra`, `insumo` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (Compras)"]
        CU07(["(CU-07: Gestión de Proveedores y Compras)"])
        CU06Insumos(["(Actualizar Stock Insumos)"])
        CU07 -.->|&laquo;include&raquo;| CU06Insumos
    end
    Admin --> CU07
```

## 1. Precondiciones
El Administrador debe tener a mano la factura física o electrónica del proveedor.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador accede al módulo de Compras e Inventario.
2. Selecciona el proveedor emisor (o crea uno nuevo con NIT y Razón Social).
3. Ingresa los datos generales de la compra: número de factura del proveedor y fecha.
4. Agrega los renglones de detalle: selecciona el insumo, la cantidad comprada y el costo unitario pactado.
5. El sistema calcula el subtotal por renglón y la sumatoria total de la compra.
6. El Administrador confirma el registro.
7. El sistema ejecuta una transacción ACID: crea la cabecera `compra`, los registros `detalle_compra` e incrementa automáticamente el `stock_actual` de cada insumo en bodega.

---

## 3. Flujos Alternativos y Excepciones
- **5a. Discrepancia en totales**: El Administrador ajusta las cantidades o valores antes de confirmar.
- **Fallo en base de datos**: Se aplica rollback completo garantizando que no haya compras huérfanas sin stock actualizado.

---

## 4. Postcondiciones
Las materias primas ingresan formalmente a bodega y el costo queda registrado para auditoría.
