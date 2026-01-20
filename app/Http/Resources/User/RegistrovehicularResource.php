<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegistrovehicularResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id_usuario" => $this->resource->id_usuario,
            "role_name" =>  $this->resource->users->roles->first()->name,
            "nameuser" =>  $this->resource->users->name . ' ' . $this->users->app_paterno . ' ' . $this->resource->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->users->foto,
            "email" =>  $this->resource->users->email,
            "departamento" =>  $this->resource->users->departamento,
            "puesto" =>  $this->resource->users->puesto,
            "empresa" => $this->resource->users->empresa->nombre_empresa,

            "id_servicios_vehicular"=> $this->resource->id_registros_vehicular,
            "tipo_vehiculo"=> $this->resource->tipo_vehiculo,
            "tipo_motor"=> $this->resource->tipo_motor,
            "rendimiento"=> $this->resource->rendimiento,
            "marca"=> $this->resource->marca,
            "modelo"=> $this->resource->modelo,
            "anio"=> $this->resource->anio,
            "kilometraje_total"=> $this->resource->kilometraje_total,
            "kilometraje_servicio"=> $this->resource->kilometraje_servicio,
            "kilometraje_llantas"=> $this->resource->kilometraje_llantas,
        ];

    }
}
