<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Model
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
