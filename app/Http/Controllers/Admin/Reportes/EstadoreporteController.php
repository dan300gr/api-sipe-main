<?php

namespace App\Http\Controllers\admin\Reportes;

use App\Http\Controllers\Controller;
use App\Http\Resources\Rolreporte\EstadoreporteResource;
use App\Models\Estadoreporte;
use Illuminate\Http\Request;

class EstadoreporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        //   $search = $request->search;

        // $reporte = Reportegrafico::where("id_rol_reporte", "like", "%" . $search . "%")
        //     ->orWhere("nombre_disenio", "like", "%" . $search . "%")
        //     ->orWhere("tipo_archivo", "like", "%" . $search . "%")
        //     ->get();
        // return response()->json([
        //     // "empresas" => $empresa,
        //     "reporte" => ReportegraficoCollection::make($reporte),
        // ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Estadoreporte::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $reporte = Estadoreporte::findOrFail($id);
        return response()->json([
            "reporte" => EstadoreporteResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
        $user = Estadoreporte::findOrFail($id);
        $user->update($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

        $reporte = Estadoreporte::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
