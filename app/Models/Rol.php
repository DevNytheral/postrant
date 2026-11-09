<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rol extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rol';

    protected $fillable = [
        'nombre_rol',
        'descripcion',
    ];

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'id_rol');
    }
}
