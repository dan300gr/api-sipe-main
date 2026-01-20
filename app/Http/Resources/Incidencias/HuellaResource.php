<?php

namespace App\Http\Resources\Incidencias;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HuellaResource extends JsonResource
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
        ];
    }
}
