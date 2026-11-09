<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_producto'     => $this->id_producto,
            'nombre_producto' => $this->nombre_producto,
            'descripcion'     => $this->descripcion,
            'precio'          => (float) $this->precio,
            'disponible'      => (bool) $this->disponible,
            'id_categoria'    => $this->id_categoria,

            // Solo se incluye si la relación fue cargada (evita consultas N+1 ocultas)
            'categoria' => $this->whenLoaded('categoria', fn () => [
                'id_categoria'     => $this->categoria->id_categoria,
                'nombre_categoria' => $this->categoria->nombre_categoria,
            ]),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}