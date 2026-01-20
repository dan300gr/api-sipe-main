<?php

namespace App\Http\Resources\Nomina;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NominaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_recibo_nomina" => $this->resource->id_recibo_nomina,
            "id_usuario" => $this->resource->id_usuario,
            "name" => $this->resource->users->name,
            "app_paterno" => $this->resource->users->app_paterno,
            "app_materno" => $this->resource->users->app_materno,
            "foto" =>  env("APP_URL") . "storage/" . $this->resource->users->foto,
            "folio_nomina" => $this->resource->folio_nomina,
            "archivo_nomina" =>  env("APP_URL") . "storage/" . $this->resource->archivo_nomina,

            "puesto" => $this->resource->users->puesto,
            "departamento" => $this->resource->users->departamento,
            "empresa" => $this->resource->users->empresa->nombre_empresa,
            "role" => $this->resource->users->roles->first()->name,

        ];
    }
}
