---
id: DOC-002
titulo: "Glosario de Términos del Dominio (Lenguaje Ubicuo)"
version: 2.0.0
fecha: 2026-11-02
tags: [glosario, ddd, dominio, terminologia]
---

# 2. Glosario de Términos del Dominio (Lenguaje Ubicuo)

Para asegurar la coherencia entre los requisitos de negocio, los casos de uso, el modelo de datos y el código fuente, se define este estándar terminológico obligatorio:

| Término Formal | Sinónimos No Permitidos | Definición en el Dominio PostRant | Entidad BD Asociada |
| :--- | :--- | :--- | :--- |
| **Empleado** | Usuario, Trabajador, Operario | Persona contratada por el restaurante que interactúa con el sistema mediante credenciales y tiene asignado un rol específico. | `empleado` |
| **Rol** | Perfil, Nivel, Cargo | Conjunto de permisos asignados a un empleado que define su alcance de acción (Administrador, Mesero, Cajero). | `rol` |
| **Mesa** | Puesto, Estación | Unidad física de servicio en el restaurante donde se ubican los comensales. Posee número, capacidad, ubicación y estado operativo. | `mesa` |
| **Estado de Mesa** | Condición | Situación actual de una mesa: `disponible`, `ocupada`, `reservada` o `mantenimiento`. | `mesa.estado` |
| **Categoría** | Sección, Rubro | Clasificación comercial de los productos para agrupar el menú (ej. Entradas, Platos Fuertes, Bebidas, Postres). | `categoria` |
| **Producto** | Plato, Ítem de venta | Bien final ofrecido a la venta al cliente con un precio establecido. Puede estar disponible o no según existencias de insumos. | `producto` |
| **Insumo** | Materia prima, Ingrediente | Elemento base utilizado en la preparación de productos o en la operación general (ej. carne, pan, queso, aceite, gaseosa en lata). | `insumo` |
| **Receta (Ficha Técnica)** | Fórmula, Composición | Relación muchos a muchos entre un producto y los insumos requeridos con sus cantidades exactas para preparar una unidad. | `producto_insumo` |
| **Proveedor** | Suministrador, Distribuidor | Persona natural o jurídica que abastece de materias primas e insumos al restaurante mediante facturas comerciales. | `proveedor` |
| **Compra** | Abastecimiento, Entrada | Transacción comercial mediante la cual ingresan insumos al restaurante con fecha, factura de proveedor y valor total. | `compra` |
| **Detalle de Compra** | Renglón de factura | Desglose individual de cada insumo adquirido en una compra, indicando cantidad recibida y costo unitario. | `detalle_compra` |
| **Pedido (Comanda)** | Orden, Cuenta activa | Solicitud de consumo realizada por los comensales de una mesa y atendida por un mesero específico. | `pedido` |
| **Detalle de Pedido** | Ítem de comanda | Renglón de un pedido que indica el producto solicitado, la cantidad, el precio unitario pactado y observaciones de preparación. | `detalle_pedido` |
| **Estado de Pedido** | Estatus de orden | Ciclo de vida del pedido: `abierto`, `en_cuenta` (cuenta pedida), `pagado` o `cancelado`. | `pedido.estado` |
| **Pago** | Liquidación, Cobro | Transacción financiera que extingue la deuda de un pedido, registrando método de pago, desglose impositivo y comprobante. | `pago` |
| **Impoconsumo** | Impuesto, IVA consumo | Impuesto Nacional al Consumo del 8% aplicable a servicios de expendio de comidas y bebidas en Colombia. | `pago.impoconsumo` |
| **Propina Voluntaria** | Gratificación, Servicio | Aporte económico voluntario del cliente (sugerido 10%) que no constituye ingreso del establecimiento y se entrega al personal. | `pago.propina` |
| **Predicción de Stock** | Pronóstico IA | Estimación analítica generada por el módulo de inteligencia artificial sobre la demanda futura de un insumo para evitar quiebres. | `prediccion_ia` |
| **Token de Restablecimiento** | Clave temporal, OTP | Token criptográfico unívoco de un solo uso con vigencia de 15 minutos para recuperar contraseñas. | `password_reset_tokens` |
