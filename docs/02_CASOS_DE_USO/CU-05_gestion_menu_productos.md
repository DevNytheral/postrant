---
id: CU-05
titulo: "CU-05: Gestión de Menú, Categorías y Productos"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-005|RF-005]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-05|ACT-05]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-05|SEC-05]]"
tablas_relacionadas: [\"categoria\", \"producto\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-05 – Gestión de Menú, Categorías y Productos

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-05` |
| **Nombre** | Gestión de Menú, Categorías y Productos |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-005|RF-005]] |
| **Actor Principal** | Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-05|SEC-05: Gestión de Menú, Categorías y Productos]] |
| **Tablas Afectadas** | `categoria`, `producto` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (Catálogo)"]
        CU05(["(CU-05: Gestión de Menú y Productos)"])
    end
    Admin --> CU05
```

## 1. Precondiciones
El Administrador debe estar autenticado.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador ingresa a la sección de Gestión de Menú.
2. El sistema lista las categorías (Entradas, Fuertes, Bebidas) y los productos activos.
3. El Administrador selecciona "Crear Producto", define nombre, descripción, precio unitario, categoría y disponibilidad.
4. El sistema valida que el precio sea positivo y la categoría exista.
5. El sistema guarda el producto en la tabla `producto`.
6. El producto queda disponible de inmediato para ser ordenado por los meseros.

---

## 3. Flujos Alternativos y Excepciones
- **4a. Datos incompletos o precio <= 0**: El sistema rechaza la solicitud y muestra mensaje de validación.
- **Cambio de disponibilidad**: El Administrador puede alternar `disponible = false` para pausar un producto sin borrar su historial.

---

## 4. Postcondiciones
El catálogo del menú queda actualizado en tiempo real.
