<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidatosreclutamientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // "id_familiar" => $this->resource->id_familiar,
            // "id_usuario" => $this->resource->id_usuario,
            // "nombre_familiar" => $this->resource->nombre_familiar,
            // "telefono_familiar" => $this->resource->telefono_familiar,
            // "parentesco_parentesco" => $this->resource->parentesco,
        ];
    }
}
