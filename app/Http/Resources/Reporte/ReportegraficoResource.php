<?php

namespace App\Http\Resources\Reporte;

// use App\Http\Resources\Rolreporte\EstadoreporteCollection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Rolreporte\EstadoreporteResource;

class ReportegraficoResource extends JsonResource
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
            
            "primer_estado" => $this->resource->rolreporte->estado_rol_reporte,
            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial ?  Carbon::parse($this->resource->rolreporte->fecha->fecha_inicial)->format("d-m-Y H:i:s"):NULL,
            "fecha_final" =>  $this->resource->rolreporte->fecha->fecha_final ?  Carbon::parse( $this->resource->rolreporte->fecha->fecha_final)->format("d-m-Y H:i:s"):NULL,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,
            "observaciones" =>  $this->resource->rolreporte->observaciones,

            "id_reporte_grafico" => $this->resource->id_reporte_grafico,
            "nombre_disenio" => $this->resource->nombre_disenio,
            "especificaciones" => $this->resource->especificaciones,
            "tipo_archivo" => $this->resource->tipo_archivo,
            "liga_archivo" => $this->resource->liga_archivo,

            "empresa" => $this->resource->rolreporte->users->empresa->nombre_empresa,
            "id_usuario" => $this->resource->rolreporte->users->id,

            "created_at" =>  Carbon::parse($this->resource->rolreporte->created_at)->format("d-m-Y H:i:s"),
            "estado_reporte" => EstadoReporteresource::collection($this->resource->rolreporte->estadoreporte),

        ];
    }
}
