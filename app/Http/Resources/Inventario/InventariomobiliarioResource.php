<?php

namespace App\Http\Resources\Inventario;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventariomobiliarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_inventario" => $this->resource->id_inventario_mobiliario,

            "nombre_mobiliario" => $this->resource->nombre_mobiliario,
            "modelo_mobiliario" => $this->resource->modelo_mobiliario,
            "descripcion_mobiliario" => $this->resource->descripcion_mobiliario,
            
            "id_inventario_general" => $this->resource->id_inventario_general,
            "nombre_bodega" => $this->resource->general->nombre_bodega,

            "id_reporte_resguardo" => $this->resource->id_reporte_resguardo,
            "tipo_resguardo" => $this->resource->resguardo->tipo_resguardo,
            "evidencia_resguardo" => env("APP_URL") . "storage/" . $this->resource->resguardo->evidencia_resguardo,

            "observaciones" =>  $this->resource->resguardo->rolreporte->observaciones,
            "estado_rol_reporte" =>  $this->resource->resguardo->rolreporte->estado_rol_reporte,
            "tipo_rol_reporte" =>  $this->resource->resguardo->rolreporte->tipo_rol_reporte,

            "username" => $this->resource->resguardo->rolreporte->users->name . ' ' . $this->resource->resguardo->rolreporte->users->app_paterno . ' ' . $this->resource->resguardo->rolreporte->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->resguardo->rolreporte->users->foto,
            "role_name" =>  $this->resource->resguardo->rolreporte->users->roles->first()->name,
            "email" =>  $this->resource->resguardo->rolreporte->users->email,
            "departamento" =>  $this->resource->resguardo->rolreporte->users->departamento,
            "puesto" =>  $this->resource->resguardo->rolreporte->users->puesto,

            "fecha_inicial" =>  $this->resource->resguardo->rolreporte->fecha->fecha_inicial,
            "fecha_final" =>  $this->resource->resguardo->rolreporte->fecha->fecha_final,
            "hora_inicial" =>  $this->resource->resguardo->rolreporte->fecha->hora_inicial,
            "hora_final" => $this->resource->resguardo->rolreporte->fecha->hora_final,
        ];
    }
}
