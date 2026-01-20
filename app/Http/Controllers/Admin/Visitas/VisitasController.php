<?php

namespace App\Http\Controllers\admin\Visitas;

use Carbon\Carbon;
use App\Models\Visitas;
use App\Models\Proveedores;
use App\Models\Rolreporte;
use App\Models\Fechasreporte;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Visita\VisitaResource;
use App\Http\Resources\Visita\VisitaCollection;
use App\Http\Resources\Visita\ProveedorCollection;

class VisitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $visitas = Visitas::where("id_usuario", "like", "%" . $search . "%")
            ->orWhere("motivo_visita", "like", "%" . $search . "%")
            ->orWhere("nombre_visita", "like", "%" . $search . "%")
            ->orWhere("fecha_visita", "like", "%" . $search . "%")
            ->orderBy("id_reporte_visita", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "visitas" => VisitaCollection::make($visitas),
        ]);
    }

    public function config()
    {
        $proveedor = Proveedores::all();

        return response()->json([
            "proveedor" => ProveedorCollection::make($proveedor),
            // "usuarios" => $usuarios
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $visitas_valido = Visitas::where("id_reporte_visita", $request->id_reporte_visita)->first();

        if ($visitas_valido) {
            return response()->json([
                "message" => 403,
                "message_text" => "El id del reporte ya existe"
            ]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_visita);
        $request->request->add(["fecha_visita" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $registro = Visitas::create($request->all());

        return response()->json([
            "message" => 200
            // "fecha" => $request->fecha_visita
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Visitas::findOrFail($id);
        return response()->json([
            "reporte" => VisitaResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reportevisitas  = Visitas::findOrFail($id);
        // $rolreporte = Rolreporte::findOrFail($reportevisitas->id_rol_reporte);
        // $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        // $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $editfecha = $fechareporte->update($request->only([
        //     'fecha_inicial',
        //     'fecha_final'
        // ]));
        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_visita);
        $request->request->add(["fecha_visita" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $reporte = $reportevisitas->update([
            'motivo_visita' => $request->motivo,
            'fecha_visita' => $request->fecha_visita,
            'hora_visita' => $request->hora_visita,
            'nombre_visita' => $request->nombre_visita,
            'estacionamiento_visita' => $request->estacionamiento,
            'id_proveedor' => $request->id_proveedor,
        ]);

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reporte = Visitas::findOrFail($id);
        $reporte->delete();
        
        return response()->json([
            "message" => 200
        ]);
    }
}
