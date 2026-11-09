<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Insumo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'insumo';

    protected $primaryKey = 'id_insumo';

    protected $fillable = [
        'nombre_insumo',
        'unidad_medida',
        'stock_actual',
        'stock_minimo',
        'costo_unitario_promedio',
    ];

    protected $casts = [
        'stock_actual'            => 'decimal:3',
        'stock_minimo'            => 'decimal:3',
        'costo_unitario_promedio' => 'decimal:2',
    ];

    // Relación: un insumo puede estar en varios registros de producto_insumo (recetas)
    public function productoInsumos()
    {
        return $this->hasMany(ProductoInsumo::class, 'id_insumo', 'id_insumo');
    }
}