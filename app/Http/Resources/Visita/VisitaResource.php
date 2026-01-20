<?php

namespace App\Http\Resources\Visita;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_reporte_visita" => $this->resource->id_reporte_visita,
            "motivo_visita" => $this->resource->motivo_visita,
            "fecha_visita" => $this->resource->fecha_visita,
            "hora_visita" => $this->resource->hora_visita,
            "nombre_visita" => $this->resource->nombre_visita,
            "estacionamiento_visita" => $this->resource->estacionamiento_visita,
            "id_usuario" => $this->resource->id_usuario,
            "id_proveedor" => $this->resource->id_proveedor,

            "proveedor" => $this->resource->proveedores->giro_proveedor,
            
            "nameuser" =>  $this->resource->users->name . ' ' . $this->resource->users->app_paterno . ' ' . $this->resource->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->users->foto,



            "puesto" => $this->resource->users->puesto,
            "departamento" => $this->resource->users->departamento,
            "empresa" => $this->resource->users->empresa->nombre_empresa,
            // "rol" => $this->resource->rol
        ];
    }
}
