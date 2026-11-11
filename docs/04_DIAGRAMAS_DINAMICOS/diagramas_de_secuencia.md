---
id: DOC-040
titulo: "Diagramas de Secuencia del Sistema PostRant (UML)"
version: 2.0.0
fecha: 2026-11-02
tags: [uml, secuencia, mermaid, comportamiento, dinamico]
---

# Diagramas de Secuencia del Sistema PostRant

A continuación se presentan los 14 Diagramas de Secuencia en código **Mermaid.js**, alineados unívocamente con los Requisitos Funcionales (`RF-001` a `RF-014`) y los Casos de Uso (`CU-01` a `CU-14`).

---

### SEC-01: Registro y Gestión de Empleados
- **Actor Principal**: Administrador
- **Controlador API**: `UsuarioController` | **Servicio**: `UsuarioService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Frontend Web
    participant API as UsuarioController
    participant Svc as UsuarioService
    participant DB as Base de Datos

    Admin->>UI: Ingresa datos nuevo empleado (doc, correo, usuario, clave, rol)
    UI->>API: POST /api/v1/admin/empleados
    API->>Svc: registrarEmpleado(datos)
    Svc->>DB: SELECT id_empleado FROM empleado WHERE doc = ? OR correo = ? OR usuario = ?
    alt Datos ya existentes
        DB-->>Svc: Registro coincidente encontrado
        Svc-->>API: ConflictException("Datos duplicados")
        API-->>UI: 409 Conflict ("Identificación o correo en uso")
        UI-->>Admin: Muestra error de duplicidad
    else Datos únicos
        DB-->>Svc: Vacío (sin duplicados)
        Svc->>Svc: Generar hash Argon2id(password)
        Svc->>DB: INSERT INTO empleado (nombres, apellidos, num_identificacion, correo, nombre_usuario, password_hash, id_rol, estado, fecha_ingreso)
        DB-->>Svc: 201 Created (id_empleado)
        Svc-->>API: EmpleadoDTO
        API-->>UI: 201 Created + Datos empleado
        UI-->>Admin: Notificación de creación exitosa
    end
```

---

### SEC-02: Autenticación y Control de Sesión
- **Actor Principal**: Empleado
- **Controlador API**: `AuthController` | **Servicio**: `AuthService`

```mermaid
sequenceDiagram
    autonumber
actor Emp as Empleado
    participant UI as Interfaz Login
    participant API as AuthController
    participant Svc as AuthService
    participant DB as Base de Datos

    Emp->>UI: Ingresa usuario/correo y contraseña
    UI->>API: POST /api/v1/auth/login
    API->>Svc: autenticar(usuario, password)
    Svc->>DB: SELECT * FROM empleado WHERE usuario = ? OR correo = ?
    alt Empleado no encontrado
        DB-->>Svc: NULL
        Svc-->>API: AuthException("Credenciales inválidas")
        API-->>UI: 401 Unauthorized
        UI-->>Emp: "Usuario o contraseña incorrectos"
    else Empleado existe
        DB-->>Svc: Datos empleado (password_hash, estado, id_rol)
        Svc->>Svc: Verificar Hash(password, password_hash)
        alt Password incorrecto
            Svc-->>API: AuthException("Credenciales inválidas")
            API-->>UI: 401 Unauthorized
            UI-->>Emp: "Usuario o contraseña incorrectos"
        else Password correcto
            alt Cuenta inactiva
                Svc-->>API: ForbiddenException("Usuario inactivo")
                API-->>UI: 403 Forbidden ("Cuenta deshabilitada")
                UI-->>Emp: Notificación de cuenta inactiva
            else Cuenta activa
                Svc->>Svc: Generar JWT (id_empleado, rol, exp)
                Svc-->>API: TokenDTO + Rol
                API-->>UI: 200 OK { token, rol, redirect }
                UI-->>Emp: Redirección al panel del rol (Admin / Mesero / Caja)
            end
        end
    end
```

---

