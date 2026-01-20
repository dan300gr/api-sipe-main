<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Rolreporte\EstadoreporteResource;
use App\Http\Resources\Reporte\ReportesextraccionResource;
use App\Models\Reportesextraccion;

class ReportesalaResource extends JsonResource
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
            "rolreporte" => $this->resource->rolreporte,
            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,
            "email" =>  $this->resource->rolreporte->users->email,
            "departamento" =>  $this->resource->rolreporte->users->departamento,
            "puesto" =>  $this->resource->rolreporte->users->puesto,

            "estado_reporte" => EstadoReporteresource::collection($this->resource->rolreporte->estadoreporte),

            "estado_rol_reporte" => $this->resource->rolreporte->estado_rol_reporte,
            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,
            "observaciones" =>  $this->resource->rolreporte->observaciones,

            "id_reporte_sala" =>  $this->resource->id_reporte_sala,
            "motivo_sala" =>  $this->resource->motivo_sala,
            "tipo_sala" =>  $this->resource->tipo_sala,
            "reunion_virtual" =>  $this->resource->reunion_virtual,
            "liga_videoconferencia" =>  $this->resource->liga_videoconferencia,
            "empresa" =>  $this->resource->empresa,

            "reporte_extraccion" => ReportesextraccionResource::make($this->resource->rolreporte->reportesextraccion->first())

        ];
    }
}
