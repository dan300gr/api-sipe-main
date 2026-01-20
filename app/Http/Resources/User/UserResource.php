<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Empresa\EmpresaResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->resource->id,
            "name" => $this->resource->name,
            "email" => $this->resource->email,
            "password" => $this->resource->password,
            "app_paterno" => $this->resource->app_paterno,
            "app_materno" => $this->resource->app_materno,
            "fecha_nacimiento" => $this->resource->fecha_nacimiento ? Carbon::parse($this->resource->fecha_nacimiento)->format("m/d/y"): NULL,
            "sexo" => $this->resource->sexo,
            "fecha_ingreso" => $this->resource->fecha_ingreso ? Carbon::parse($this->resource->fecha_ingreso)->format("m/d/y"): NULL,
            "fecha_egreso" => $this->resource->fecha_egreso ? Carbon::parse($this->resource->fecha_egreso)->format("m/d/y"): NULL,
            "estado_civil" => $this->resource->estado_civil,
            "direccion" => $this->resource->direccion,
            "departamento" => $this->resource->departamento,
            "puesto" => $this->resource->puesto,
            "tipo_contratacion" => $this->resource->tipo_contratacion,
            "telefono" => $this->resource->telefono,
            "foto" =>  env("APP_URL") . "storage/" . $this->resource->foto,
            "id_empresa" => $this->resource->id_empresa,
            "nombre_empresa" => $this->resource->empresa->nombre_empresa,
            // "empresa" => new EmpresaResource($this->empresa),// relacion con la funcion *empresa* en el modelo
            // "empresa" => User::findOrFail($this->resource->id_empresa)->empresa_rltn,
            "role" => $this->resource->roles->first(),
            "rol" => $this->resource->roles->first()->name,


            // "nombre_familiar" => $this->resource->familiares->nombre_familiar,
            // "telefono_familiar" => $this->resource->familiares->telefono_familiar,
            // "parentesco" => $this->resource->familiares->parentesco,
            "familiar" => $this->resource->familiares->first(),

        ];
    }
}
