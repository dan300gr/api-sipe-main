<?php

namespace App\Http\Resources\Empresa;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpresaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_empresa" => $this->resource->id_empresa,
            "nombre_empresa" => $this->resource->nombre_empresa,
            "direccion_empresa" => $this->resource->direccion_empresa,
            "url_maps" => $this->resource->url_maps,
            "celular_empresa" => $this->resource->celular_empresa,
            "rfc_empresa" => $this->resource->rfc_empresa,
            "ssd_wiffi" => $this->resource->ssd_wiffi,
            "pass_wiffi" => $this->resource->pass_wiffi,
            "num_servicio_luz" => $this->resource->num_servicio_luz,
            "num_servicio_telefono" => $this->resource->num_servicio_telefono,
            "created_at" => $this->resource->created_at->format("Y-m-d h:i:s"),
            "imagen_logo" => env("APP_URL")."storage/".$this->resource->imagen_logo,
            "ajustes" => $this->resource->ajustes,

        ];
    }
}
