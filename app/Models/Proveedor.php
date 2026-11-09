<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// borrador logico
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'proveedor';

    protected $fillable = [
        'nit',
        'razon_social',
        'contacto',
        'telefono',
        'correo',
        'direccion',
        'estado',
    ];

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }
}
