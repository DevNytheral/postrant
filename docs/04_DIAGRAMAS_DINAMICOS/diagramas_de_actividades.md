---
id: DOC-041
titulo: "Diagramas de Actividades del Sistema PostRant (UML)"
version: 2.0.0
fecha: 2026-11-02
tags: [uml, actividades, procesos, flujos, mermaid]
---

# Diagramas de Actividades del Sistema PostRant

A continuación se presentan los **14 Diagramas de Actividades en Mermaid.js**, correspondientes de forma unívoca a los 14 Casos de Uso (`CU-01` a `CU-14`) y Requisitos Funcionales (`RF-001` a `RF-014`). Cada diagrama modela la lógica procedural, las bifurcaciones condicionales y los flujos alternativos:

---

### ACT-01: Registro y Gestión de Empleados (Asociado a [[CU-01_registro_empleado|CU-01]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> SelOpcion[Administrador selecciona Registrar Empleado]
    SelOpcion --> IngresarDatos[Ingresar: nombres, doc, correo, usuario, contraseña, rol]
    IngresarDatos --> ValidarVacios{¿Campos completos?}
    ValidarVacios -- No --> ErrorCampos[Mostrar: Campos requeridos faltantes]
    ErrorCampos --> IngresarDatos
    ValidarVacios -- Sí --> ValidarUnicidad{¿Doc, correo o usuario duplicados?}
    ValidarUnicidad -- Sí --> ErrorDuplicado[Mostrar: El dato ya se encuentra registrado]
    ErrorDuplicado --> IngresarDatos
    ValidarUnicidad -- No --> ValidarClave{¿Contraseña cumple seguridad?}
    ValidarClave -- No --> ErrorClave[Mostrar: Contraseña no cumple criterios]
    ErrorClave --> IngresarDatos
    ValidarClave -- Sí --> HashClave[Generar hash criptográfico de contraseña]
    HashClave --> PersistirEmpleado[Guardar registro en tabla empleado con estado activo]
    PersistirEmpleado --> NotificarExito[Mostrar confirmación y actualizar lista]
    NotificarExito --> Fin([Fin])
```

---

### ACT-02: Autenticación y Control de Sesión (Asociado a [[CU-02_autenticacion_sesion|CU-02]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> AccesoLogin[Empleado accede a pantalla de login]
    AccesoLogin --> IngresarCredenciales[Ingresar usuario/correo y contraseña]
    IngresarCredenciales --> ValidarUsuario{¿Usuario o correo existe?}
    ValidarUsuario -- No --> ErrorAuth[Mostrar: Credenciales inválidas e incrementar fallo]
    ErrorAuth --> MaxIntentos{¿>= 5 fallos consecutivos?}
    MaxIntentos -- Sí --> Bloquear[Bloquear temporalmente cuenta por 15 min]
    Bloquear --> Fin([Fin])
    MaxIntentos -- No --> IngresarCredenciales
    ValidarUsuario -- Sí --> ValidarPass{¿Contraseña coincide con hash?}
    ValidarPass -- No --> ErrorAuth
    ValidarPass -- Sí --> ValidarEstado{¿Cuenta en estado activo?}
    ValidarEstado -- No --> ErrorInactivo[Mostrar: Cuenta inactiva, contacte a admin]
    ErrorInactivo --> Fin
    ValidarEstado -- Sí --> GenerarToken[Generar token JWT con rol y permisos]
    GenerarToken --> RedirigirRol{Identificar Rol}
    RedirigirRol -- Administrador --> PanelAdmin[Redirigir a Panel de Administración]
    RedirigirRol -- Mesero --> PanelMesero[Redirigir a Monitor de Salón]
    RedirigirRol -- Cajero --> PanelCaja[Redirigir a Terminal de Caja]
    PanelAdmin --> Fin
    PanelMesero --> Fin
    PanelCaja --> Fin
```

---

