<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_categoria'     => $this->id_categoria,
            'nombre_categoria' => $this->nombre_categoria,
            'descripcion'      => $this->descripcion,
            'activa'           => (bool) $this->activa,

            // Solo se incluye si la relación fue cargada
            'productos' => ProductoResource::collection($this->whenLoaded('productos')),

            // Solo se incluye si se usó withCount('productos')
            'productos_count' => $this->whenCounted('productos'),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}