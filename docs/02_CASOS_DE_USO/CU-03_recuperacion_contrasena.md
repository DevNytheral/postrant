---
id: CU-03
titulo: "CU-03: Recuperación de Contraseña"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-003|RF-003]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-03|ACT-03]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-03|SEC-03]]"
tablas_relacionadas: [\"empleado\", \"password_reset_tokens\"]
actor_principal: "Empleado"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-03 – Recuperación de Contraseña

> [!NOTE]
> **Estado en Prototipo Backend:** Caso de uso pospuesto para una fase posterior. La tabla `password_reset_tokens` y el flujo de tokens por correo fueron desacoplados para enfocar el prototipo en las 14 entidades principales del restaurante.

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-03` |
| **Nombre** | Recuperación de Contraseña |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-003|RF-003]] |
| **Actor Principal** | Empleado |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-03|SEC-03: Recuperación de Contraseña]] |
| **Tablas Afectadas** | `empleado`, `password_reset_tokens` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Emp(["👤 Empleado (Cualquier Rol)"])
    subgraph Sistema ["Límite del Sistema: PostRant (Seguridad)"]
        CU03(["(CU-03: Recuperación Segura de Contraseña)"])
        MailSvc[("📧 Servicio de Correo SMTP")]
    end
    Emp --> CU03
    CU03 --> MailSvc
```

## 1. Precondiciones
El empleado debe conocer el correo electrónico corporativo registrado.

---

## 2. Flujo Principal (Happy Path)
1. El empleado selecciona "¿Olvidó su contraseña?" en la vista de login.
2. El sistema solicita el correo electrónico asociado a la cuenta.
3. El empleado ingresa el correo y confirma la solicitud.
4. El sistema valida la existencia del correo, genera un token criptográfico con vigencia de 15 minutos y envía un enlace seguro al buzón.
5. El empleado hace clic en el enlace, accede a la interfaz de restablecimiento e introduce la nueva contraseña.
6. El sistema valida la seguridad de la nueva clave, genera el nuevo hash, actualiza la base de datos e invalida el token.

---

## 3. Flujos Alternativos y Excepciones
- **4a. Correo no existe**: Por seguridad, el sistema muestra el mismo mensaje estándar sin confirmar la existencia de la cuenta.
- **5a. Token expirado**: El sistema informa "El enlace ha vencido, solicite uno nuevo".

---

## 4. Postcondiciones
La contraseña queda actualizada y el usuario puede iniciar sesión con sus nuevas credenciales.
