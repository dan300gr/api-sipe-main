<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportepermisoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_reportes_permiso" => $this->resource->id_reportes_permiso,
            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "rolreporte" => $this->resource->rolreporte,
            "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,
            
            "id_usuario" => $this->resource->rolreporte->users->id,
            "email" =>  $this->resource->rolreporte->users->email,
            "empresa" => $this->resource->rolreporte->users->empresa->nombre_empresa,
            "departamento" =>  $this->resource->rolreporte->users->departamento,
            "puesto" =>  $this->resource->rolreporte->users->puesto,
            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,

            "observaciones" =>  $this->resource->rolreporte->observaciones,

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,
            
            "tipo_permiso" =>  $this->resource->tipo_permiso,
            "motivo_permiso" =>  $this->resource->motivo,
            "created_at" =>  substr($this->resource->created_at, 0, 10),
            "evidencia_permiso" =>  env("APP_URL") . "storage/" . $this->resource->evidencia_permiso,
            // "fecha_solicitada_inicio" =>  $this->resource->fecha_solicitada_inicio,
            // "fecha_solicitada_fin" =>  $this->resource->fecha_solicitada_fin,

        ];
    }
}
