---
id: CU-02
titulo: "CU-02: Autenticación y Control de Sesión"
requisito_asociado: "[[RF_requerimientos_funcionales#RF-002|RF-002]]"
diagrama_actividad: "[[diagramas_de_actividades#ACT-02|ACT-02]]"
diagrama_secuencia: "[[diagramas_de_secuencia#SEC-02|SEC-02]]"
tablas_relacionadas: [\"empleado\", \"rol\"]
actor_principal: "Empleado (Administrador, Mesero, Cajero)"
version: 2.0.0
fecha: 2026-11-02
tags: [caso-de-uso, uml, postrant]
---

# Caso de Uso: CU-02 – Autenticación y Control de Sesión

| Metadato | Detalle |
| :--- | :--- |
| **Identificador** | `CU-02` |
| **Nombre** | Autenticación y Control de Sesión |
| **Requisito Asociado** | [[RF_requerimientos_funcionales#RF-002|RF-002]] |
| **Actor Principal** | Empleado (Administrador, Mesero, Cajero) |
| **Diagrama de Secuencia** | [[diagramas_de_secuencia#SEC-02|SEC-02: Autenticación y Control de Sesión]] |
| **Tablas Afectadas** | `empleado`, `rol` |

---


---

## Diagrama de Caso de Uso (UML)

```mermaid
flowchart LR
    Admin(["🧑‍💼 Administrador"])
    Mesero(["🧑‍🍳 Mesero"])
    Cajero(["🧑‍💻 Cajero"])
    subgraph Sistema ["Límite del Sistema: PostRant (Autenticación)"]
        CU02(["(CU-02: Autenticación y Control de Sesión)"])
    end
    Admin --> CU02
    Mesero --> CU02
    Cajero --> CU02
```

## 1. Precondiciones
El empleado debe contar con una cuenta activa en el sistema.

---

## 2. Flujo Principal (Happy Path)
1. El empleado accede a la pantalla de inicio de sesión.
2. El empleado ingresa su nombre de usuario (o correo electrónico) y su contraseña.
3. El sistema verifica la existencia del usuario y compara el hash de la contraseña.
4. El sistema comprueba que el empleado tenga `estado = activo`.
5. El sistema genera un token de autenticación (JWT) con el rol y permisos correspondientes.
6. El sistema redirige al usuario a la vista principal según su perfil (Dashboard Admin, Salón Mesero o Caja).

---

## 3. Flujos Alternativos y Excepciones
- **3a. Credenciales inválidas**: El sistema muestra "Usuario o contraseña incorrectos" e incrementa el contador de fallos.
- **3b. Superados 5 intentos fallidos**: El sistema bloquea temporalmente los accesos por 15 minutos (RNF-002).
- **4a. Cuenta inactiva**: El sistema deniega el acceso con mensaje "Cuenta deshabilitada, contacte al administrador".

---

## 4. Postcondiciones
Se establece una sesión segura y se habilita la interfaz del rol correspondiente.
