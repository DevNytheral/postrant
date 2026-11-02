---
id: DOC-010
titulo: "Especificación de Requerimientos Funcionales (RF)"
version: 2.0.0
fecha: 2026-11-02
tags: [requisitos, rf, funcional, gherkin]
---

# Requerimientos Funcionales del Sistema PostRant

A continuación se detallan los 14 Requerimientos Funcionales del sistema, normalizados y alineados 1 a 1 con los Casos de Uso (`CU-01` a `CU-14`) y Diagramas de Secuencia (`SEC-01` a `SEC-14`).

---

### RF-001: Registro y Gestión de Empleados
- **Módulo**: [[matriz_rbac|Autenticación y Seguridad]]
- **Actor Principal**: Administrador
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir al Administrador registrar nuevos empleados asignando nombres, apellidos, documento de identidad único, teléfono, correo electrónico único, nombre de usuario único, contraseña segura y asignación de un rol (`Administrador`, `Mesero`, `Cajero`). Asimismo, debe permitir actualizar datos personales y realizar la inactivación lógica (desactivar cuenta) cuando un empleado finalice labores.
- **Reglas de Negocio / Restricciones**:
  - No se permiten documentos, correos o nombres de usuario duplicados en el sistema.
  - La contraseña debe cifrarse con un algoritmo hash seguro (Argon2id o Bcrypt) con factor de costo adecuado; nunca se almacena en texto plano.
  - Un empleado con transacciones históricas (pedidos o cobros) no puede ser eliminado físicamente de la base de datos (solo borrado lógico: `estado = inactivo`).
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Registro exitoso de un mesero
    Dado que el Administrador ha iniciado sesión y se encuentra en el formulario de empleados
    Cuando ingresa documento "1018456789", correo "mesero1@postrant.com", rol "Mesero" y credenciales válidas
    Entonces el sistema almacena el registro en estado "activo", aplica el hash a la contraseña y retorna confirmación 201 Created.
  ```

---

### RF-002: Autenticación y Control de Sesión
- **Módulo**: Autenticación y Seguridad
- **Actor Principal**: Empleado (Administrador, Mesero, Cajero)
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir el ingreso seguro de los empleados mediante usuario/correo y contraseña. Debe verificar que las credenciales coincidan, que la cuenta se encuentre en estado `activo`, generar un token de sesión seguro (JWT / Laravel Sanctum) y redirigir al panel correspondiente según el rol asignado.
- **Reglas de Negocio / Restricciones**:
  - En caso de credenciales inválidas, el mensaje de error debe ser genérico ("Credenciales inválidas") sin revelar si falló el usuario o la contraseña.
  - Si la cuenta tiene `estado = inactivo`, el acceso debe denegarse de inmediato con el mensaje "Usuario inactivo, contacte al administrador".
  - Tras 5 intentos fallidos consecutivos de inicio de sesión, la cuenta se bloqueará temporalmente por 15 minutos.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Inicio de sesión válido
    Dado un empleado activo con rol "Cajero"
    Cuando envía su usuario y contraseña correcta
    Entonces el sistema responde con un token de acceso JWT y redirige a la vista de Caja.
  ```

---

