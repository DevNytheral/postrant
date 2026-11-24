<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory, SoftDeletes;

    protected $table = 'usuario';

    protected $fillable = [
        'nombres',
        'apellidos',
        'num_identificacion',
        'telefono',
        'correo',
        'nombre_usuario',
        'password',
        'estado',
        'fecha_ingreso',
        'id_rol',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function getRolName(): ?string
    {
        return $this->rol?->nombre_rol;
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'mesero_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'cajero_id');
    }

    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class, 'id_empleado');
    }

    /**
     * Identificador único que se almacena en el claim 'sub' del JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Claims personalizados agregados al payload del token JWT.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->getRolName(),
            'usuario' => $this->nombre_usuario,
            'correo' => $this->correo,
        ];
    }

    /**
     * Verifica si el usuario posee uno o más roles.
     */
    public function hasRole(string|array $roles): bool
    {
        $currentRole = $this->getRolName();
        if (! $currentRole) {
            return false;
        }

        if (is_array($roles)) {
            return in_array($currentRole, $roles, true);
        }

        return $currentRole === $roles;
    }

    /**
     * Verifica si el usuario cuenta con un permiso específico vía RBAC.
     */
    public function hasPermission(string $permission): bool
    {
        $roleName = $this->getRolName();
        if (! $roleName) {
            return false;
        }

        $rolePermissions = config("roles.roles.{$roleName}", []);

        // El comodín '*' otorga todos los permisos (ej. Administrador)
        if (in_array('*', $rolePermissions, true)) {
            return true;
        }

        return in_array($permission, $rolePermissions, true);
    }

    /**
     * Obtiene el listado de permisos asociados al rol del usuario.
     */
    public function getPermissions(): array
    {
        $roleName = $this->getRolName();
        if (! $roleName) {
            return [];
        }

        $rolePermissions = config("roles.roles.{$roleName}", []);

        if (in_array('*', $rolePermissions, true)) {
            return array_keys(config('roles.permissions', []));
        }

        return $rolePermissions;
    }
}