### ACT-03: Recuperación Segura de Contraseña (Asociado a [[CU-03_recuperacion_contrasena|CU-03]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> Solicitar[Empleado selecciona ¿Olvidó su contraseña?]
    Solicitar --> IngresarCorreo[Ingresar correo electrónico corporativo]
    IngresarCorreo --> ValidarCorreo{¿Correo registrado?}
    ValidarCorreo -- No --> MensajeGenerico[Mostrar: Si el correo existe, se enviará enlace]
    MensajeGenerico --> Fin([Fin])
    ValidarCorreo -- Sí --> GenerarToken[Generar token criptográfico único con vigencia 15 min]
    GenerarToken --> EnviarEmail[Enviar correo con enlace seguro de restablecimiento]
    EnviarEmail --> ClicEnlace[Empleado hace clic en enlace recibido]
    ClicEnlace --> ValidarExpiracion{¿Token vigente?}
    ValidarExpiracion -- No --> ErrorVencido[Mostrar: El enlace ha expirado]
    ErrorVencido --> Fin
    ValidarExpiracion -- Sí --> IngresarNueva[Ingresar nueva contraseña y confirmación]
    IngresarNueva --> ValidarCoincidencia{¿Coinciden y es segura?}
    ValidarCoincidencia -- No --> ErrorPassword[Mostrar error de validación]
    ErrorPassword --> IngresarNueva
    ValidarCoincidencia -- Sí --> ActualizarHash[Calcular nuevo hash y actualizar en BD]
    ActualizarHash --> InvalidarToken[Eliminar token de restablecimiento]
    InvalidarToken --> NotificarLogin[Redirigir al login con éxito]
    NotificarLogin --> Fin
```

---

### ACT-04: Gestión de Mesas y Salón (Asociado a [[CU-04_gestion_mesas|CU-04]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> AccesoModulo[Administrador ingresa a Gestión de Mesas]
    AccesoModulo --> AccionMesa{¿Acción a realizar?}
    AccionMesa -- Crear Mesa --> DigitarMesa[Ingresar número, capacidad y ubicación]
    DigitarMesa --> ValidarNumero{¿Número ya existe?}
    ValidarNumero -- Sí --> ErrorMesa[Mostrar: Número de mesa duplicado]
    ErrorMesa --> DigitarMesa
    ValidarNumero -- No --> GuardarMesa[Registrar mesa con estado disponible]
    GuardarMesa --> Fin([Fin])
    AccionMesa -- Modificar Estado --> SelMesa[Seleccionar mesa existente]
    SelMesa --> ValidarOcupada{¿Mesa tiene pedido activo?}
    ValidarOcupada -- Sí --> ErrorNoModificable[Mostrar: No se puede alterar mesa con orden abierta]
    ErrorNoModificable --> Fin
    ValidarOcupada -- No --> CambiarEstado[Actualizar a mantenimiento o reubicar]
    CambiarEstado --> Fin
```

---

### ACT-05: Gestión de Menú, Categorías y Productos (Asociado a [[CU-05_gestion_menu_productos|CU-05]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> EntrarMenu[Administrador accede al Catálogo de Menú]
    EntrarMenu --> SeleccionarTipo{¿Qué desea gestionar?}
    SeleccionarTipo -- Categoría --> GestionCat[Crear o editar categoría de productos]
    GestionCat --> GuardarCat[Persistir categoría activa]
    GuardarCat --> Fin([Fin])
    SeleccionarTipo -- Producto --> FormProducto[Ingresar nombre, precio, descripción, categoría]
    FormProducto --> ValidarPrecio{¿Precio > 0 y categoría válida?}
    ValidarPrecio -- No --> ErrorProd[Mostrar: Datos inválidos en formulario]
    ErrorProd --> FormProducto
    ValidarPrecio -- Sí --> GuardarProd[Persistir producto con disponible = true]
    GuardarProd --> Fin
```

---

### ACT-06: Gestión de Insumos y Recetas (Fichas Técnicas) (Asociado a [[CU-06_gestion_insumos_recetas|CU-06]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> AccederFicha[Administrador accede a Fichas Técnicas / Recetas]
    AccederFicha --> SeleccionarPlato[Seleccionar producto del menú]
    SeleccionarPlato --> AgregarInsumo[Seleccionar materia prima e ingresar cantidad_requerida]
    AgregarInsumo --> ValidarExiste{¿Insumo ya asignado al plato?}
    ValidarExiste -- Sí --> ActualizarRenglon[Actualizar cantidad_requerida en receta]
    ValidarExiste -- No --> InsertarReceta[Crear registro en producto_insumo]
    ActualizarRenglon --> RecalcularCosto[Recalcular costo teórico del plato]
    InsertarReceta --> RecalcularCosto
    RecalcularCosto --> ConfirmarFicha[Guardar ficha técnica]
    ConfirmarFicha --> Fin([Fin])
```

