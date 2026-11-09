<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductoInsumo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'producto_insumo';

    protected $primaryKey = 'id_producto_insumo';

    protected $fillable = [
        'id_producto',
        'id_insumo',
        'cantidad_requerida',
    ];

    protected $casts = [
        'cantidad_requerida' => 'decimal:3',
    ];

    // Relación: un registro de receta pertenece a un producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    // Relación: un registro de receta pertenece a un insumo
    public function insumo()
    {
        return $this->belongsTo(Insumo::class, 'id_insumo', 'id_insumo');
    }
}