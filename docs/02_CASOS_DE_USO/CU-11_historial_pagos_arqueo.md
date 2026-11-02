---
id: CU-11
titulo: "CU-11: Arqueo de Caja e Historial de Transacciones"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-011|RF-011]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-11|ACT-11]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-11|SEC-11]]"
tablas_relacionadas: [\"pago\", \"empleado\"]
actor_principal: "Cajero, Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-11 – Arqueo de Caja e Historial de Transacciones

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-11` |
| **Nombre** | Arqueo de Caja e Historial de Transacciones |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-011|RF-011]] |
| **Actor Principal** | Cajero, Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-11|SEC-11: Arqueo de Caja e Historial de Transacciones]] |
| **Tablas Afectadas** | `pago`, `empleado` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Cajero(["🧑‍💻 Cajero"])
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (Caja)"]
        CU11(["(CU-11: Arqueo de Caja e Historial de Transacciones)"])
    end
    Cajero --> CU11
    Admin --> CU11
```

## 1. Precondiciones
Deben existir pagos registrados en el turno o período de consulta.

---

## 2. Flujo Principal (Happy Path)
1. El usuario accede a la sección de Arqueo y Caja.
2. El Cajero consulta su resumen de turno: total cobrado en efectivo, total en datáfono y transferencias.
3. El sistema valida las sumatorias y permite realizar el "Cierre de Caja" del turno.
4. El Administrador puede ampliar los filtros: consultar por rango de fechas, filtrar por cajero responsable o buscar por número de factura específico.
5. El sistema despliega la relación detallada de transacciones auditables con fecha, hora, comanda asociada y valor.

---

## 3. Flujos Alternativos y Excepciones
- **Sin movimientos en el turno**: El sistema reporta saldo en cero para el turno activo.

---

## 4. Postcondiciones
El turno queda cuadrado contablemente y el histórico queda archivado para auditoría fiscal.
