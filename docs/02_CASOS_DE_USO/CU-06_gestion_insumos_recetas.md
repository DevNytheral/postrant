---
id: CU-06
titulo: "CU-06: Gestión de Insumos y Recetas (Fichas Técnicas)"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-006|RF-006]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-06|ACT-06]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-06|SEC-06]]"
tablas_relacionadas: [\"insumo\", \"producto_insumo\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-06 – Gestión de Insumos y Recetas (Fichas Técnicas)

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-06` |
| **Nombre** | Gestión de Insumos y Recetas (Fichas Técnicas) |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-006|RF-006]] |
| **Actor Principal** | Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-06|SEC-06: Gestión de Insumos y Recetas (Fichas Técnicas)]] |
| **Tablas Afectadas** | `insumo`, `producto_insumo` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (Producción)"]
        CU06(["(CU-06: Gestión de Insumos y Recetas)"])
    end
    Admin --> CU06
```

## 1. Precondiciones
Deben existir insumos y productos creados previamente.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador ingresa a la sección de Fichas Técnicas / Recetas.
2. Selecciona un producto del catálogo (ej. "Hamburguesa de la Casa").
3. El sistema despliega los ingredientes actuales y la opción de agregar materias primas.
4. El Administrador selecciona un insumo (ej. "Carne molida"), especifica la cantidad requerida (ej. "150") y la unidad de medida ("g").
5. El sistema guarda el vínculo en la tabla `producto_insumo`.
6. Al confirmarse pedidos de este producto, el sistema usará esta fórmula para descontar existencias.

---

## 3. Flujos Alternativos y Excepciones
- **4a. Insumo ya presente en la receta**: El sistema permite actualizar la cantidad en lugar de duplicar el renglón.

---

## 4. Postcondiciones
La receta queda configurada, habilitando la deducción automática de stock por venta.
