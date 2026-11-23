<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;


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
        'id_rol'
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function getRolName(): ?string
    {
        return $this->rol?->nombre_rol;
    }


    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'mesero_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'cajero_id');
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_empleado');
    }
    //complementa
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    
    }
    //peiloap
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->getRolName(),
        ];
    }

    public function hasPermission(string $permission): bool
    {
       return $this->rol?->permissions() ?? [];
    }

    //products.view
    //public function hasPermission(string $permission): bool
    //{
       // return in_array($permission, $this->getPermissins(), true);
   // }
}
