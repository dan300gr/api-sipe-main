<?php

namespace App\Http\Resources\Ajustes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AjustesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            "id_ajuste_sipe" => $this->resource->id_ajuste_sipe,
            "gasto_cena" => $this->resource->gasto_cena,
            "gasto_comida" => $this->resource->gasto_comida,
            "gasto_desayuno" => $this->resource->gasto_desayuno,
            "gasto_gasolina" => $this->resource->gasto_gasolina,
            "tolerancia_retardo" => $this->resource->tolerancia_retardo,
            "tolerancia_faltas" => $this->resource->tolerancia_faltas,
            "gasto_hospedaje" => $this->resource->gasto_hospedaje,
            "numero_citas_medicas" => $this->resource->numero_citas_medicas,
            "meses_servicio_vehiculo" => $this->resource->meses_servicio_vehiculo,
            "meses_llantas_vehiculo" => $this->resource->meses_llantas_vehiculo,
            "dias_vacaciones" => $this->resource->dias_vacaciones,
            "dias_aumento_vacaciones_anual" => $this->resource->dias_aumento_vacaciones_anual,
            "hora_desayuno" => $this->resource->hora_desayuno,
            "hora_comida" => $this->resource->hora_comida,

            // "id_empresa" => $this->resource->empresa,
            // "direccion_empresa" => $this->resource->direccion_empresa,

        ];
    }
}
