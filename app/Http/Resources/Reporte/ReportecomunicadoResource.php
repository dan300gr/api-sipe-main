<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportecomunicadoResource extends JsonResource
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
            "rolreporte"=> $this->resource->rolreporte,
            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name,
            
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,
            "app_paterno" =>  $this->resource->rolreporte->users->app_paterno,
            "app_materno" =>  $this->resource->rolreporte->users->app_materno,
            "tipo_comunicado" => $this->resource->tipo_comunicado,
            "id_reporte_comunicado" => $this->resource->id_reporte_comunicado,
            "comunicado" => env("APP_URL") . "storage/" . $this->resource->comunicado,

        ];
    }
}
