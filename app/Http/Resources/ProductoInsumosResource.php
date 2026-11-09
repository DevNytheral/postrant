<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoInsumosResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_producto_insumo' => $this->id_producto_insumo,
            'id_producto'        => $this->id_producto,
            'id_insumo'          => $this->id_insumo,
            'cantidad_requerida' => (float) $this->cantidad_requerida,

            // Solo se incluyen si las relaciones fueron cargadas
            'producto' => new ProductoResource($this->whenLoaded('producto')),
            'insumo'   => new InsumoResource($this->whenLoaded('insumo')),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}