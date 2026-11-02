---
id: DOC-050
titulo: "Contratos de Integración y Endpoints RESTful de la API"
version: 2.0.0
fecha: 2026-11-02
tags: [api, rest, contratos, backend, endpoints]
---

# Contratos de Integración: API RESTful PostRant

A continuación se documentan los contratos formales de comunicación HTTP entre el cliente frontend y el backend para cada caso de uso:

---

## 1. Módulo: Autenticación y Seguridad

### `POST /api/v1/auth/login` (CU-02)
- **Descripción**: Autentica al empleado y emite un token de sesión JWT.
- **Request Body**:
  ```json
  {
    "username_or_email": "camilo.admin",
    "password": "PasswordSeguro2026*"
  }
  ```
- **Response 200 OK**:
  ```json
  {
    "status": "success",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "expires_in": 28800,
    "user": {
      "id_empleado": 1,
      "nombres": "Camilo",
      "apellidos": "Aricapa",
      "rol": "Administrador"
    }
  }
  ```
- **Errores**: `401 Unauthorized` (Credenciales inválidas), `403 Forbidden` (Usuario inactivo), `429 Too Many Requests` (Límite de intentos).

### `POST /api/v1/auth/forgot-password` (CU-03)
- **Request Body**: `{"correo": "mesero1@postrant.com"}`
- **Response 200 OK**: `{"message": "Si el correo está registrado, se ha enviado un enlace de recuperación."}`

---

## 2. Módulo: Salón y Mesas

### `GET /api/v1/salon/mesas-activas` (CU-09)
- **Headers**: `Authorization: Bearer <token>`
- **Response 200 OK**:
  ```json
  [
    {
      "id_mesa": 1,
      "numero_mesa": "M-01",
      "capacidad": 4,
      "ubicacion": "Salón Principal",
      "estado": "ocupada",
      "pedido_activo": {
        "id_pedido": 105,
        "codigo_pedido": "ORD-20261102-01",
        "mesero": "Sebastián Flores",
        "total_acumulado": 58000.00,
        "apertura": "2026-11-02T16:30:00Z"
      }
    },
    {
      "id_mesa": 2,
      "numero_mesa": "M-02",
      "capacidad": 2,
      "ubicacion": "Terraza",
      "estado": "disponible",
      "pedido_activo": null
    }
  ]
  ```

---

## 3. Módulo: Comandas y Pedidos

### `POST /api/v1/pedidos` (CU-08)
- **Headers**: `Authorization: Bearer <token>`
- **Request Body**:
  ```json
  {
    "id_mesa": 1,
    "items": [
      {
        "id_producto": 12,
        "cantidad": 2,
        "observaciones": "Término medio, sin cebolla",
        "estado": "solicitado"
      },
      {
        "id_producto": 5,
        "cantidad": 2,
        "observaciones": "Con hielo"
      }
    ]
  }
  ```
- **Response 201 Created**:
  ```json
  {
    "id_pedido": 105,
    "codigo_pedido": "ORD-20261102-01",
    "estado": "abierto",
    "subtotal": 58000.00,
    "total": 62640.00,
    "detalles": [
      {
        "id_detalle": 210,
        "id_producto": 12,
        "nombre_producto": "Hamburguesa PostRant",
        "cantidad": 2,
        "precio_unitario": 24000.00,
        "subtotal": 48000.00,
        "observaciones": "Término medio, sin cebolla",
        "estado": "solicitado"
      }
    ]
  }
  ```
- **Errores**: `409 Conflict` (Mesa ocupada por otra orden), `422 Unprocessable` (Producto sin stock suficiente).

---

## 4. Módulo: Caja y Facturación

### `POST /api/v1/pagos` (CU-10)
- **Headers**: `Authorization: Bearer <token>`
- **Request Body**:
  ```json
  {
    "id_pedido": 105,
    "metodo_pago": "efectivo",
    "incluye_propina": true,
    "monto_recibido": 70000.00,
    "cliente": {
      "documento": "1018999888",
      "nombre": "Empresa Alimentos SAS"
    }
  }
  ```
- **Response 201 Created**:
  ```json
  {
    "id_pago": 88,
    "numero_comprobante": "TICK-00088",
    "subtotal": 58000.00,
    "impoconsumo": 4640.00,
    "propina": 5800.00,
    "total_pagado": 68440.00,
    "monto_efectivo": 68440.00,
    "monto_electronico": 0.00,
    "monto_recibido": 70000.00,
    "cambio_devuelto": 1560.00,
    "fecha_pago": "2026-11-02T17:15:00Z",
    "estado_pedido": "pagado",
    "estado_mesa": "disponible"
  }
  ```

---

## 5. Módulo: Compras y Abastecimiento

### `POST /api/v1/compras` (CU-07)
- **Headers**: `Authorization: Bearer <token>`
- **Request Body**:
  ```json
  {
    "id_proveedor": 3,
    "numero_factura_proveedor": "FAC-99210",
    "detalles": [
      {
        "id_insumo": 1,
        "cantidad": 15.5,
        "precio_unitario": 18000.00
      },
      {
        "id_insumo": 4,
        "cantidad": 50.0,
        "precio_unitario": 1200.00
      }
    ]
  }
  ```
- **Response 201 Created**:
  ```json
  {
    "id_compra": 34,
    "total_compra": 339000.00,
    "mensaje": "Factura ingresada y existencias actualizadas en bodega."
  }
  ```

---

## 6. Módulo: Inteligencia Artificial

### `POST /api/v1/ia/generar-prediccion` (CU-14)
- **Request Body**: `{"horizonte_dias": 7}`
- **Response 200 OK**:
  ```json
  {
    "fecha_generacion": "2026-11-02T17:20:00Z",
    "recomendaciones": [
      {
        "id_insumo": 1,
        "insumo": "Carne de Res Molida",
        "stock_actual": 4.5,
        "consumo_estimado": 28.0,
        "stock_recomendado": 23.5,
        "nivel_riesgo": "critico",
        "observacion": "Alta demanda proyectada para viernes y sábado. Riesgo inminente de desabastecimiento."
      }
    ]
  }
  ```
