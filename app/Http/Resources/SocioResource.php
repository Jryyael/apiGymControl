<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SocioResource extends JsonResource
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
            'clave' => $this->clave,
            'nombre' => $this->nombre,
            'telefono' => $this->telefono,
            'ficha' => new FichaResource($this->whenLoaded('ficha')),
            'apartados' => ApartadoResource::collection($this->whenLoaded('apartados')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }
}
