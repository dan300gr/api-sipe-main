<?php

namespace App\Http\Resources\Visita;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProveedorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_proveedor" => $this->resource->id_proveedor,

            "giro_proveedor" => $this->resource->giro_proveedor,
            "telefono_proveedor" => $this->resource->telefono_proveedor,
            "observaciones_proveedor" => $this->resource->observaciones_proveedor,

            "visitas" => $this->resource->visitas->first(),
        ];
    }
}
