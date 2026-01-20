<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportegastoResource extends JsonResource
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
            "rolreporte" => $this->resource->rolreporte,
            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,
            "email" =>  $this->resource->rolreporte->users->email,
            "departamento" =>  $this->resource->rolreporte->users->departamento,
            "puesto" =>  $this->resource->rolreporte->users->puesto,

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,

            "id_reportes_gasto" => $this->resource->id_reportes_gasto,
            "tipo_gasto" => $this->resource->tipo_gasto,
            "importe_solicitado" => $this->resource->importe_solicitado,
            "concepto_gasto" => $this->resource->concepto_gasto,
            "descripcion_gasto" => $this->resource->descripcion_gasto,
            "forma_pago_gasto" => $this->resource->forma_pago_gasto,
            "factura" => $this->resource->factura,
            "rfc" => $this->resource->rfc,
            "beneficiariop" => $this->resource->beneficiariop,
            "banco" => $this->resource->banco,
            "cuenta" => $this->resource->cuenta,
            "clabe" => $this->resource->clabe,

        ];
    }
}