### SEC-03: Recuperación Segura de Contraseña
- **Actor Principal**: Empleado
- **Controlador API**: `PasswordResetController` | **Servicio**: `PasswordResetService`

```mermaid
sequenceDiagram
    autonumber
actor Emp as Empleado
    participant UI as Interfaz Recuperación
    participant API as PasswordResetController
    participant Svc as PasswordResetService
    participant Mail as Servidor de Correo
    participant DB as Base de Datos

    Emp->>UI: Solicita restablecimiento ingresando correo
    UI->>API: POST /api/v1/auth/forgot-password
    API->>Svc: solicitarRecuperacion(correo)
    Svc->>DB: SELECT id_empleado FROM empleado WHERE correo = ?
    opt Correo registrado
        Svc->>Svc: Generar Token Criptográfico (TTL 15 min)
        Svc->>DB: INSERT/UPDATE password_reset_tokens (correo, token, expires_at)
        Svc->>Mail: Enviar correo con enlace y token
    end
    API-->>UI: 200 OK ("Si el correo existe, se ha enviado un enlace")
    UI-->>Emp: Instrucciones en pantalla

    Emp->>UI: Hace clic en enlace, ingresa nueva contraseña
    UI->>API: POST /api/v1/auth/reset-password
    API->>Svc: resetearClave(token, nuevaClave)
    Svc->>DB: SELECT * FROM password_reset_tokens WHERE token = ? AND expires_at > NOW()
    alt Token válido
        Svc->>Svc: Hash(nuevaClave)
        Svc->>DB: UPDATE empleado SET password_hash = ? WHERE correo = ?
        Svc->>DB: DELETE FROM password_reset_tokens WHERE token = ?
        API-->>UI: 200 OK ("Contraseña actualizada exitosamente")
        UI-->>Emp: Redirección a Login
    else Token vencido o inválido
        API-->>UI: 400 Bad Request ("Token inválido o expirado")
        UI-->>Emp: Notificación de error
    end
```

---

### SEC-04: Gestión de Mesas y Salón
- **Actor Principal**: Administrador
- **Controlador API**: `MesaController` | **Servicio**: `MesaService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Panel Mesas
    participant API as MesaController
    participant Svc as MesaService
    participant DB as Base de Datos

    Admin->>UI: Define número mesa, capacidad y ubicación
    UI->>API: POST /api/v1/mesas
    API->>Svc: crearMesa(datos)
    Svc->>DB: SELECT id_mesa FROM mesa WHERE numero_mesa = ?
    alt Número de mesa ya existe
        DB-->>Svc: Registro existente
        API-->>UI: 409 Conflict ("Número de mesa ya registrado")
        UI-->>Admin: Muestra error
    else Número disponible
        DB-->>Svc: Vacío
        Svc->>DB: INSERT INTO mesa (numero_mesa, capacidad, ubicacion, estado) VALUES (?, ?, ?, 'disponible')
        DB-->>Svc: 201 Created
        API-->>UI: 201 Created + MesaDTO
        UI-->>Admin: Actualiza mapa de salón
    end
```

---

### SEC-05: Gestión de Menú y Catálogo
- **Actor Principal**: Administrador
- **Controlador API**: `MenuController` | **Servicio**: `MenuService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Gestión de Menú
    participant API as MenuController
    participant Svc as MenuService
    participant DB as Base de Datos

    Admin->>UI: Crea/edita producto (nombre, precio, categoría, disponible)
    UI->>API: POST /api/v1/productos
    API->>Svc: guardarProducto(datos)
    Svc->>DB: SELECT id_categoria FROM categoria WHERE id_categoria = ? AND activa = true
    alt Categoría inválida
        API-->>UI: 400 Bad Request ("Categoría no encontrada o inactiva")
    else Categoría válida
        Svc->>DB: INSERT INTO producto (nombre, precio, id_categoria, disponible)
        DB-->>Svc: 201 Created (id_producto)
        API-->>UI: 201 Created + ProductoDTO
        UI-->>Admin: Producto agregado a la carta
    end
```

---

