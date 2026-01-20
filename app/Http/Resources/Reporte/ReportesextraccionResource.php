<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportesextraccionResource extends JsonResource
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

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,

            "id_reporte_extraccion" => $this->resource->id_reporte_extraccion,
            "observaciones_extraccion" => $this->resource->observaciones_extraccion,

            "objetos_sustraidos" => ObjetossustraidosCollection::make($this->resource->objetossustraidos),

        ];
    }
}
