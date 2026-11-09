---
id: DOC-070
titulo: "Guía de División de Trabajo y Arquitectura Backend para el Equipo PostRant"
version: 2.1.0
fecha: 2026-11-02
autores:
  - Camilo Aricapa (Líder)
  - Jonnathan Maldonado
  - Sebastián Flores
  - Sergio Bermúdez
ficha: 3230985
tags: [backend, arquitectura, repository-pattern, laravel, guia-equipo, adso]
---

# Guía Integral de Implementación Backend: División por Integrantes y Arquitectura por Capas

Este documento define la **asignación nominal de entidades y responsabilidades técnicas** para el equipo de desarrollo de **PostRant** (Ficha 3230985 - SENA), la arquitectura estándar basada en **Repository-Service Pattern** sobre Laravel 13, el flujo de desarrollo paso a paso y los comandos exactos de `php artisan` para generar la base del código.

---

## 1. Asignación Nominal de Entidades del Sistema

La asignación se estructuró evaluando la **complejidad funcional**, el **impacto transaccional** y la **cohesión del dominio**, dejando a cargo de **Camilo Aricapa (Líder del Proyecto)** el núcleo transaccional más complejo (Ventas, Comandas y Facturación POS).

| Integrante | Rol en el Proyecto | Módulo Funcional | Entidades Asignadas | Casos de Uso / RF Asociados | Complejidad Técnica |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **Camilo Aricapa** | **Líder del Proyecto** | **Ventas, Comandas y Facturación POS** | 1. `Pedido`<br>2. `DetallePedido`<br>3. `Pago` | [[RF_requerimientos_funcionales#RF-008\|RF-008]] (CU-08)<br>[[RF_requerimientos_funcionales#RF-010\|RF-010]] (CU-10)<br>[[RF_requerimientos_funcionales#RF-011\|RF-011]] (CU-11)<br>[[RF_requerimientos_funcionales#RF-012\|RF-012]] (CU-12/13) | **Muy Alta (Crítica)** |
| **Jonnathan Maldonado** | Desarrollador Backend | **Abastecimiento, Inventario e Inteligencia Artificial** | 1. `Proveedor`<br>2. `Compra`<br>3. `DetalleCompra`<br>4. `PrediccionIa` | [[RF_requerimientos_funcionales#RF-007\|RF-007]] (CU-07)<br>[[RF_requerimientos_funcionales#RF-014\|RF-014]] (CU-14) | **Alta** |
| **Sebastián Flores** | Desarrollador Backend | **Catálogo, Recetas y Materias Primas** | 1. `Categoria`<br>2. `Producto`<br>3. `Insumo`<br>4. `ProductoInsumo` | [[RF_requerimientos_funcionales#RF-005\|RF-005]] (CU-05)<br>[[RF_requerimientos_funcionales#RF-006\|RF-006]] (CU-06) | **Media - Alta** |
| **Sergio Bermúdez** | Desarrollador Backend | **Seguridad, Identidad (RBAC) y Salón** | 1. `Rol`<br>2. `Empleado`<br>3. `Mesa` | [[RF_requerimientos_funcionales#RF-001\|RF-001]] (CU-01)<br>[[RF_requerimientos_funcionales#RF-002\|RF-002]] (CU-02)<br>[[RF_requerimientos_funcionales#RF-004\|RF-004]] (CU-04)<br>[[RF_requerimientos_funcionales#RF-009\|RF-009]] (CU-09) | **Media (Cimientos)** |

---

### Justificación de Asignaciones

* **Camilo Aricapa (Líder)**:
  - Asume el núcleo transaccional más sensible y de alto riesgo del restaurante.
  - Implementa máquinas de estados concurrentes (`abierto` $\rightarrow$ `en_cuenta` $\rightarrow$ `pagado`), bloqueo de precios unitarios históricos al momento de ordenar, actualización reactiva del estado de la mesa (`mesa.estado = 'ocupada'`), transacciones financieras ACID con liquidación tributaria colombiana (Impoconsumo del 8%, propina voluntaria del 10%), soporte a pagos mixtos (efectivo/digital) y el cuadre exacto de caja para arqueos.

* **Jonnathan Maldonado**:
  - Encargado de la cadena de suministro y abastecimiento.
  - Construye la transacción de compras (`Compra` + `DetalleCompra`), asegurando que al registrar facturas se incremente de forma atómica el stock físico de bodega y se recalcule el `costo_unitario_promedio` ponderado de los insumos.
  - Integra el módulo predictivo (`PrediccionIa`) que calcula proyecciones de consumo a 7, 15 y 30 días para alertar sobre posibles desabastecimientos.

* **Sebastián Flores**:
  - Controla la oferta comercial del restaurante y el catálogo maestro de ingredientes.
  - Implementa la entidad asociativa de la Receta (`ProductoInsumo` / Ficha Técnica M:N), estableciendo las equivalencias y cantidades consumidas de cada materia prima por plato, base indispensable para que el módulo de ventas de Camilo pueda explosionar el descuento de inventario.

* **Sergio Bermúdez**:
  - Establece los cimientos del sistema: autenticación directa de empleados, control de acceso basado en roles (`Administrador`, `Mesero`, `Cajero`) y el ciclo de vida de usuarios.
  - Desarrolla la gestión física y de estados del salón (`Mesa`), exponiendo el endpoint en vivo de mesas activas (`CU-09`) que consumen meseros y administradores.
  - *(Nota: Los mecanismos de tokens Bearer/Sanctum y tokens de reseteo fueron simplificados y desacoplados en esta fase del prototipo para concentrar la arquitectura en la lógica del negocio).*

---

## 2. Arquitectura de Software por Capas (Repository-Service Pattern)

Cada integrante debe programar sus entidades siguiendo estrictamente esta jerarquía desacoplada de 8 capas:

```
[ Petición HTTP ] 
       │
       ▼
[ 1. Routes (api.php) ]
       │
       ▼
[ 2. Form Request ] ───(Valida datos de entrada y tipos)───► [ Error 422 si falla ]
       │
       ▼
[ 3. Controller ] ─────(Orquesta la petición, no contiene lógica de negocio)
       │
       ▼
[ 4. Service ] ────────(Lógica de negocio, reglas de dominio, transacciones DB::transaction)
       │
       ▼
[ 5. Repository Interface ] ───(Contrato de persistencia)
       │
       ▼
[ 6. Eloquent Repository ] ────(Consultas Eloquent/SQL directas)
       │
       ▼
[ 7. Eloquent Model ] ─────────(Mapeo relacional, casts, fillable, relaciones)
       │
       ▼
[ 8. API Resource ] ───(Serializa respuesta JSON estandarizada hacia el cliente)
```

---

## 3. Paso a Paso Universal de Implementación por Entidad

Para cada entidad asignada, sigue en orden riguroso estos 9 pasos:

### Paso 1: Configurar la Migración de Base de Datos
- Crear la migración con los tipos de datos exactos definidos en el [Diccionario de Datos](file:///home/camilo/Escritorio/postrant/docs/03_BASE_DE_DATOS/diccionario_de_datos.md) (`DECIMAL(12,2)`, `ENUM`, `INT UNSIGNED`, etc.).
- Definir índices y restricciones de integridad (`FOREIGN KEY ... ON UPDATE CASCADE ON DELETE RESTRICT`).

### Paso 2: Crear y Configurar el Modelo Eloquent
- Configurar `$table` y `$primaryKey`.
- Definir `$fillable` con los campos permitidos para asignación masiva.
- Configurar `$casts` para tipos numéricos, booleanos y fechas (`datetime`, `decimal:2`, `boolean`).
- Implementar las relaciones de Eloquent (`belongsTo`, `hasMany`, `belongsToMany`).

### Paso 3: Crear la Interfaz del Repositorio (Contrato)
- Ubicación: `app/Repositories/Contracts/{Entidad}RepositoryInterface.php`.
- Declarar las firmas: `all()`, `findById()`, `create()`, `update()`, `delete()` y consultas especializadas.

### Paso 4: Implementar el Repositorio con Eloquent
- Ubicación: `app/Repositories/Eloquent/{Entidad}Repository.php`.
- Implementar la interfaz previa y encapsular todas las consultas a la base de datos mediante el modelo.

### Paso 5: Registrar el Binding en el Service Provider
- Abrir `app/Providers/AppServiceProvider.php` y enlazar la interfaz con su implementación dentro del método `register()`:
  ```php
  $this->app->bind(
      \App\Repositories\Contracts\EjemploRepositoryInterface::class,
      \App\Repositories\Eloquent\EjemploRepository::class
  );
  ```

### Paso 6: Crear el Servicio de Lógica de Negocio
- Ubicación: `app/Services/{Entidad}Service.php`.
- Inyectar el repositorio en el constructor.
- Implementar validaciones de dominio y envolver operaciones críticas en `DB::transaction()`.

### Paso 7: Crear los Form Requests de Validación
- Ubicación: `app/Http/Requests/{Entidad}/Store{Entidad}Request.php` y `Update{Entidad}Request.php`.
- Declarar reglas de validación (`rules()`) y mensajes amigables en español (`messages()`).

### Paso 8: Crear el API Resource
- Ubicación: `app/Http/Resources/{Entidad}Resource.php`.
- Definir la estructura limpia de salida JSON omitiendo campos confidenciales (`password_hash`, tokens internos).

### Paso 9: Crear el Controlador API y Registrar las Rutas
- Ubicación: `app/Http/Controllers/Api/V1/{Entidad}Controller.php`.
- Inyectar el servicio en el controlador.
- Registrar las rutas con versionado en `routes/api.php` bajo el prefijo `api/v1/`.

---

## 4. Comandos de `php artisan` para Generar los Archivos Base

A continuación se detallan los comandos de consola exactos para generar los esqueletos de cada capa:

```bash
# ==============================================================================
# COMANDOS BASE POR ENTIDAD (Ejemplo con entidad "Producto")
# ==============================================================================

# 1. Modelo y Migración simultánea (-m)
php artisan make:model Producto -m

# 2. Interfaz del Repositorio (Contracts)
php artisan make:interface Repositories/Contracts/ProductoRepositoryInterface

# 3. Implementación Eloquent del Repositorio
php artisan make:class Repositories/Eloquent/ProductoRepository

# 4. Servicio de Dominio / Negocio
php artisan make:class Services/ProductoService

# 5. Form Requests para Validación (Store y Update)
php artisan make:request Producto/StoreProductoRequest
php artisan make:request Producto/UpdateProductoRequest

# 6. API Resource para formateo JSON
php artisan make:resource ProductoResource

# 7. Controlador API RESTful
php artisan make:controller Api/V1/ProductoController --api
```

> [!NOTE]
> Si la carpeta de rutas API no está inicializada aún en tu instalación de Laravel, ejecuta previamente:
> `php artisan install:api`

---

## 5. Plantillas de Código Base para Personalizar

Cada integrante debe tomar estas plantillas maestras y adaptarlas a su respectiva entidad:

### 5.1 Plantilla de Migración (`database/migrations/xxxx_create_ejemplos_table.php`)
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ejemplo', function (Blueprint $table) {
            $table->id('id_ejemplo');
            $table->string('nombre', 100);
            $table->decimal('precio', 12, 2)->default(0.00);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->foreignId('id_padre')->constrained('tabla_padre', 'id_padre')->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ejemplo');
    }
};
```

### 5.2 Plantilla de Modelo Eloquent (`app/Models/Ejemplo.php`)
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ejemplo extends Model
{
    use HasFactory;

    protected $table = 'ejemplo';
    protected $primaryKey = 'id_ejemplo';

    protected $fillable = [
        'nombre',
        'precio',
        'estado',
        'id_padre',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function padre(): BelongsTo
    {
        return $this->belongsTo(TablaPadre::class, 'id_padre', 'id_padre');
    }
}
```

### 5.3 Plantilla de Interfaz de Repositorio (`app/Repositories/Contracts/EjemploRepositoryInterface.php`)
```php
<?php

namespace App\Repositories\Contracts;

use App\Models\Ejemplo;
use Illuminate\Database\Eloquent\Collection;

interface EjemploRepositoryInterface
{
    public function all(): Collection;
    public function findById(int $id): ?Ejemplo;
    public function create(array $data): Ejemplo;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
```

### 5.4 Plantilla de Repositorio Eloquent (`app/Repositories/Eloquent/EjemploRepository.php`)
```php
<?php

namespace App\Repositories\Eloquent;

use App\Models\Ejemplo;
use App\Repositories\Contracts\EjemploRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EjemploRepository implements EjemploRepositoryInterface
{
    public function __construct(
        protected Ejemplo $model
    ) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function findById(int $id): ?Ejemplo
    {
        return $this->model->find($id);
    }

    public function create(array $data): Ejemplo
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $registro = $this->findById($id);
        return $registro ? $registro->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $registro = $this->findById($id);
        return $registro ? (bool) $registro->delete() : false;
    }
}
```

### 5.5 Plantilla de Servicio de Negocio (`app/Services/EjemploService.php`)
```php
<?php

namespace App\Services;

use App\Models\Ejemplo;
use App\Repositories\Contracts\EjemploRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class EjemploService
{
    public function __construct(
        protected EjemploRepositoryInterface $repository
    ) {}

    public function listAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(int $id): Ejemplo
    {
        $registro = $this->repository->findById($id);
        if (!$registro) {
            throw new Exception("El registro con ID {$id} no fue encontrado.", 404);
        }
        return $registro;
    }

    public function store(array $data): Ejemplo
    {
        return DB::transaction(function () use ($data) {
            // Regla de negocio adicional antes de persistir
            return $this->repository->create($data);
        });
    }

    public function update(int $id, array $data): Ejemplo
    {
        return DB::transaction(function () use ($id, data) {
            $this->getById($id); // Valida existencia
            $this->repository->update($id, $data);
            return $this->getById($id);
        });
    }

    public function destroy(int $id): void
    {
        DB::transaction(function () use ($id) {
            $this->getById($id);
            $this->repository->delete($id);
        });
    }
}
```

### 5.6 Plantilla de Form Request (`app/Http/Requests/Ejemplo/StoreEjemploRequest.php`)
```php
<?php

namespace App\Http\Requests\Ejemplo;

use Illuminate\Foundation\Http\FormRequest;

class StoreEjemploRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0'],
            'id_padre' => ['required', 'integer', 'exists:tabla_padre,id_padre'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'precio.required' => 'El precio debe ser especificado.',
            'id_padre.exists' => 'La entidad padre referenciada no existe.',
        ];
    }
}
```

### 5.7 Plantilla de API Resource (`app/Http/Resources/EjemploResource.php`)
```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EjemploResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_ejemplo,
            'nombre' => $this->nombre,
            'precio' => (float) $this->precio,
            'estado' => $this->estado,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
```

### 5.8 Plantilla de Controlador API (`app/Http/Controllers/Api/V1/EjemploController.php`)
```php
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ejemplo\StoreEjemploRequest;
use App\Http\Requests\Ejemplo\UpdateEjemploRequest;
use App\Http\Resources\EjemploResource;
use App\Services\EjemploService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Exception;

class EjemploController extends Controller
{
    public function __construct(
        protected EjemploService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return EjemploResource::collection($this->service->listAll());
    }

    public function store(StoreEjemploRequest $request): JsonResponse
    {
        $nuevo = $this->service->store($request->validated());
        return (new EjemploResource($nuevo))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $registro = $this->service->getById($id);
            return (new EjemploResource($registro))->response();
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }

    public function update(UpdateEjemploRequest $request, int $id): JsonResponse
    {
        try {
            $actualizado = $this->service->update($id, $request->validated());
            return (new EjemploResource($actualizado))->response();
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 400);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->destroy($id);
            return response()->json(['message' => 'Eliminado exitosamente.'], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode() ?: 400);
        }
    }
}
```

---

## 6. Comandos Específicos por Integrante (Listos para Copiar y Pegar)

### 📌 Camilo Aricapa (Líder del Proyecto)
> **Módulo**: Ventas, Comandas y Facturación POS  
> **Entidades a Cargo**: `Pedido`, `DetallePedido`, `Pago`

```bash
# Modelos y Migraciones
php artisan make:model Pedido -m
php artisan make:model DetallePedido -m
php artisan make:model Pago -m

# Interfaces de Repositorio
php artisan make:interface Repositories/Contracts/PedidoRepositoryInterface
php artisan make:interface Repositories/Contracts/DetallePedidoRepositoryInterface
php artisan make:interface Repositories/Contracts/PagoRepositoryInterface

# Implementaciones Eloquent de Repositorio
php artisan make:class Repositories/Eloquent/PedidoRepository
php artisan make:class Repositories/Eloquent/DetallePedidoRepository
php artisan make:class Repositories/Eloquent/PagoRepository

# Servicios de Negocio
php artisan make:class Services/PedidoService
php artisan make:class Services/DetallePedidoService
php artisan make:class Services/PagoService

# Form Requests
php artisan make:request Pedido/StorePedidoRequest
php artisan make:request Pedido/UpdatePedidoRequest
php artisan make:request DetallePedido/StoreDetallePedidoRequest
php artisan make:request DetallePedido/UpdateDetallePedidoRequest
php artisan make:request Pago/StorePagoRequest

# API Resources
php artisan make:resource PedidoResource
php artisan make:resource DetallePedidoResource
php artisan make:resource PagoResource

# Controladores API
php artisan make:controller Api/V1/PedidoController --api
php artisan make:controller Api/V1/DetallePedidoController --api
php artisan make:controller Api/V1/PagoController --api
```

---

### 📌 Jonnathan Maldonado
> **Módulo**: Abastecimiento, Inventario e Inteligencia Artificial  
> **Entidades a Cargo**: `Proveedor`, `Compra`, `DetalleCompra`, `PrediccionIa`

```bash
# Modelos y Migraciones
php artisan make:model Proveedor -m
php artisan make:model Compra -m
php artisan make:model DetalleCompra -m
php artisan make:model PrediccionIa -m

# Interfaces de Repositorio
php artisan make:interface Repositories/Contracts/ProveedorRepositoryInterface
php artisan make:interface Repositories/Contracts/CompraRepositoryInterface
php artisan make:interface Repositories/Contracts/DetalleCompraRepositoryInterface
php artisan make:interface Repositories/Contracts/PrediccionIaRepositoryInterface

# Implementaciones Eloquent de Repositorio
php artisan make:class Repositories/Eloquent/ProveedorRepository
php artisan make:class Repositories/Eloquent/CompraRepository
php artisan make:class Repositories/Eloquent/DetalleCompraRepository
php artisan make:class Repositories/Eloquent/PrediccionIaRepository

# Servicios de Negocio
php artisan make:class Services/ProveedorService
php artisan make:class Services/CompraService
php artisan make:class Services/DetalleCompraService
php artisan make:class Services/PrediccionIaService

# Form Requests
php artisan make:request Proveedor/StoreProveedorRequest
php artisan make:request Proveedor/UpdateProveedorRequest
php artisan make:request Compra/StoreCompraRequest
php artisan make:request DetalleCompra/StoreDetalleCompraRequest
php artisan make:request PrediccionIa/GenerarPrediccionRequest

# API Resources
php artisan make:resource ProveedorResource
php artisan make:resource CompraResource
php artisan make:resource DetalleCompraResource
php artisan make:resource PrediccionIaResource

# Controladores API
php artisan make:controller Api/V1/ProveedorController --api
php artisan make:controller Api/V1/CompraController --api
php artisan make:controller Api/V1/DetalleCompraController --api
php artisan make:controller Api/V1/PrediccionIaController --api
```

---

### 📌 Sebastián Flores
> **Módulo**: Catálogo, Recetas y Materias Primas  
> **Entidades a Cargo**: `Categoria`, `Producto`, `Insumo`, `ProductoInsumo`

```bash
# Modelos y Migraciones
php artisan make:model Categoria -m
php artisan make:model Producto -m
php artisan make:model Insumo -m
php artisan make:model ProductoInsumo -m

# Interfaces de Repositorio
php artisan make:interface Repositories/Contracts/CategoriaRepositoryInterface
php artisan make:interface Repositories/Contracts/ProductoRepositoryInterface
php artisan make:interface Repositories/Contracts/InsumoRepositoryInterface
php artisan make:interface Repositories/Contracts/ProductoInsumoRepositoryInterface

# Implementaciones Eloquent de Repositorio
php artisan make:class Repositories/Eloquent/CategoriaRepository
php artisan make:class Repositories/Eloquent/ProductoRepository
php artisan make:class Repositories/Eloquent/InsumoRepository
php artisan make:class Repositories/Eloquent/ProductoInsumoRepository

# Servicios de Negocio
php artisan make:class Services/CategoriaService
php artisan make:class Services/ProductoService
php artisan make:class Services/InsumoService
php artisan make:class Services/ProductoInsumoService

# Form Requests
php artisan make:request Categoria/StoreCategoriaRequest
php artisan make:request Categoria/UpdateCategoriaRequest
php artisan make:request Producto/StoreProductoRequest
php artisan make:request Producto/UpdateProductoRequest
php artisan make:request Insumo/StoreInsumoRequest
php artisan make:request Insumo/UpdateInsumoRequest
php artisan make:request ProductoInsumo/AsignarRecetaRequest

# API Resources
php artisan make:resource CategoriaResource
php artisan make:resource ProductoResource
php artisan make:resource InsumoResource
php artisan make:resource ProductoInsumoResource

# Controladores API
php artisan make:controller Api/V1/CategoriaController --api
php artisan make:controller Api/V1/ProductoController --api
php artisan make:controller Api/V1/InsumoController --api
php artisan make:controller Api/V1/ProductoInsumoController --api
```

---

### 📌 Sergio Bermúdez
> **Módulo**: Seguridad, Identidad (RBAC) y Salón  
> **Entidades a Cargo**: `Rol`, `Empleado`, `Mesa`

```bash
# Modelos y Migraciones
php artisan make:model Rol -m
php artisan make:model Empleado -m
php artisan make:model Mesa -m

# Interfaces de Repositorio
php artisan make:interface Repositories/Contracts/RolRepositoryInterface
php artisan make:interface Repositories/Contracts/EmpleadoRepositoryInterface
php artisan make:interface Repositories/Contracts/MesaRepositoryInterface

# Implementaciones Eloquent de Repositorio
php artisan make:class Repositories/Eloquent/RolRepository
php artisan make:class Repositories/Eloquent/EmpleadoRepository
php artisan make:class Repositories/Eloquent/MesaRepository

# Servicios de Negocio
php artisan make:class Services/RolService
php artisan make:class Services/EmpleadoService
php artisan make:class Services/AuthService
php artisan make:class Services/MesaService

# Form Requests
php artisan make:request RequestRol
php artisan make:request RequestEmpleado
php artisan make:request RequestLogin
php artisan make:request RequestMesa

# Controladores API
php artisan make:controller Api/V1/RolController --api
php artisan make:controller Api/V1/EmpleadoController --api
php artisan make:controller Api/V1/AuthController
php artisan make:controller Api/V1/MesaController --api
```

---

## 7. Buenas Prácticas y Flujo en Git para el Equipo

1. **Ramas por Desarrollador y Entidad**:
   - Cada integrante debe trabajar en una rama nombrada con la convención:
     - `feat/camilo-pedidos-pagos`
     - `feat/jonnathan-compras-ia`
     - `feat/sebastian-productos-insumos`
     - `feat/sergio-auth-mesas`
2. **Orden Estricto de Ejecución de Migraciones**:
   - Para evitar fallos de claves foráneas (`errno 150`), las migraciones se ejecutan en este orden cronológico secuencial:
     1. `01_create_rol_table.php` (`rol`)
     2. `02_create_empleado_table.php` (`empleado` -> FK a `rol`)
     3. `03_create_mesa_table.php` (`mesa`)
     4. `04_create_categorias_table.php` (`categoria`)
     5. `05_create_productos_table.php` (`producto` -> FK a `categoria`)
     6. `06_create_insumos_table.php` (`insumo`)
     7. `07_create_producto_insumos_table.php` (`producto_insumo` -> FKs a `producto`, `insumo`)
     8. `08_create_proveedor_table.php` (`proveedor`)
     9. `09_create_compra_table.php` (`compra` -> FKs a `proveedor`, `empleado`)
     10. `10_create_detalle_compra.php` (`detalle_compra` -> FKs a `compra`, `insumo`)
     11. `11_create_pedidos_table.php` (`pedidos` -> FKs a `mesa`, `empleado`)
     12. `12_create_detalle_pedidos_table.php` (`detalle_pedidos` -> FKs a `pedidos`, `producto`)
     13. `13_create_pagos_table.php` (`pagos` -> FKs a `pedidos`, `empleado`)
     14. `14_create_prediccion_ia.php` (`prediccion_ia` -> FK a `insumo`)
3. **Validación Previa al Pull Request**:
   - Ejecutar el linter y pruebas antes de hacer commit:
     ```bash
     ./vendor/bin/pint --test
     php artisan test
     ```
