<?php

namespace App\Http\Resources\Reporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportepaqueteriaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'id_rol_reporte' => $this->resource->id_rol_reporte,
            'nombre_destinatario' => $this->resource->nombre_destinatario,
            'direccion_entrega' => $this->resource->direccion_entrega,
            'tipo_paqueteria' => $this->resource->tipo_paqueteria,
            'telefono' => $this->resource->telefono,
            'email' => $this->resource->email,
            'guia' => env("APP_URL") . "storage/" . $this->resource->guia,

            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "rolreporte" => $this->resource->rolreporte,
            "role_name" =>  $this->resource->rolreporte->users->roles->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name . ' ' . $this->resource->rolreporte->users->app_paterno . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte->users->foto,
            "observaciones" => $this->resource->rolreporte->observaciones,

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,
            "empresa" => $this->resource->rolreporte->users->empresa->nombre_empresa,
        ];
    }
}
