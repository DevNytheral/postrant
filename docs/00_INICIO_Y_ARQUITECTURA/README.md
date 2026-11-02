---
id: DOC-000
titulo: "PostRant - Documentación Técnica Integral del Sistema"
version: 2.0.0
fecha_actualizacion: 2026-11-02
autores:
  - Camilo Aricapa
  - Jonnathan Maldonado
  - Sebastián Flores
  - Sergio Bermúdez
ficha: 3230985
programa: "Análisis y Desarrollo de Software (ADSO)"
centro: "Centro de Diseño y Metrología - SENA"
tags: [documentacion, arquitectura, software, sena, postrant]
---

# PostRant: Sistema Integral de Gestión para Restaurantes

Bienvenido a la bóveda técnica oficial de **PostRant**, estructurada bajo la metodología **Docs-as-Code** para ser consumida y navegada directamente en **Obsidian** y versionada en **Git**.

Este expediente técnico unifica y formaliza todo el ciclo de vida del software: desde el levantamiento de información y la ingeniería de requerimientos, hasta el modelado UML formal en Mermaid, la arquitectura de base de datos normalizada en Tercera Forma Normal (3FN), los contratos de APIs y la matriz de trazabilidad integral.

---

## 🗺️ Mapa de Navegación del Vault

```mermaid
flowchart TD
    Inicio["00. Inicio & Arquitectura<br>[[vision_y_alcance]] | [[matriz_rbac]]"] --> Req["01. Requisitos Formales<br>[[RF_requerimientos_funcionales]] | [[RNF_requerimientos_no_funcionales]]"]
    Req --> CU["02. Casos de Uso (UML)<br>[[diagrama_general_casos_uso]]"]
    CU --> BD["03. Base de Datos Normalizada (3FN)<br>[[modelo_conceptual_der]] | [[modelo_logico_relacional_3fn]]"]
    CU --> Dinamico["04. Diagramas Dinámicos<br>[[diagramas_de_secuencia]] | [[diagramas_de_estados]]"]
    BD --> API["05. Arquitectura y Contratos API<br>[[contratos_api_rest]] | [[adr_decisiones_arquitectura]]"]
    Dinamico --> API
    Req -.-> Traza["06. Auditoría y Trazabilidad<br>[[matriz_trazabilidad_integral]]"]
    CU -.-> Traza
    BD -.-> Traza
    API -.-> Traza
```

---

## 📁 Estructura de Módulos del Sistema

| Carpeta | Descripción Técnica |
| :--- | :--- |
| **[[vision_y_alcance|00_INICIO_Y_ARQUITECTURA]]** | Contexto del restaurante, objetivos, alcance, [[glosario_terminos|lenguaje ubicuo]] y [[matriz_rbac|matriz de control de acceso (RBAC)]]. |
| **[[RF_requerimientos_funcionales|01_REQUISITOS]]** | 14 Requisitos Funcionales (`RF-001` a `RF-014`) con criterios Gherkin y 14 Requisitos No Funcionales (`RNF-001` a `RNF-014`). |
| **[[diagrama_general_casos_uso|02_CASOS_DE_USO]]** | Diagrama general de casos de uso y especificaciones tabuladas de `CU-01` a `CU-14`. |
| **[[modelo_conceptual_der|03_BASE_DE_DATOS]]** | Diagrama Entidad-Relación (DER), justificación rigurosa de 1FN, 2FN y 3FN, diccionario de datos y script DDL SQL. |
| **[[diagramas_de_secuencia|04_DIAGRAMAS_DINAMICOS]]** | 14 diagramas de secuencia en código Mermaid, diagramas de actividades y máquinas de estados de Mesas y Pedidos. |
| **[[contratos_api_rest|05_APIS_Y_ARQUITECTURA]]** | Especificación formal de endpoints RESTful, códigos HTTP, payloads JSON y Architecture Decision Records (ADRs). |
| **[[matriz_trazabilidad_integral|06_TRAZABILIDAD]]** | Matriz de correspondencia unívoca `RF <-> CU <-> Secuencia <-> Tablas BD <-> Endpoint`. |

---

## 👥 Roles del Sistema

- **Administrador**: Control total sobre usuarios, mesas, productos/menú, inventario, compras, reportes y motor predictivo de IA.
- **Mesero**: Consulta de mesas asignadas, apertura de pedidos, adición/modificación de productos y solicitud de cuenta.
- **Cajero**: Recepción de pedidos por cobrar, liquidación con métodos de pago (efectivo, tarjeta, transferencia), generación de comprobantes y arqueo de caja.