### RF-003: Recuperación Segura de Contraseña
- **Módulo**: Autenticación y Seguridad
- **Actor Principal**: Empleado
- **Prioridad**: Media
- **Descripción**: El sistema debe permitir a cualquier empleado solicitar el restablecimiento de su clave en caso de olvido mediante el envío de un enlace o código de un solo uso (OTP) a su correo registrado.
- **Reglas de Negocio / Restricciones**:
  - El token de restablecimiento debe ser criptográficamente seguro, expirar a los 15 minutos y quedar invalidado inmediatamente tras su uso.
  - La nueva contraseña debe ser diferente a la anterior y cumplir con longitud mínima de 8 caracteres.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Cambio exitoso de contraseña olvidada
    Dado un token de recuperación válido enviado al correo del empleado
    Cuando el usuario ingresa su nueva contraseña y la confirma correctamente
    Entonces el sistema actualiza el hash en la BD e invalida el token utilizado.
  ```

---

### RF-004: Gestión de Mesas y Distribución de Salón
- **Módulo**: Administración de Salón
- **Actor Principal**: Administrador
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir al Administrador crear, modificar, reubicar e inactivar mesas físicas del restaurante, registrando número de mesa único, capacidad de personas, ubicación física (ej. Salón Principal, Terraza, Barra) y monitoreando su estado (`disponible`, `ocupada`, `reservada`, `mantenimiento`).
- **Reglas de Negocio / Restricciones**:
  - El número de mesa debe ser estrictamente único dentro del establecimiento.
  - No se puede eliminar ni pasar a mantenimiento una mesa que tenga un pedido en estado `abierto` o `en_cuenta`.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Creación de nueva mesa
    Dado que el Administrador ingresa el número "15", capacidad "4 personas", ubicación "Terraza"
    Cuando guarda la configuración
    Entonces el sistema registra la mesa en la base de datos con estado inicial "disponible".
  ```

---

### RF-005: Gestión de Categorías y Menú (Productos)
- **Módulo**: Menú y Catálogo
- **Actor Principal**: Administrador
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir al Administrador administrar el catálogo de venta: crear categorías (Entradas, Platos Fuertes, Bebidas, etc.) y registrar productos con nombre, descripción, precio de venta al público, categoría asignada y estado de disponibilidad (`true`/`false`).
- **Reglas de Negocio / Restricciones**:
  - El precio del producto debe ser mayor a cero.
  - Si un producto es marcado como no disponible (`disponible = false`), los meseros no podrán seleccionarlo para nuevas comandas.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Actualización de precio de un plato
    Dado un producto existente "Hamburguesa Clásica" con precio $22.000
    Cuando el Administrador edita su precio a $25.000
    Entonces el nuevo precio se aplica a futuros pedidos sin alterar el subtotal de pedidos pasados.
  ```

---

### RF-006: Gestión de Insumos y Recetas (Fichas Técnicas)
- **Módulo**: Inventario y Producción
- **Actor Principal**: Administrador
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir registrar y controlar las materias primas (insumos) con su unidad de medida (g, ml, und, kg), stock actual, stock mínimo de seguridad y costo unitario. Asimismo, debe permitir vincular cada producto del menú con sus insumos requeridos (receta en `PRODUCTO_INSUMO`) para el cálculo de explosión de materiales.
- **Reglas de Negocio / Restricciones**:
  - Un producto puede componerse de 1 a N insumos.
  - Cuando el stock actual de un insumo caiga por debajo de su `stock_minimo`, el sistema debe emitir una alerta visual en el panel administrativo.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Configuración de receta de un producto
    Dado el producto "Limonada Natural" y los insumos "Limón" y "Azúcar"
    Cuando el Administrador asigna 3 unidades de Limón y 30 gramos de Azúcar a la receta
    Entonces el sistema registra la composición en la tabla de relación de recetas.
  ```

---

