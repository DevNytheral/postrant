<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// borrador logico
use Illuminate\Database\Eloquent\SoftDeletes;

class PrediccionIa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'prediccion_ia';

    protected $fillable = [
        'id_insumo',
        'fecha_generacion',
        'horizonte_dias',
        'consumo_estimado',
        'stock_recomendado',
        'nivel_riesgo',
        'estado',
        'observacion',
    ];

    public function insumo()
    {
        return $this->belongsTo(Insumo::class, 'id_insumo');
    }
}
