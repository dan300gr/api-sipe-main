<?php

namespace App\Http\Resources\Incidencias;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class HuellaCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "data" => HuellaResource::collection($this->collection),
        ];
    }
}
