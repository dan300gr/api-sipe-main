<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportereclutamientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            "id_reporte_reclutamiento" => $this->resource->id_reporte_reclutamiento,
            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "rolreporte" => $this->resource->rolreporte,
            "estado_rol_reporte" => $this->resource->rolreporte->estado_rol_reporte,

            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,

            "nombre_puesto" =>  $this->resource->nombre_puesto,
            "tipo_puesto" =>  $this->resource->tipo_puesto,
            "sexo_rc" =>  $this->resource->sexo_rc,
            "edad_rc" =>  $this->resource->edad_rc,
            "carrera_rc" =>  $this->resource->carrera_rc,
            "experiencia_rc" =>  $this->resource->experiencia_rc,
            "habilidades_rc" =>  $this->resource->habilidades_rc,
            "conocimiento_rc" =>  $this->resource->conocimiento_rc,
            "funciones_rc" =>  $this->resource->funciones_rc,
            "tipo_contrato_rc" =>  $this->resource->tipo_contrato_rc,
            "contrato_ind_rc" =>  $this->resource->contrato_ind_rc,
            "salario_inicial_rc" =>  $this->resource->salario_inicial_rc,
            "salario_final_rc" =>  $this->resource->salario_final_rc,
            "jornada_rc" =>  $this->resource->jornada_rc,
            "ubicacion_rc" =>  $this->resource->ubicacion_rc,


        ];
    }
}
