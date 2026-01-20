<?php

namespace App\Http\Resources\Rolreporte;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class InvolucradosreporteCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "data" => InvolucradosreporteResource::collection($this->collection),
        ];
    }
}