### RF-007: Gestión de Proveedores y Compras de Abastecimiento
- **Módulo**: Compras y Proveedores
- **Actor Principal**: Administrador
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir registrar proveedores (NIT, Razón Social, teléfono, correo) y gestionar las órdenes de compra de insumos recibidas. Cada compra registrará la fecha, número de factura del proveedor, empleado que recibe y el detalle de insumos adquiridos (cantidad y costo unitario), aumentando de inmediato el inventario físico en bodega.
- **Reglas de Negocio / Restricciones**:
  - La transacción de compra debe ser atómica: si se guarda la cabecera de la compra, se guardan los renglones y se incrementa el `stock_actual` de cada insumo.
  - El costo total de la compra debe ser igual a la sumatoria de los subtotales de sus detalles.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Ingreso de factura de insumos
    Dado un proveedor "Distribuidora Lácteos SAS" y el insumo "Queso Mozzarella" con stock actual 5 kg
    Cuando el Administrador registra una compra de 10 kg con factura "FAC-9821"
    Entonces el sistema crea la compra, los detalles y actualiza el stock del insumo a 15 kg.
  ```

---

### RF-008: Toma y Gestión de Pedidos (Comandas)
- **Módulo**: Operación de Salón / POS
- **Actor Principal**: Mesero
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir al Mesero abrir un nuevo pedido asociándolo a una mesa disponible y agregar productos indicando cantidades y notas especiales de preparación ("sin cebolla", "término medio"). El sistema calcula los subtotales automáticamente y cambia el estado de la mesa a `ocupada`.
- **Reglas de Negocio / Restricciones**:
  - No se puede abrir un pedido nuevo en una mesa que ya tenga un pedido en estado `abierto` o `en_cuenta`.
  - El precio unitario del producto se congela en el `detalle_pedido` al momento de la orden (precio histórico), protegiendo la transacción ante futuros cambios de precio en el menú.
  - Al confirmarse el pedido, el sistema descuenta automáticamente los insumos correspondientes del inventario según las recetas activas.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Registro de comanda por mesero
    Dado que la Mesa 4 está en estado "disponible"
    Cuando el Mesero abre el pedido y agrega 2 "Pizzas Medianas" con nota "sin orégano"
    Entonces el sistema crea el pedido en estado "abierto", la Mesa 4 pasa a "ocupada" y se descuenta la masa y queso del stock.
  ```

---

### RF-009: Monitoreo en Vivo de Mesas y Pedidos
- **Módulo**: Operación de Salón / POS
- **Actor Principal**: Mesero, Administrador
- **Prioridad**: Media
- **Descripción**: El sistema debe proveer una vista gráfica interactiva del mapa de mesas del restaurante, indicando con códigos de colores el estado de cada mesa (`disponible`, `ocupada`, `en_cuenta`), el tiempo transcurrido desde la apertura del pedido y el mesero responsable.
- **Reglas de Negocio / Restricciones**:
  - La vista debe actualizarse de manera reactiva ante cualquier cambio realizado por otros empleados.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Consulta visual del salón
    Dado que el Mesero ingresa a la vista del mapa de salón
    Cuando observa la interfaz
    Entonces visualiza las mesas ocupadas en rojo, disponibles en verde y el total acumulado de cada orden activa.
  ```

---

### RF-010: Facturación y Liquidación de Pagos
- **Módulo**: Caja y Facturación
- **Actor Principal**: Cajero
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir al Cajero recibir un pedido solicitado para cobro (`en_cuenta`), liquidar la cuenta aplicando el cálculo del Impuesto Nacional al Consumo (8%), calcular la sugerencia de propina voluntaria (10%), registrar el método de pago (Efectivo, Tarjeta Débito, Tarjeta Crédito, Transferencia Digital o Mixto), recibir datos fiscales del cliente si los solicita y generar el comprobante final de pago.
- **Reglas de Negocio / Restricciones**:
  - El pago extingue el pedido: el `pedido.estado` pasa a `pagado` y la `mesa.estado` se libera automáticamente a `disponible`.
  - En pagos en efectivo, el sistema debe calcular el cambio o devuelta automáticamente.
  - Una vez registrado el pago, este no puede ser editado ni eliminado (integridad contable inmutable).
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Cobro exitoso de cuenta en efectivo
    Dado un pedido en estado "en_cuenta" con subtotal $100.000, impoconsumo $8.000 y propina $10.000 (Total: $118.000)
    Cuando el Cajero registra el pago en efectivo recibiendo $120.000
    Entonces el sistema registra el pago, calcula cambio de $2.000, cierra el pedido y libera la mesa.
  ```

---

