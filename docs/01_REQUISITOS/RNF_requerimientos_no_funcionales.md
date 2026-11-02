---
id: DOC-011
titulo: "Especificación de Requerimientos No Funcionales (RNF)"
version: 2.0.0
fecha: 2026-11-02
tags: [requisitos, rnf, calidad, iso25010]
---

# Requerimientos No Funcionales del Sistema PostRant

Estructurados bajo el estándar de calidad de software **ISO/IEC 25010**:

| ID | Categoría ISO 25010 | Nombre del RNF | Métrica / Criterio de Aceptación Cuantitativo | Mecanismo de Control / Implementación |
| :--- | :--- | :--- | :--- | :--- |
| **RNF-001** | Seguridad | Cifrado y Almacenamiento de Contraseñas | Factor de trabajo hash mayor o igual a 12 (Bcrypt) o Argon2id. Cero contraseñas en texto plano. | Funciones criptográficas estándar del framework backend (Laravel Hash / Sodium). |
| **RNF-002** | Seguridad | Control de Sesiones e Intentos Fallidos | Bloqueo automático por 15 minutos tras 5 intentos fallidos de autenticación consecutivos. | Middleware de Rate Limiting (Throttle) y tokens JWT con revocación. |
| **RNF-003** | Rendimiento | Tiempo de Respuesta en Login | Tiempo de respuesta promedio en autenticación menor a 1.5 segundos bajo carga de 50 usuarios concurrentes. | Consultas indexadas por `correo` y `nombre_usuario`. |
| **RNF-004** | Usabilidad | Flujo de Recuperación de Clave | Proceso de restablecimiento guiado y completable en un máximo de 3 pasos sencillos. | Formulario limpio con validación visual en tiempo real y token seguro de 15 minutos. |
| **RNF-005** | Integridad | Consistencia de Datos en Transacciones | Integridad referencial al 100% (cero registros huérfanos) mediante ACID en compras y pagos. | Uso de `DB::transaction()` en el motor relacional InnoDB de MySQL/PostgreSQL. |
| **RNF-006** | Rendimiento | Latencia en Operaciones de Salón | Tiempos de respuesta menores a 1 segundo en consultas CRUD de mesas y apertura de pedidos. | Indexación de claves foráneas (`id_mesa`, `id_mesero`, `estado`). |
| **RNF-007** | Rendimiento | Sincronización de Estados de Mesa | Reflejo del cambio de estado de mesa (ej. de libre a ocupada) en menos de 1 segundo para todos los clientes activos. | Arquitectura basada en eventos WebSockets / SSE o polling ligero optimizado. |
| **RNF-008** | Seguridad | Inmutabilidad de Auditoría | Los registros de auditoría de pagos y pedidos no pueden ser modificados ni eliminados por ningún rol de usuario. | Ausencia de rutas `DELETE` en la API para transacciones contables cerradas; solo reversión justificada. |
| **RNF-009** | Seguridad | Comunicaciones Seguras | 100% del tráfico entre cliente y servidor debe viajar bajo protocolo cifrado TLS 1.3 (HTTPS). | Certificado SSL/TLS y forzado de cabeceras HSTS en servidor web (Nginx/Apache). |
| **RNF-010** | Fiabilidad | Precisión en Cálculos Financieros | Margen de error estrictamente igual a 0.00% en subtotales, Impoconsumo (8%), propinas y vueltas. | Tipos de datos de precisión exacta `DECIMAL(12, 2)` en base de datos; nunca números de coma flotante (`FLOAT`/`DOUBLE`). |
| **RNF-011** | Rendimiento | Velocidad de Generación de Reportes | Generación y renderizado de reportes consolidados mensuales en un tiempo menor a 4 segundos. | Consultas agregadas con índices compuestos (`fecha_pago`, `estado`) y paginación de resultados. |
| **RNF-012** | Usabilidad | Diseño Responsivo y Accesibilidad | Interfaz adaptable a pantallas táctiles de tabletas (meseros) y computadores de escritorio (caja/administración). | Diseño UI/UX responsivo basado en CSS moderno (Tailwind CSS) con botones táctiles de mínimo 44x44 px. |
| **RNF-013** | Rendimiento | Descuento Atómico de Insumos | La explosión de receta y descuento en bodega de materias primas debe ejecutarse en menos de 1 segundo por comanda. | Procedimiento almacenado o servicio backend optimizado dentro de la misma transacción del pedido. |
| **RNF-014** | Mantenibilidad | Arquitectura de Inteligencia Artificial | El módulo de predicción debe estar desacoplado del motor transaccional para no degradar el rendimiento del POS. | Servicio analítico asíncrono en background (Job Queue) que procesa datos históricos fuera de horas pico. |
