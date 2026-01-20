<?php

namespace App\Http\Resources\Rolreporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvolucradosreporteResource extends JsonResource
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
            "id_usuario" => $this->resource->id_usuario,
            "id_involucrado_reporte" => $this->resource->id_involucrado_reporte,
            // "rol_involucrado" => $this->resource->rol_involucrado,
            "motivo_involucrado" => $this->resource->motivo_involucrado,
            //usuario
            "name" => $this->resource->user->name . ' ' . $this->resource->user->app_paterno . ' ' . $this->resource->user->app_materno,
            "foto" =>  env("APP_URL") . "storage/" . $this->resource->user->foto,
            "email" => $this->resource->user->email,
            "rol_involucrado" => $this->resource->user->puesto,
            "departamento" => $this->resource->user->departamento,


            //rol reporte
            // "estado_rol_reporte" => $this->resource->rolReporte->estado_rol_reporte,
            // "name_usuario_reporte" => $this->resource->rolReporte->user->name,
            // "foto_usuario_reporte" =>  env("APP_URL") . "storage/" . $this->resource->rolReporte->user->foto,

        ];
    }
}
