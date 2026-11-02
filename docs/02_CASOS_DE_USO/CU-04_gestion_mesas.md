---
id: CU-04
titulo: "CU-04: Gestión de Mesas y Distribución de Salón"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-004|RF-004]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-04|ACT-04]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-04|SEC-04]]"
tablas_relacionadas: [\"mesa\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-04 – Gestión de Mesas y Distribución de Salón

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-04` |
| **Nombre** | Gestión de Mesas y Distribución de Salón |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-004|RF-004]] |
| **Actor Principal** | Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-04|SEC-04: Gestión de Mesas y Distribución de Salón]] |
| **Tablas Afectadas** | `mesa` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (Salón)"]
        CU04(["(CU-04: Gestión de Mesas y Distribución)"])
    end
    Admin --> CU04
```

## 1. Precondiciones
El Administrador debe estar autenticado en el sistema.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador ingresa al módulo de Configuración de Mesas.
2. El sistema visualiza la distribución física de mesas con número, capacidad, ubicación y estado.
3. El Administrador selecciona "Nueva Mesa", ingresa el número identificador, capacidad máxima y área (Salón, Terraza, Barra).
4. El sistema valida que el número de mesa no exista previamente.
5. El sistema registra la mesa en la base de datos con estado inicial `disponible`.
6. El sistema actualiza el plano del restaurante.

---

## 3. Flujos Alternativos y Excepciones
- **4a. Número de mesa repetido**: El sistema alerta "El número de mesa ya está en uso" y solicita otro identificador.
- **El Administrador desea inactivar una mesa**: Si la mesa está `ocupada`, el sistema impide la acción hasta que se liquide la cuenta.

---

## 4. Postcondiciones
La mesa queda registrada y disponible para recibir comensales y asociar pedidos.