### SEC-06: Gestión de Insumos y Recetas
- **Actor Principal**: Administrador
- **Controlador API**: `RecetaController` | **Servicio**: `RecetaService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Fichas Técnicas
    participant API as RecetaController
    participant Svc as RecetaService
    participant DB as Base de Datos

    Admin->>UI: Asigna insumo y cantidad_requerida a un producto
    UI->>API: POST /api/v1/productos/{id}/receta
    API->>Svc: configurarIngrediente(idProducto, idInsumo, cantidad)
    Svc->>DB: SELECT * FROM producto_insumo WHERE id_producto = ? AND id_insumo = ?
    alt Insumo ya en receta
        Svc->>DB: UPDATE producto_insumo SET cantidad_requerida = ?
    else Nuevo ingrediente
        Svc->>DB: INSERT INTO producto_insumo (id_producto, id_insumo, cantidad_requerida)
    end
    DB-->>Svc: OK
    API-->>UI: 200 OK ("Receta actualizada")
    UI-->>Admin: Visualiza composición técnica
```

---

### SEC-07: Gestión de Proveedores y Compras
- **Actor Principal**: Administrador
- **Controlador API**: `CompraController` | **Servicio**: `CompraService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Módulo Compras
    participant API as CompraController
    participant Svc as CompraService
    participant DB as Base de Datos

    Admin->>UI: Ingresa factura proveedor y lista de insumos comprados
    UI->>API: POST /api/v1/compras
    API->>Svc: registrarCompra(factura, idProveedor, detalles)
    Svc->>DB: BEGIN TRANSACTION
    Svc->>DB: INSERT INTO compra (numero_factura, total, id_proveedor, id_empleado)
    DB-->>Svc: id_compra generado
    loop Por cada insumo en detalles
        Svc->>DB: INSERT INTO detalle_compra (id_compra, id_insumo, cantidad, precio, subtotal)
        Svc->>DB: UPDATE insumo SET stock_actual = stock_actual + cantidad WHERE id_insumo = ?
    end
    Svc->>DB: COMMIT TRANSACTION
    API-->>UI: 201 Created ("Compra ingresada y stock actualizado")
    UI-->>Admin: Confirmación y nuevo inventario visible
```

---

### SEC-08: Toma y Gestión de Pedidos
- **Actor Principal**: Mesero
- **Controlador API**: `PedidoController` | **Servicio**: `PedidoService`

```mermaid
sequenceDiagram
    autonumber
actor Mesero as Mesero
    participant UI as POS Móvil/Tablet
    participant API as PedidoController
    participant Svc as PedidoService
    participant DB as Base de Datos

    Mesero->>UI: Selecciona mesa disponible y añade productos con notas
    UI->>API: POST /api/v1/pedidos
    API->>Svc: crearPedido(idMesa, idMesero, items)
    Svc->>DB: BEGIN TRANSACTION
    Svc->>DB: SELECT estado FROM mesa WHERE id_mesa = ? FOR UPDATE
    alt Mesa no disponible
        Svc->>DB: ROLLBACK
        API-->>UI: 409 Conflict ("Mesa ocupada por otra orden")
        UI-->>Mesero: Error de asignación
    else Mesa disponible
        Svc->>DB: INSERT INTO pedido (codigo_pedido, estado, id_mesa, id_mesero) VALUES (?, 'abierto', ?, ?)
        DB-->>Svc: id_pedido
        Svc->>DB: UPDATE mesa SET estado = 'ocupada' WHERE id_mesa = ?
        loop Por cada producto solicitado
            Svc->>DB: SELECT precio FROM producto WHERE id_producto = ?
            Svc->>DB: INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, subtotal, observaciones)
            Svc->>DB: SELECT id_insumo, cantidad_requerida FROM producto_insumo WHERE id_producto = ?
            loop Por cada insumo de la receta
                Svc->>DB: UPDATE insumo SET stock_actual = stock_actual - (cantidad * cantidad_requerida) WHERE id_insumo = ?
            end
        end
        Svc->>DB: UPDATE pedido SET subtotal = ?, total = ? WHERE id_pedido = ?
        Svc->>DB: COMMIT TRANSACTION
        API-->>UI: 201 Created + PedidoDTO
        UI-->>Mesero: Comanda enviada exitosamente
    end
```

