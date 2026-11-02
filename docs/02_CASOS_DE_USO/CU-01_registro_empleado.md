---
id: CU-01
titulo: "CU-01: Registro y Gestión de Empleados"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-001|RF-001]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-01|ACT-01]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-01|SEC-01]]"
tablas_relacionadas: [\"empleado\", \"rol\"]
actor_principal: "Administrador"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-01 – Registro y Gestión de Empleados

| Metadato                  | Detalle                                |                                           |
| :------------------------ | :------------------------------------- | ----------------------------------------- |
| **Identificador**         | `CU-01`                                |                                           |
| **Nombre**                | Registro y Gestión de Empleados        |                                           |
| **Requisito Asociado**    | [[RF_requerimientos_funcionales#RF-001 | RF-001]]                                  |
| **Actor Principal**       | Administrador                          |                                           |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-01        | SEC-01: Registro y Gestión de Empleados]] |
| **Tablas Afectadas**      | `empleado`, `rol`                      |                                           |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    subgraph Sistema ["Límite del Sistema: PostRant (Seguridad)"]
        CU01(["(CU-01: Registro y Gestión de Empleados)"])
    end
    Admin --> CU01
```

## 1. Precondiciones
El Administrador debe haber iniciado sesión con credenciales válidas.

---

## 2. Flujo Principal (Happy Path)
1. El Administrador accede al módulo de Administración de Personal.
2. El sistema muestra la lista de empleados activos y la opción de nuevo registro.
3. El Administrador selecciona "Registrar Empleado" e ingresa datos (nombres, apellidos, documento, teléfono, correo, usuario, contraseña, confirmación y rol).
4. El sistema valida la integridad de los datos, unicidad de documento, correo y usuario, y complejidad de contraseña.
5. El sistema calcula el hash seguro (Argon2id/Bcrypt) de la contraseña.
6. El sistema persiste el nuevo registro en la tabla `empleado` con estado `activo`.
7. El sistema muestra mensaje de confirmación y actualiza la grilla de personal.

---

## 3. Flujos Alternativos y Excepciones
- **3a. Campos incompletos**: El sistema resalta los campos requeridos en rojo y detiene el proceso.
- **4a. Documento, correo o usuario duplicado**: El sistema notifica "El dato ya se encuentra registrado" y solicita corrección.
- **4b. Contraseñas no coinciden**: El sistema notifica discrepancia en la confirmación y solicita reingreso.

---

## 4. Postcondiciones
El empleado queda registrado en estado activo y listo para autenticarse en el sistema.
