<?php

namespace App\Http\Controllers\admin\Incidencias;

use App\Models\Huellas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Reporte_incidencias;
use App\Http\Controllers\Controller;
use App\Http\Resources\Incidencias\IncidenciaCollection;

class IncidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $huella = Huellas::findOrFail(10);

        $reporte = Reporte_incidencias::where("id_huella_usuario", "like", "%" . $search . "%")
            ->orWhere("fecha_incidencia", "like", "%" . $search . "%")
            ->orWhere("hora_incidencia", "like", "%" . $search . "%")
            ->orWhere("motivo_incidencia", "like", "%" . $search . "%")
            ->orWhere("estado_incidencia", "like", "%" . $search . "%")
            ->orderBy("id_incidencia", "desc")
            ->get();
        return response()->json([
            // "incidencias" => "hola",
            "incidencias" => IncidenciaCollection::make($reporte),
            "huella" => $huella
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $reporte = Reporte_incidencias::findOrFail($id);
        // return response()->json([
        //     "incidencia" => Reporte_incidencias::make($reporte),
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $reporteincidencia  = Reporte_incidencias::findOrFail($id);

            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_incidencia);
            $request->request->add(["fecha_incidencia" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);
            // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            // $reporteincidencia->update([
            //     'nombre_destinatario' => $request->nombre,
            //     'direccion_entrega' => $request->direccion_entrega,
            //     'tipo_paqueteria' => $request->tipo_paqueteria,
            //     'telefono' => $request->telefono,
            //     'email' => $request->email,
            //     // 'guia' => $request->guia,
            // ]);

            return response()->json([
                "message" => 200
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => 500,
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reporte = Reporte_incidencias::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
