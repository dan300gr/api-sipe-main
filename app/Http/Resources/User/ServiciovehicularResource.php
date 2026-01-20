<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiciovehicularResource extends JsonResource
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
            "role_name" =>  $this->resource->user->users->roles->first()->name,
            "nameuser" =>  $this->resource->users->name . ' ' . $this->users->app_paterno . ' ' . $this->resource->users->app_materno,
            "fotouser" =>  env("APP_URL") . "storage/" . $this->resource->users->foto,
            "email" =>  $this->resource->users->email,
            "departamento" =>  $this->resource->users->departamento,
            "puesto" =>  $this->resource->users->puesto,
        ];
    }
}
