---
id: CU-09
titulo: "CU-09: Monitoreo en Vivo de Mesas y Pedidos"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-009|RF-009]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-09|ACT-09]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-09|SEC-09]]"
tablas_relacionadas: [\"mesa\", \"pedido\"]
actor_principal: "Mesero, Administrador, Cajero"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-09 – Monitoreo en Vivo de Mesas y Pedidos

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-09` |
| **Nombre** | Monitoreo en Vivo de Mesas y Pedidos |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-009|RF-009]] |
| **Actor Principal** | Mesero, Administrador, Cajero |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-09|SEC-09: Monitoreo en Vivo de Mesas y Pedidos]] |
| **Tablas Afectadas** | `mesa`, `pedido` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Mesero(["🧑‍🍳 Mesero"])
    Admin(["🧑‍💼 Administrador"])
    Cajero(["🧑‍💻 Cajero"])
    subgraph Sistema ["Límite del Sistema: PostRant (Monitoreo)"]
        CU09(["(CU-09: Monitoreo en Vivo de Mesas y Pedidos)"])
    end
    Mesero --> CU09
    Admin --> CU09
    Cajero --> CU09
```

## 1. Precondiciones
El usuario debe tener una sesión activa con permisos de lectura en salón.

---

## 2. Flujo Principal (Happy Path)
1. El usuario accede a la vista de Monitor de Salón.
2. El sistema consulta las mesas activas, sus estados actuales (`disponible`, `ocupada`, `en_cuenta`) y los pedidos asociados.
3. El sistema renderiza el mapa visual destacando mesas con colores diferenciados, tiempo transcurrido y total acumulado.
4. El usuario puede hacer clic sobre cualquier mesa ocupada para consultar el desglose de productos consumidos hasta el momento.
5. La vista se mantiene sincronizada en tiempo real reflejando cambios generados por otros usuarios.

---

## 3. Flujos Alternativos y Excepciones
- **Sin pedidos activos**: Todas las mesas se visualizan en color verde indicando disponibilidad total.

---

## 4. Postcondiciones
El personal cuenta con visibilidad panorámica del estado del servicio en el salón.
