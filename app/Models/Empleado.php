<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Empleado extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'empleado';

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'password' => 'hashed',
    ];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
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
}
