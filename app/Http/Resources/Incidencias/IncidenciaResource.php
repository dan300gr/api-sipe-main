<?php

namespace App\Http\Resources\Incidencias;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidenciaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->dactilar->users->foto,

            "name" => $this->resource->dactilar->users->name. ' ' . $this->resource->dactilar->users->app_paterno . ' ' . $this->resource->dactilar->users->app_materno,
            "departamento" => $this->resource->dactilar->users->departamento,
            "fecha_incidencia" => $this->resource->fecha_incidencia,
            "hora_incidencia" => $this->resource->hora_incidencia,
            "motivo_incidencia" => $this->resource->motivo_incidencia,
            "estado_incidencia" => $this->resource->estado_incidencia,
            "observaciones_incidencia" => $this->resource->observaciones_incidencia,

        ];
    }
}
