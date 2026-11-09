<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//borrador logico
use Illuminate\Database\Eloquent\SoftDeletes;

class Compra extends Model
{
    protected $table = "compra";

    protected $fillable = [
        "numero_factura_proveedor",
        "fecha_compra",
        "total_compra",
        "id_proveedor",
        "id_empleado"
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class);
    }
}
