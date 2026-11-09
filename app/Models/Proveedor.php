<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//borrador logico
use Illuminate\Database\Eloquent\SoftDeletes;


class Proveedor extends Model
{
    protected $table = "proveedor";
    protected $fillable = [
        "nit",
        "razon_social",
        "contacto",
        "telefono",
        "correo",
        "direccion",
        'estado'
    ];

    public function compras(){
        return $this->hasMany(Compra::class);
    }
}