---

### SEC-09: Monitoreo en Vivo de Mesas y Pedidos
- **Actor Principal**: Mesero/Admin
- **Controlador API**: `SalondController` | **Servicio**: `SalonService`

```mermaid
sequenceDiagram
    autonumber
actor Usuario as Mesero / Admin
    participant UI as Monitor Salón
    participant API as SalonController
    participant Svc as SalonService
    participant DB as Base de Datos

    Usuario->>UI: Accede a vista general de salón
    UI->>API: GET /api/v1/salon/mesas-activas
    API->>Svc: obtenerEstadoSalón()
    Svc->>DB: SELECT m.*, p.codigo_pedido, p.fecha_hora_apertura, p.total, e.nombres as mesero FROM mesa m LEFT JOIN pedido p ON m.id_mesa = p.id_mesa AND p.estado IN ('abierto', 'en_cuenta') LEFT JOIN empleado e ON p.id_mesero = e.id_empleado
    DB-->>Svc: Listado de mesas y comandas activas
    Svc-->>API: MapaSalonDTO
    API-->>UI: 200 OK + JSON
    UI-->>Usuario: Renderiza plano con semáforo de colores
```

---

### SEC-10: Facturación y Liquidación de Pagos
- **Actor Principal**: Cajero
- **Controlador API**: `PagoController` | **Servicio**: `PagoService`

```mermaid
sequenceDiagram
    autonumber
actor Cajero as Cajero
    participant UI as Terminal Caja
    participant API as PagoController
    participant Svc as PagoService
    participant DB as Base de Datos

    Cajero->>UI: Selecciona pedido en_cuenta e ingresa pago (método, propina, cliente)
    UI->>API: POST /api/v1/pagos
    API->>Svc: procesarPago(idPedido, metodo, propina, clienteData)
    Svc->>DB: BEGIN TRANSACTION
    Svc->>DB: SELECT * FROM pedido WHERE id_pedido = ? AND estado = 'en_cuenta' FOR UPDATE
    Svc->>Svc: Calcular Subtotal, Impoconsumo (8%), Propina (10%), Total
    Svc->>DB: INSERT INTO pago (numero_comprobante, tipo_comprobante, metodo_pago, subtotal, impoconsumo, propina, total_pagado, monto_efectivo, monto_electronico, id_pedido, id_cajero, cliente_documento, cliente_nombre)
    Svc->>DB: UPDATE pedido SET estado = 'pagado', fecha_hora_cierre = NOW() WHERE id_pedido = ?
    Svc->>DB: UPDATE mesa SET estado = 'disponible' WHERE id_mesa = (SELECT id_mesa FROM pedido WHERE id_pedido = ?)
    Svc->>DB: COMMIT TRANSACTION
    API-->>UI: 201 Created + ComprobanteDTO
    UI-->>Cajero: Comprobante generado y mesa liberada
```

---

### SEC-11: Arqueo de Caja e Historial
- **Actor Principal**: Cajero/Admin
- **Controlador API**: `CajaController` | **Servicio**: `CajaService`

```mermaid
sequenceDiagram
    autonumber
actor Usuario as Cajero / Admin
    participant UI as Vista Arqueo
    participant API as CajaController
    participant Svc as CajaService
    participant DB as Base de Datos

    Usuario->>UI: Solicita balance de turno / Arqueo
    UI->>API: GET /api/v1/caja/arqueo-turno
    API->>Svc: calcularArqueo(idCajero, fecha)
    Svc->>DB: SELECT metodo_pago, SUM(total_pagado) as total, COUNT(*) as cantidad FROM pago WHERE id_cajero = ? AND DATE(fecha_pago) = CURDATE() GROUP BY metodo_pago
    DB-->>Svc: Totales discriminados por efectivo, datáfono y transferencias
    Svc-->>API: ArqueoDTO
    API-->>UI: 200 OK + Totales de caja
    UI-->>Usuario: Muestra reporte de cuadre de caja
```

