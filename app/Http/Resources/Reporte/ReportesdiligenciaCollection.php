<?php

namespace App\Http\Resources\Reporte;

use App\Http\Resources\Reporte\ReportesdiligenciaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ReportesdiligenciaCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "data" => ReportesdiligenciaResource::collection($this->collection),
        ];
    }
}
