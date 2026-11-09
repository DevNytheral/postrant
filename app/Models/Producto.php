<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'producto';

    protected $fillable = [
        'nombre_producto',
        'descripcion',
        'precio',
        'disponible',
        'id_categoria',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function productoInsumos()
    {
        return $this->hasMany(ProductoInsumo::class, 'id_producto');
    }

    public function detallePedidos()
    {
        return $this->hasMany(DetallePedido::class, 'producto_id');
    }
}