---

### ACT-07: Gestión de Proveedores y Compras de Abastecimiento (Asociado a [[CU-07_gestion_proveedores_compras|CU-07]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> RecibirCompra[Administrador recibe insumos y factura comercial]
    RecibirCompra --> SeleccionarProv[Seleccionar proveedor registrado por NIT]
    SeleccionarProv --> DatosFactura[Ingresar número de factura y fecha de compra]
    DatosFactura --> CargarItems[Seleccionar insumo, cantidad recibida y costo unitario]
    CargarItems --> MasItems{¿Más insumos en factura?}
    MasItems -- Sí --> CargarItems
    MasItems -- No --> ValidarTotales[Validar sumatoria de subtotales]
    ValidarTotales --> IniciarTx[Iniciar transacción ACID en base de datos]
    IniciarTx --> GuardarCabecera[Insertar registro en tabla compra]
    GuardarCabecera --> GuardarDetalles[Insertar renglones en detalle_compra]
    GuardarDetalles --> SumarStock[Incrementar stock_actual de insumos en bodega]
    SumarStock --> ActualizarPromedio[Recalcular costo_unitario_promedio]
    ActualizarPromedio --> CommitTx[Confirmar COMMIT de transacción]
    CommitTx --> Fin([Fin])
```

---

### ACT-08: Toma y Gestión de Pedidos (Comandas) (Asociado a [[CU-08_toma_pedidos|CU-08]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> SelMesa[Mesero selecciona mesa en plano de salón]
    SelMesa --> ValidarDisp{¿Mesa disponible?}
    ValidarDisp -- No --> ComandaAbierta[Abrir comanda existente para adición]
    ValidarDisp -- Sí --> CrearPedido[Crear nuevo pedido en estado abierto]
    CrearPedido --> OcuparMesa[Cambiar mesa a estado ocupada]
    OcuparMesa --> AgregarPlatos[Mesero selecciona productos del catálogo]
    ComandaAbierta --> AgregarPlatos
    AgregarPlatos --> ValidarStockInsumo{¿Insumos disponibles en bodega?}
    ValidarStockInsumo -- No --> AlertaSinStock[Alerta: Ingredientes insuficientes]
    AlertaSinStock --> AgregarPlatos
    ValidarStockInsumo -- Sí --> AnotarItem[Añadir producto con cantidad y notas especiales]
    AnotarItem --> MasPlatos{¿Agregar más platos?}
    MasPlatos -- Sí --> AgregarPlatos
    MasPlatos -- No --> ConfirmarComanda[Mesero presiona Enviar Comanda]
    ConfirmarComanda --> GuardarDetallePedido[Insertar registros en detalle_pedido congelando precio]
    GuardarDetallePedido --> DescontarReceta[Descontar insumos automáticamente según recetas]
    DescontarReceta --> ActualizarSubtotal[Recalcular subtotal del pedido]
    ActualizarSubtotal --> NotificarCocina[Notificar comanda confirmada]
    NotificarCocina --> Fin([Fin])
```

---

### ACT-09: Monitoreo en Vivo de Mesas y Pedidos (Asociado a [[CU-09_monitoreo_mesas_pedidos|CU-09]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> AccesoMonitor[Usuario accede al Monitor de Salón]
    AccesoMonitor --> ConsultarMesas[Consultar mesas y comandas activas]
    ConsultarMesas --> RenderizarMapa[Renderizar plano visual con semáforo de estados]
    RenderizarMapa --> SeleccionMesa{¿Usuario selecciona una mesa?}
    SeleccionMesa -- No --> EsperarEvento[Mantener actualización en tiempo real]
    EsperarEvento --> ConsultarMesas
    SeleccionMesa -- Sí --> VerDetalle[Desplegar comanda: ítems consumidos, mesero y total]
    VerDetalle --> OpcionesComanda{¿Acción requerida?}
    OpcionesComanda -- Adicionar Ítems --> RedirigirToma[Ir a toma de comanda CU-08]
    OpcionesComanda -- Pedir Cuenta --> PasarEnCuenta[Cambiar pedido a estado en_cuenta]
    OpcionesComanda -- Solo Consultar --> VolverMapa[Volver a plano de salón]
    RedirigirToma --> Fin([Fin])
    PasarEnCuenta --> Fin
    VolverMapa --> Fin