### RF-011: Arqueo de Caja e Historial de Transacciones
- **Módulo**: Caja y Facturación
- **Actor Principal**: Cajero, Administrador
- **Prioridad**: Alta
- **Descripción**: El sistema debe permitir al Cajero consultar todas las transacciones realizadas durante su turno activo y generar el reporte de arqueo o cierre de caja (total cobrado discriminado por método de pago: efectivo, datafono, transferencias). El Administrador puede consultar el histórico general de pagos filtrando por fecha, empleado o número de factura.
- **Reglas de Negocio / Restricciones**:
  - El cajero solo puede ver los pagos generados bajo su propio identificador de empleado en el turno actual; el administrador tiene visibilidad total.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Cierre de turno de caja
    Dado un cajero con 15 transacciones registradas en su sesión
    Cuando solicita el cierre de caja
    Entonces el sistema consolida el total en efectivo, tarjetas y emite el resumen de arqueo.
  ```

---

### RF-012: Generación de Reportes y Analítica de Ventas
- **Módulo**: Reportes y Business Intelligence
- **Actor Principal**: Administrador
- **Prioridad**: Media
- **Descripción**: El sistema debe permitir al Administrador generar tableros y reportes estadísticos consolidados: volumen de ventas por rango de fechas (diario, semanal, mensual), platos más vendidos (análisis de popularidad), horas de mayor afluencia y rendimiento en ventas por cada mesero.
- **Reglas de Negocio / Restricciones**:
  - Los reportes se generan a partir de pedidos en estado `pagado`, excluyendo cancelaciones.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Reporte de platos más vendidos del mes
    Dado un histórico de 500 pedidos pagados en el mes
    Cuando el Administrador selecciona el reporte de ventas por producto
    Entonces el sistema muestra el ranking ordenado por cantidad vendida e ingresos totales generados.
  ```

---

### RF-013: Exportación y Consulta Histórica de Reportes
- **Módulo**: Reportes y Business Intelligence
- **Actor Principal**: Administrador
- **Prioridad**: Baja
- **Descripción**: El sistema debe permitir exportar los reportes generados a formatos estándar portables: PDF (para impresión o archivo documental) y CSV/Excel (para análisis de datos o contabilidad externa).
- **Reglas de Negocio / Restricciones**:
  - El documento exportado debe incluir membrete del restaurante, fecha de generación y usuario que emitió el informe.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Exportación de informe a PDF
    Dado un reporte de ventas filtrado entre dos fechas
    Cuando el Administrador presiona "Exportar a PDF"
    Entonces el sistema descarga el archivo binario maquetado con gráficos y tablas de resumen.
  ```

---

### RF-014: Predicción de Consumo y Recomendación de Stock (IA)
- **Módulo**: Inteligencia Artificial y Abastecimiento
- **Actor Principal**: Administrador
- **Prioridad**: Media
- **Descripción**: El sistema debe incorporar un modelo predictivo que analice el histórico de ventas y mermas para pronosticar el consumo estimado de cada insumo en un horizonte de tiempo configurable (7, 15 o 30 días), clasificando el nivel de riesgo de desabastecimiento (`Bajo`, `Medio`, `Crítico`) y recomendando la cantidad exacta de stock a comprar a los proveedores.
- **Reglas de Negocio / Restricciones**:
  - La recomendación se almacena en la tabla `prediccion_ia` con fecha de cálculo, consumo proyectado y observaciones generadas por el algoritmo.
  - La predicción requiere como mínimo un historial previo de 14 días de datos de ventas reales para ofrecer resultados confiables.
- **Criterio de Aceptación (Gherkin)**:
  ```gherkin
  Escenario: Generación de sugerencia de compra con IA
    Dado que el insumo "Carne de Res" tiene un stock de 8 kg y el histórico proyecta un consumo de 35 kg para el próximo fin de semana
    Cuando se ejecuta el proceso analítico de predicción
    Entonces el sistema marca nivel de riesgo "Crítico" y recomienda comprar 27 kg adicionales.
  ```
