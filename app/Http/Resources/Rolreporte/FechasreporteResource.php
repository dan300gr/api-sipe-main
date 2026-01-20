<?php

namespace App\Http\Resources\Rolreporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FechasreporteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "id_fecha_reporte" => $this->resource->id_fecha_reporte,
            "fecha_inicial" => $this->resource->fecha_inicial,
            "fecha_final" => $this->resource->fecha_final,
            "hora_inicial" => $this->resource->hora_inicial,
            "hora_final" => $this->resource->hora_final,
        ];
    }
}
