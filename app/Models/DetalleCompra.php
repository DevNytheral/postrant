<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//borrador logico
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleCompra extends Model
{
    protected $table = "detalle_compra";

    protected $fillable = [
        "id_compra",
        "id_insumo",
        "cantidad_comprada",
        "precio_unitario",
        "subtotal"
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function insumo()
    {
        return $this->belongsTo(Insumo::class);
    }
}
