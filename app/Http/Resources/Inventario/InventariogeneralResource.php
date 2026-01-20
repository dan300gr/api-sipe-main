<?php

namespace App\Http\Resources\Inventario;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventariogeneralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // "id" => $this->resource->id,
            // "name" => $this->resource->name,
            // "fecha_nacimiento" => $this->resource->fecha_nacimiento ? Carbon::parse($this->resource->fecha_nacimiento)->format("m/d/y"): NULL,
            // "foto" =>  env("APP_URL") . "storage/" . $this->resource->foto,
            // "id_inventario_general" => $this->resource->id_inventario_general,
            "nombre_empresa" => $this->resource->empresa->nombre_empresa,
            "id_inventario_general" => $this->resource->id_inventario_general,
            "nombre_bodega" => $this->resource->nombre_bodega,
            "tipo_bodega" => $this->resource->tipo_bodega,
            "descripcion_bodega" => $this->resource->descripcion_bodega,
            "id_empresa" => $this->resource->id_empresa,
        ];
    }
}
