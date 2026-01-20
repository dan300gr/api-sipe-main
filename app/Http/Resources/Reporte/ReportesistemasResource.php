<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportesistemasResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_reporte_sistemas" => $this->resource->id_reportes_sistemas,

            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,
            "email" =>  $this->resource->rolreporte->users->email,
            "departamento" =>  $this->resource->rolreporte->users->departamento,
            "puesto" =>  $this->resource->rolreporte->users->puesto,

            "estado_rol_reporte" => $this->resource->rolreporte->estado_rol_reporte,
            "observaciones" => $this->resource->rolreporte->observaciones,

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,

            "motivo_sistemas" =>  $this->resource->motivo_sistemas,
            "evidencia" =>  env("APP_URL") . "storage/" .  $this->resource->evidencia,

            "empresa" => $this->resource->rolreporte->users->empresa->nombre_empresa,
            "id_usuario" => $this->resource->rolreporte->users->id

        ];
    }
}
