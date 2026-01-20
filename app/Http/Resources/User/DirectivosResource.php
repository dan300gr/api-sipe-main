<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DirectivosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            //directivos
            "id_directivo" => $this->resource->id_directivo,
            "id_usuario" => $this->resource->id_usuario,
            "area" => $this->resource->area,

            //directivo
            "name" => $this->resource->user->name,
            "app_paterno" => $this->resource->user->app_paterno,
            "app_materno" => $this->resource->user->app_materno,
            "foto" =>  env("APP_URL") . "storage/" . $this->resource->user->foto,
            "email" => $this->resource->user->email,

            "users" => $this->resource->user,
            "role_name" => $this->resource->user->roles->first()->name,
            "empresa" => $this->resource->user->empresa->nombre_empresa,

        ];
    }
}