---

### SEC-12: Generación de Reportes Financieros
- **Actor Principal**: Administrador
- **Controlador API**: `ReporteController` | **Servicio**: `ReporteService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Dashboard BI
    participant API as ReporteController
    participant Svc as ReporteService
    participant DB as Base de Datos

    Admin->>UI: Selecciona reporte (ventas por periodo / productos top)
    UI->>API: GET /api/v1/reportes/ventas?desde=2026-10-01&hasta=2026-10-31
    API->>Svc: generarReporteVentas(fechaInicio, fechaFin)
    Svc->>DB: SELECT pr.nombre_producto, SUM(dp.cantidad) as total_unidades, SUM(dp.subtotal) as ingresos FROM detalle_pedido dp JOIN pedido p ON dp.id_pedido = p.id_pedido JOIN producto pr ON dp.id_producto = pr.id_producto WHERE p.estado = 'pagado' AND p.fecha_hora_apertura BETWEEN ? AND ? GROUP BY pr.id_producto ORDER BY total_unidades DESC
    DB-->>Svc: Dataset analítico
    Svc-->>API: ReporteDTO
    API-->>UI: 200 OK + Métricas
    UI-->>Admin: Despliega gráficos interactivos
```

---

### SEC-13: Exportación de Reportes
- **Actor Principal**: Administrador
- **Controlador API**: `ExportController` | **Servicio**: `ExportService`

```mermaid
sequenceDiagram
    autonumber
actor Admin as Administrador
    participant UI as Dashboard BI
    participant API as ExportController
    participant Svc as ExportService

    Admin->>UI: Presiona "Descargar PDF / Excel"
    UI->>API: GET /api/v1/reportes/exportar?tipo=pdf&reporteId=ventas-mes
    API->>Svc: compilarDocumento(reporteId, formato)
    Svc->>Svc: Renderizar plantilla con membrete y tablas
    Svc-->>API: Stream binario (application/pdf)
    API-->>UI: 200 OK + Content-Disposition attachment
    UI-->>Admin: Descarga archivo localmente
```

---

### SEC-14: Predicción de Demanda con IA
- **Actor Principal**: Administrador/Cron
- **Controlador API**: `AIController` | **Servicio**: `PredictionService`

```mermaid
sequenceDiagram
    autonumber
actor Actor as Admin / Tarea Programada
    participant API as AIController
    participant Svc as PredictionService
    participant ML as Motor Predictivo IA
    participant DB as Base de Datos

    Actor->>API: POST /api/v1/ia/generar-prediccion
    API->>Svc: ejecutarModeloDemanda()
    Svc->>DB: SELECT i.id_insumo, i.nombre_insumo, i.stock_actual, SUM(dp.cantidad * pi.cantidad_requerida) as consumo_historico FROM insumo i JOIN producto_insumo pi ON i.id_insumo = pi.id_insumo JOIN detalle_pedido dp ON pi.id_producto = dp.id_producto JOIN pedido p ON dp.id_pedido = p.id_pedido WHERE p.estado = 'pagado' AND p.fecha_hora_apertura >= NOW() - INTERVAL 14 DAY GROUP BY i.id_insumo
    DB-->>Svc: Histórico de consumo por ingrediente
    Svc->>ML: pronosticarConsumo(datasetHistorico, horizonte=7)
    ML->>ML: Regresión / Promedio Ponderado por Día
    ML-->>Svc: { consumo_estimado, stock_recomendado, nivel_riesgo }
    loop Para cada insumo evaluado
        Svc->>DB: INSERT INTO prediccion_ia (id_insumo, horizonte_dias, consumo_estimado, stock_recomendado, nivel_riesgo, estado)
    end
    API-->>Actor: 200 OK ("Predicciones calculadas y alertas emitidas")
```

---
