<?php

namespace App\Http\Resources\Reporte;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Rolreporte\EstadoreporteResource;
use App\Http\Resources\Rolreporte\InvolucradosreporteResource;



class ReportesdiligenciaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [


            "id_reporte_diligencia" => $this->resource->id_reporte_diligencia,
            "tipo_diligencia" => $this->resource->tipo_diligencia,
            "motivo_diligencia" => $this->resource->motivo_diligencia,
            "coord_rutas" => $this->resource->coord_rutas,
            "id_reporte_gasto" => $this->resource->id_reporte_gasto,
            'gasto_comida' => $this->resource->gasto_comida,
            'gasto_gasolina' => $this->resource->gasto_gasolina,
            'gasto_hospedaje' => $this->resource->gasto_hospedaje,

            "id_rol_reporte" => $this->resource->id_rol_reporte,
            "rolreporte" => $this->resource->rolreporte,
            "role_name" =>  $this->resource->rolreporte->users->roles
                ->first()->name,
            "nameuser" =>  $this->resource->rolreporte->users->name
                . ' ' . $this->resource->rolreporte->users->app_paterno
                . ' ' . $this->resource->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->rolreporte
                ->users->foto,
            "observaciones" => $this->resource->rolreporte->observaciones,

            "fecha_inicial" =>  $this->resource->rolreporte->fecha->fecha_inicial ?  Carbon::parse($this->resource->rolreporte->fecha->fecha_inicial)->format("Y-m-d"): NULL,
            "fecha_final" => $this->resource->rolreporte->fecha->fecha_final ? Carbon::parse($this->resource->rolreporte->fecha->fecha_final)->format("Y-m-d"): NULL,
            "hora_inicial" =>  $this->resource->rolreporte->fecha->hora_inicial,
            "hora_final" =>  $this->resource->rolreporte->fecha->hora_final,
            "empresa" => $this->resource->rolreporte->users->empresa
                ->nombre_empresa,

            // "involucrados" => $this->resource->rolreporte->involucrados,

            "created_at" =>  Carbon::parse($this->resource->rolreporte->created_at)->format("Y-m-d H:i:s"),
            "estado_reporte" => EstadoReporteresource::collection($this->resource->rolreporte->estadoreporte),
            "involucrados" => InvolucradosreporteResource::collection($this->resource->rolreporte->involucrados),



        ];
    }
}
