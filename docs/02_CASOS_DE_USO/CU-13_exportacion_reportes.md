---
id: CU-13
titulo: "CU-13: Exportación y Descarga de Reportes"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-013|RF-013]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-13|ACT-13]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-13|SEC-13]]"
tablas_relacionadas: [\"pedido\", \"pago\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-13 – Exportación y Descarga de Reportes

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-13` |
| **Nombre** | Exportación y Descarga de Reportes |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-013|RF-013]] |
| **Actor Principal** | Administrador |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-13|SEC-13: Exportación y Descarga de Reportes]] |
| **Tablas Afectadas** | `pedido`, `pago` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (BI y Reportes)"]
        CU12(["(CU-12: Generación de Reportes)"])
        CU13(["(CU-13: Exportación y Descarga de Reportes)"])
        CU13 -.->|&laquo;extend&raquo;| CU12
    end
    Admin --> CU13
```

## 1. Precondiciones
Debe haberse generado un reporte en pantalla previamente (CU-12).

---

## 2. Flujo Principal (Happy Path)
1. El Administrador visualiza el informe generado en el CU-12.
2. Elige el formato de salida: "Descargar PDF" (documento formal de lectura) o "Descargar Excel / CSV" (para análisis de datos).
3. El sistema compila la información, genera el archivo binario correspondiente con membrete oficial y fecha de emisión.
4. El navegador descarga automáticamente el archivo al equipo local del usuario.

---

## 3. Flujos Alternativos y Excepciones
- **Error de compilación de PDF**: El sistema reintenta la renderización o ofrece descarga alternativa en formato tabular CSV.

---

## 4. Postcondiciones
El Administrador dispone del archivo portátil para respaldo físico o entrega al contador del restaurante.
