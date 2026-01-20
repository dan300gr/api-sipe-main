<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ObjetossustraidosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            // "id_objeto_sustraido" => $this->resource->id_objeto_sustraido,

            "id_reporte_extraccion" => $this->resource->id_reporte_extraccion,
            "id_objeto_inventario" => $this->resource->id_objeto_inventario,
            "cantidad" => $this->resource->cantidad,
            "resguardo" => ReporteresguardoResource::make($this->resource->resguardo),
            // "categoria" => $this->resource->inventarioinsumos->categoria

        ];
    }
}