```

---

### ACT-10: Facturación y Liquidación de Pagos (Asociado a [[CU-10_facturacion_pagos|CU-10]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> SelPedidoCaja[Cajero selecciona pedido en estado en_cuenta]
    SelPedidoCaja --> LiquidarCuenta[Calcular subtotal de productos]
    LiquidarCuenta --> CalcularImpoconsumo[Calcular Impoconsumo 8%]
    CalcularImpoconsumo --> SugerirPropina[Calcular sugerencia de propina 10%]
    SugerirPropina --> PreguntarPropina{¿Cliente autoriza propina voluntaria?}
    PreguntarPropina -- Sí --> TotalConPropina[Total = Subtotal + Impoconsumo + Propina]
    PreguntarPropina -- No --> TotalSinPropina[Total = Subtotal + Impoconsumo]
    TotalConPropina --> DatosCliente{¿Cliente solicita comprobante con NIT/Cédula?}
    TotalSinPropina --> DatosCliente
    DatosCliente -- Sí --> IngresarDatosFiscales[Digitar NIT/Cédula y Nombre comercial]
    DatosCliente -- No --> ConsumidorFinal[Asignar Consumidor Final]
    IngresarDatosFiscales --> SeleccionarMetodo[Seleccionar método de pago]
    ConsumidorFinal --> SeleccionarMetodo
    SeleccionarMetodo --> ValidarEfectivo{¿Pago en efectivo?}
    ValidarEfectivo -- Sí --> DigitarEfectivo[Ingresar monto recibido]
    DigitarEfectivo --> CalcularCambio[Calcular cambio o devuelta]
    CalcularCambio --> EjecutarCobro[Confirmar pago]
    ValidarEfectivo -- No --> ValidarTarjeta[Verificar aprobación en terminal bancaria / QR]
    ValidarTarjeta --> EjecutarCobro
    EjecutarCobro --> IniciarTransaccion[Iniciar transacción ACID en base de datos]
    IniciarTransaccion --> InsertarPago[Guardar registro en tabla pago]
    InsertarPago --> CerrarOrden[Actualizar pedido a estado pagado]
    CerrarOrden --> LiberarMesa[Actualizar mesa a estado disponible]
    LiberarMesa --> CommitPago[Confirmar COMMIT de transacción]
    CommitPago --> ImprimirTicket[Generar comprobante fiscal de pago]
    ImprimirTicket --> Fin([Fin])
```

---

### ACT-11: Arqueo de Caja e Historial de Transacciones (Asociado a [[CU-11_historial_pagos_arqueo|CU-11]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> AccesoCaja[Usuario accede al módulo de Arqueo y Caja]
    AccesoCaja --> DefinirFiltros[Definir cajero y fecha de turno]
    DefinirFiltros --> ConsultarPagos[Consultar pagos registrados en el turno]
    ConsultarPagos --> AgruparMetodos[Agrupar transacciones por método de pago]
    AgruparMetodos --> CalcularTotales[Sumar total en efectivo, tarjetas y transferencias]
    CalcularTotales --> CompararCajaFisica{¿Coincide dinero físico con sistema?}
    CompararCajaFisica -- No --> RegistrarDiferencia[Registrar sobrante o faltante con observación]
    RegistrarDiferencia --> EmitirCierre[Generar reporte de Cierre de Caja]
    CompararCajaFisica -- Sí --> EmitirCierre
    EmitirCierre --> ArchivarCierre[Archivar balance para auditoría contable]
    ArchivarCierre --> Fin([Fin])
