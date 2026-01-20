<?php

namespace App\Http\Resources\Rolreporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RolreporteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            //datos del reporte
            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "id_fecha_reporte" => $this->resource->id_fecha_reporte,
            "id_usuario" => $this->resource->id_usuario,
            "estado_rol_reporte" => $this->resource->estado_rol_reporte,
            "tipo_rol_reporte" => $this->resource->tipo_rol_reporte,
            "observaciones"  => $this->resource->observaciones,
            //fechas
            "fecha_inicial" => $this->resource->fecha->fecha_inicial,
            "fecha_final" => $this->resource->fecha->fecha_final,
            "hora_inicial" => $this->resource->fecha->hora_inicial,
            "hora_final" => $this->resource->fecha->hora_final,
            //el que levanto el reporte
            "name" => $this->resource->users->name,
            "app_paterno" => $this->resource->users->app_paterno,
            "app_materno" => $this->resource->users->app_materno,
            "foto" =>  env("APP_URL") . "storage/" . $this->resource->users->foto,
            "email" => $this->resource->users->email,
            //involucrados
            "involucrados" => $this->resource->involucrados,

        ];
    }
}
