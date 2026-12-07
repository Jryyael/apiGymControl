<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApartadoResource extends JsonResource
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
            'socio_id' => $this->socio_id,
            'socio' => new SocioResource($this->whenLoaded('socio')),
            'fecha_apartado' => $this->fecha_apartado,
            'fecha_entrega_esperada' => $this->fecha_entrega_esperada,
            'detalles' => new DetalleApartadoCollection($this->whenLoaded('detalles')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }
}