```

---

### ACT-12: Generación de Reportes Financieros y Operativos (Asociado a [[CU-12_generacion_reportes|CU-12]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> EntrarReportes[Administrador accede al módulo de Reportes]
    EntrarReportes --> ElegirTipo[Seleccionar tipo: Ventas por fecha / Platos Top / Rendimiento Meseros]
    ElegirTipo --> DefinirFechas[Establecer rango de fechas: fecha_inicio a fecha_fin]
    DefinirFechas --> EjecutarQuery[Consultar base de datos filtrando pedidos pagados]
    EjecutarQuery --> ValidarDatos{¿Existen transacciones en el periodo?}
    ValidarDatos -- No --> MostrarVacio[Mostrar: Sin registros para el rango seleccionado]
    MostrarVacio --> Fin([Fin])
    ValidarDatos -- Sí --> ProcesarAgregaciones[Calcular métricas: ingresos, unidades, promedios]
    ProcesarAgregaciones --> RenderizarGraficos[Renderizar tablas analíticas y gráficos interactivos]
    RenderizarGraficos --> Fin
```

---

### ACT-13: Exportación y Descarga de Reportes (Asociado a [[CU-13_exportacion_reportes|CU-13]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> VerReporte[Administrador visualiza informe generado en pantalla]
    VerReporte --> ElegirFormato{¿Formato deseado?}
    ElegirFormato -- PDF --> SolicitarPDF[Solicitar compilación en formato PDF]
    SolicitarPDF --> CompilarPDF[Backend genera documento con membrete y tablas estructuradas]
    CompilarPDF --> DescargarBinario[Descargar archivo .pdf en navegador]
    DescargarBinario --> Fin([Fin])
    ElegirFormato -- Excel / CSV --> SolicitarCSV[Solicitar exportación tabular]
    SolicitarCSV --> GenerarCSV[Backend compila dataset delimitado por comas]
    GenerarCSV --> DescargarCSV[Descargar archivo .csv / .xlsx]
    DescargarCSV --> Fin
```

---

### ACT-14: Predicción de Consumo y Sugerencia de Stock (IA) (Asociado a [[CU-14_prediccion_stock_ia|CU-14]])

```mermaid
flowchart TD
    Inicio([Inicio]) --> DispararModelo[Administrador ejecuta análisis o Cron nocturno se activa]
    DispararModelo --> ConsultarHistorico[Extraer histórico de ventas y consumos de últimos 14 días]
    ConsultarHistorico --> ValidarVolumen{¿Datos suficientes (>= 14 días)?}
    ValidarVolumen -- No --> NotifDatosInsuficientes[Alerta: Historial insuficiente para predicción]
    NotifDatosInsuficientes --> Fin([Fin])
    ValidarVolumen -- Sí --> CalcularTasaConsumo[Calcular promedio ponderado de consumo diario por insumo]
    CalcularTasaConsumo --> ProyectarDemanda[Multiplicar por horizonte de tiempo: 7, 15 o 30 días]
    ProyectarDemanda --> CompararStockActual[Comparar demanda esperada contra stock_actual en bodega]
    CompararStockActual --> EvaluarRiesgo{¿Demanda > Stock Actual?}
    EvaluarRiesgo -- No --> MarcarBajoRiesgo[Asignar nivel_riesgo = Bajo y stock_recomendado = 0]
    EvaluarRiesgo -- Sí --> CalcularFaltante[Calcular stock_recomendado = Demanda - Stock Actual]
    CalcularFaltante --> EvaluarUrgencia{¿Stock Actual < Stock Mínimo?}
    EvaluarUrgencia -- Sí --> MarcarCritico[Asignar nivel_riesgo = Crítico]
    EvaluarUrgencia -- No --> MarcarMedio[Asignar nivel_riesgo = Medio]
    MarcarBajoRiesgo --> PersistirPrediccion[Guardar resultado en tabla prediccion_ia]
    MarcarCritico --> PersistirPrediccion
    MarcarMedio --> PersistirPrediccion
    PersistirPrediccion --> NotificarSugerencia[Emitir informe de recomendaciones de compra]
    NotificarSugerencia --> Fin([Fin])
```

---
