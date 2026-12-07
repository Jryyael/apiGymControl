<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleApartadoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return ([
            'id' => $this->id,
            'apartado_id' => $this->apartado_id,
            'articulo_id' => $this->articulo_id,
            'articulo' => new ArticuloResource($this->whenLoaded('articulo')),
            'fecha_entrega_real' => $this->fecha_entrega_real,
            'observaciones' => $this->observaciones,
            'dias_retraso' => $this->dias_retraso,
        ]);
    }
}
