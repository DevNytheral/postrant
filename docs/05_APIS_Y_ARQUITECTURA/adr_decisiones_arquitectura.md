---
id: DOC-051
titulo: "Registros de Decisiones de Arquitectura (ADR)"
version: 2.0.0
fecha: 2026-11-02
tags: [arquitectura, adr, decisiones, diseno]
---

# Registros de Decisiones de Arquitectura (ADR)

Este documento registra formalmente las decisiones de diseño arquitectónico tomadas para el sistema **PostRant**, explicando el contexto, la decisión adoptada y sus consecuencias:

---

### ADR-001: Arquitectura Monolítica Modular vs Microservicios
- **Estado**: Aceptado
- **Contexto**: El restaurante opera en una sede física con alta concurrencia en horas pico (almuerzos y cenas) y requiere tiempos de respuesta sub-segundo en salón y caja. Un esquema de microservicios introduciría latencia de red innecesaria, complejidad de despliegue DevOps y problemas de consistencia eventual al liquidar cuentas o recetas.
- **Decisión**: Se selecciona un **Monolito Modular** construido sobre Laravel (PHP 8.2+) / Node.js. Los módulos funcionales (Autenticación, Salón, Pedidos, Caja, Inventario, IA) están organizados en capas independientes pero comparten la misma base transaccional.
- **Consecuencias**:
  - *Positivas*: Transacciones ACID garantizadas en base de datos; simplicidad en desarrollo y pruebas; menor consumo de recursos de servidor.
  - *Negativas*: Si un módulo crítico sufre una falla fatal del intérprete, todo el sistema puede verse afectado (se mitiga con manejo robusto de excepciones y logging centralizado).

---

### ADR-002: Base de Datos Relacional Normalizada en 3FN vs NoSQL
- **Estado**: Aceptado
- **Contexto**: El dominio gastronómico exige estricta integridad financiera (facturas, cálculo de impuestos, arqueos de caja) e integridad de inventario (explosión de recetas sin duplicidades).
- **Decisión**: Se selecciona un motor relacional **RDBMS (MySQL con motor InnoDB / PostgreSQL)** normalizado rigurosamente en **Tercera Forma Normal (3FN)** con claves foráneas, restricciones `ON DELETE RESTRICT` y tipos numéricos de coma fija `DECIMAL(12,2)`.
- **Consecuencias**:
  - *Positivas*: Cero anomalías de inserción o eliminación; cumplimiento fiscal estricto; consistencia referencial nativa.
  - *Negativas*: Consultas complejas que requieren múltiples `JOIN` en reportes (se mitiga con índices compuestos e indexación estratégica de claves foráneas).

---

### ADR-003: Autenticación Basada en Tokens JWT / Laravel Sanctum
- **Estado**: Aceptado
- **Contexto**: El sistema debe dar soporte a terminales de punto de venta (POS) en navegadores de escritorio, tabletas para meseros y llamadas asíncronas de la API móvil.
- **Decisión**: Se implementa autenticación **Stateless basada en Tokens (JWT / Personal Access Tokens)** con expiración automática de 8 horas (duración estándar de un turno de trabajo) y middleware de control de acceso por roles (RBAC).
- **Consecuencias**:
  - *Positivas*: Desacoplamiento total entre frontend y backend; fácil consumo desde cualquier cliente HTTP; no depende de cookies de sesión rígidas.
  - *Negativas*: La revocación inmediata exige lista negra de tokens (se maneja mediante invalidación en base de datos o almacenamiento en Redis).

---

### ADR-004: Adopción del Paradigma Docs-as-Code y Modelado Mermaid
- **Estado**: Aceptado
- **Contexto**: La documentación técnica tradicional suele ser elaborada en procesadores de texto externos con diagramas en imágenes estáticas que quedan obsoletos rápidamente ante cambios en el código.
- **Decisión**: Se adopta el estándar **Docs-as-Code** almacenando toda la documentación en archivos Markdown (`.md`) nativos dentro de Obsidian, con diagramas expresados en bloques de código **Mermaid.js**.
- **Consecuencias**:
  - *Positivas*: Diagramas versionables en Git; búsquedas globales en texto plano; visualización instantánea; trazabilidad viva con el código fuente.
  - *Negativas*: Requiere que el equipo técnico aprenda la sintaxis textual de Mermaid (se resuelve con las plantillas provistas en esta bóveda).
