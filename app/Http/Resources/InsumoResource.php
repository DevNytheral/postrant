<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InsumoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $stockActual = (float) $this->stock_actual;
        $stockMinimo = (float) $this->stock_minimo;

        return [
            'id_insumo'               => $this->id_insumo,
            'nombre_insumo'           => $this->nombre_insumo,
            'unidad_medida'           => $this->unidad_medida,
            'stock_actual'            => $stockActual,
            'stock_minimo'            => $stockMinimo,
            'costo_unitario_promedio' => (float) $this->costo_unitario_promedio,

            // Indicador calculado: true cuando hay que reabastecer
            'stock_bajo' => $stockActual <= $stockMinimo,

            // Solo se incluye si la relación fue cargada
            'recetas' => $this->whenLoaded('productoInsumos'),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}