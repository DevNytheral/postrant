<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pago extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pagos';

    protected $fillable = [
        'pedido_id',
        'cajero_id',
        'numero_comprobante',
        'tipo_comprobante',
        'metodo_pago',
        'subtotal',
        'impoconsumo',
        'propina',
        'total_pagado',
        'monto_efectivo',
        'monto_electronico',
        'cliente_documento',
        'cliente_nombre',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function cajero()
    {
        return $this->belongsTo(Usuario::class, 'cajero_id');
    }

    public function usuario()
    {
        return $this->cajero();
    }
}
