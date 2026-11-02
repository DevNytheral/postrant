---
id: CU-14
titulo: "CU-14: Predicción de Consumo y Sugerencia de Stock (IA)"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-014|RF-014]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-14|ACT-14]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-14|SEC-14]]"
tablas_relacionadas: [\"prediccion_ia\", \"insumo\", \"detalle_pedido\", \"compra\"]
actor_principal: "Administrador, Motor Analítico IA"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-14 – Predicción de Consumo y Sugerencia de Stock (IA)

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-14` |
| **Nombre** | Predicción de Consumo y Sugerencia de Stock (IA) |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-014|RF-014]] |
| **Actor Principal** | Administrador, Motor Analítico IA |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-14|SEC-14: Predicción de Consumo y Sugerencia de Stock (IA)]] |
| **Tablas Afectadas** | `prediccion_ia`, `insumo`, `detalle_pedido`, `compra` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    MotorIA(["⚙️ Motor Analítico IA"])
    subgraph Sistema ["Límite del Sistema: PostRant (IA Predictiva)"]
        CU14(["(CU-14: Predicción de Consumo y Sugerencia de Stock)"])
    end
    Admin --> CU14
    MotorIA --> CU14
```

## 1. Precondiciones
El sistema debe tener un historial acumulado de ventas de por lo menos 14 días para garantizar significancia estadística.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador ingresa al módulo "Asistente Predictivo de Stock (IA)" o el sistema dispara una tarea programada en background.
2. El motor analítico consulta el histórico de salidas de insumos (cálculo de ventas por receta) y entradas de compras.
3. El algoritmo calcula la tasa de consumo diario promedio y proyecta la demanda esperada para el horizonte configurado (7, 15 o 30 días).
4. El sistema compara la demanda estimada contra el `stock_actual` en bodega de cada insumo.
5. El sistema clasifica el `nivel_riesgo` (`Bajo`, `Medio`, `Crítico`) y calcula la cantidad exacta de `stock_recomendado` a ordenar al proveedor.
6. Los resultados se persisten en la tabla `prediccion_ia`.
7. El Administrador visualiza el listado de sugerencias de compra con opción de generar directamente borradores de pedidos a proveedores.

---

## 3. Flujos Alternativos y Excepciones
- **Datos históricos insuficientes**: El sistema advierte: "Se requieren al menos 14 días de histórico para activar las predicciones de IA con precisión confiable".

---

## 4. Postcondiciones
El restaurante cuenta con proyecciones analíticas que previenen el desabastecimiento de materias primas.
