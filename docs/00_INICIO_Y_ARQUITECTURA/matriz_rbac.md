---
id: DOC-003
titulo: "Matriz de Roles y Permisos (RBAC)"
version: 2.0.0
fecha: 2026-11-02
tags: [seguridad, rbac, permisos, roles]
---

# 3. Matriz de Control de Acceso Basado en Roles (RBAC)

El sistema implementa 3 roles exclusivos y excluyentes. A continuación se define la matriz de permisos sobre cada módulo y entidad:

**Convenciones**:
- `C` (Create): Capacidad de registrar o crear nueva información.
- `R` (Read): Capacidad de consultar, listar y visualizar registros.
- `U` (Update): Capacidad de modificar o editar datos existentes.
- `D` (Delete): Capacidad de eliminar o realizar borrado lógico (inactivar).
- `-`: Sin acceso / Prohibido.

| Módulo / Entidad | Administrador | Mesero | Cajero | Regla de Seguridad / Restricción |
| :--- | :---: | :---: | :---: | :--- |
| **Autenticación (Login/Logout)** | R | R | R | Todos los roles activos pueden autenticarse. |
| **Recuperación de Clave** | U | U | U | Cada usuario puede solicitar restablecer su propia clave vía token. |
| **Gestión de Empleados (`empleado`)** | C, R, U, D | - | - | Exclusivo del Administrador. Borrado es siempre lógico (`estado = inactivo`). |
| **Gestión de Roles (`rol`)** | R | - | - | Solo consulta de roles predefinidos por el Administrador. |
| **Gestión de Mesas (`mesa`)** | C, R, U, D | R | R | Admin configura mesas físicas. Meseros y Cajeros consultan estado. |
| **Categorías y Productos (`producto`)** | C, R, U, D | R | R | Admin administra menú y precios. Mesero consulta disponibilidad al pedir. |
| **Insumos y Recetas (`insumo`, `receta`)** | C, R, U, D | - | - | Exclusivo de Administración. Mesero no visualiza costos ni fórmulas. |
| **Proveedores y Compras (`compra`)** | C, R, U, D | - | - | Exclusivo de Administración para abastecimiento de materias primas. |
| **Apertura y Edición de Pedidos (`pedido`)** | R, U, D | C, R, U | R | Mesero crea y agrega ítems. Mesero no puede cancelar si ya está en preparación sin clave admin. |
| **Liquidación y Cobro (`pago`)** | R | - | C, R | Exclusivo de Cajero (y Admin en modo auditoría). Mesero no cobra dinero. |
| **Arqueo e Historial de Pagos** | C, R | - | R | Cajero ve su propio turno. Admin ve histórico completo y consolidados. |
| **Reportes Operativos y Financieros** | C, R, U, D | - | - | Exclusivo del Administrador (ventas, márgenes, meseros destacados). |
| **Predicciones con Inteligencia Artificial** | C, R | - | - | Exclusivo del Administrador para la toma de decisiones de compra. |
