<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CotizacionesgastoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // "id_rol_reporte" => $this->resource->id_rol_reporte,
            // "rolreporte" => $this->resource->rolreporte,
            // "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            // "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            // "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,

        ];
    }
}
