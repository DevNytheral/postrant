<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mesa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mesa';

    protected $fillable = [
        'numero_mesa',
        'capacidad',
        'ubicacion',
        'estado',
    ];

    protected $casts = [
        'capacidad' => 'integer',
    ];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'mesa_id');
    }

    public function pedidoActivo()
    {
        return $this->hasOne(Pedido::class, 'mesa_id')
            ->whereIn('estado', ['abierto', 'en_cuenta'])
            ->latestOfMany();
    }
}
