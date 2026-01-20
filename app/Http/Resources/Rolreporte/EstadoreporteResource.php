<?php

namespace App\Http\Resources\Rolreporte;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EstadoreporteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            //estado reporte
            "id_estado_reporte" => $this->resource->id_estado_reporte,
            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "id_usuario" => $this->resource->id_usuario,
            "estado_reporte" => $this->resource->estado_reporte,
            "observaciones" => $this->resource->observaciones,
            "created_at" =>   Carbon::parse($this->resource->rolreporte->created_at)->format("d-m-Y H:i:s"),
            //el que levanto el estado reporte
            "name" => $this->resource->user->name . ' ' . $this->resource->user->app_paterno,
            "foto" =>  env("APP_URL") . "storage/" . $this->resource->user->foto,
            "email" => $this->resource->user->email,
            "role_name" =>  $this->resource->user->roles->first()->name,
            "departamento" =>  $this->resource->user->departamento,
            "puesto" =>  $this->resource->user->puesto,
        ];
    }
}
