---
id: CU-12
titulo: "CU-12: Generación de Reportes Operativos y Financieros"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-012|RF-012]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-12|ACT-12]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-12|SEC-12]]"
tablas_relacionadas: [\"pedido\", \"detalle_pedido\", \"pago\", \"producto\", \"empleado\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-12 – Generación de Reportes Operativos y Financieros

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-12` |
| **Nombre** | Generación de Reportes Operativos y Financieros |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-012|RF-012]] |
| **Actor Principal** | Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-12|SEC-12: Generación de Reportes Operativos y Financieros]] |
| **Tablas Afectadas** | `pedido`, `detalle_pedido`, `pago`, `producto`, `empleado` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (BI y Reportes)"]
        CU12(["(CU-12: Generación de Reportes Financieros)"])
    end
    Admin --> CU12
```

## 1. Precondiciones
El Administrador debe estar autenticado y deben existir órdenes pagadas en el sistema.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador ingresa al módulo de Analítica y Reportes.
2. Selecciona el tipo de informe: "Ventas por Periodo", "Ranking de Platos Más Vendidos", "Ventas por Mesero" u "Horas Pico de Afluencia".
3. Define los parámetros de filtrado: fecha inicial, fecha final y categoría.
4. El sistema ejecuta las consultas de agregación sobre la base de datos.
5. El sistema despliega los resultados interactivos mediante tablas de métricas y gráficos visuales (barras, tortas, tendencias).

---

## 3. Flujos Alternativos y Excepciones
- **Rango de fechas sin ventas**: El sistema informa "No se encontraron transacciones en el periodo seleccionado".

---

## 4. Postcondiciones
El Administrador obtiene información gerencial precisa para la toma de decisiones estratégicas.
