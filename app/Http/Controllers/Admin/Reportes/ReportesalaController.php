<?php

namespace App\Http\Controllers\admin\Reportes;

use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Reportesala;

use Illuminate\Http\Request;
use App\Models\Fechasreporte;
use App\Http\Controllers\Controller;
use App\Http\Resources\Reporte\ReportesalaResource;
use App\Http\Resources\Reporte\ReportesalaCollection;
use App\Models\Inventarioinsumos;
use App\Models\Reportesextraccion;
use App\Models\Objetossustraidos;

class ReportesalaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportesala::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("motivo_sala", "like", "%" . $search . "%")
            ->orWhere("reunion_virtual", "like", "%" . $search . "%")
            ->orWhere("tipo_sala", "like", "%" . $search . "%")
            ->orderBy("id_reporte_sala", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "sala" => ReportesalaCollection::make($reporte),
        ]);
    }


    public function showByCommonId(string $id)
    {

        $reportes = Rolreporte::where("id_usuario", $id)
            ->where("tipo_rol_reporte", "sala")
            ->get();

        //verificar si esto se puede simplicar aun mas  ********************************************************
        $reportesConRelacion = $reportes->flatMap(function ($reporte) {
            $datosRelacionados = Reportesala::where('id_rol_reporte', $reporte->id_rol_reporte)->get();
            return $datosRelacionados->isNotEmpty() ? $datosRelacionados : [];
        });

        // return response()->json(["usuarios" => $reportes]);

        if ($reportes->isEmpty()) {
            return response()->json(['message' => 'No se encontraron registros.'], 404);
        }
        // ReportesaludCollection::make($reportesConRelacion)
        return response()->json(ReportesalaCollection::make($reportesConRelacion), 200);
    }



    public function config()
    {
        $insumos = Inventarioinsumos::all();
        // $empresas = Empresa::all();

        return response()->json([
            "insumos" => $insumos,
            // "empresas" => $empresas
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $reunion_valida = Reportesala::where("id_rol_reporte", $request->id_rol_reporte)->first();

            if ($reunion_valida) {
                return response()->json([
                    "message" => 403,
                    "message_text" => "El id del reporte ya existe"
                ]);
            }

            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
            $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $reportefecha = Fechasreporte::create($request->only([
                'fecha_inicial',
                'fecha_final',
                'hora_inicial',
                'hora_final',
            ]));

            $rolreporte = Rolreporte::create([
                'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
                'id_usuario' => $request->id_usuario,
                'tipo_rol_reporte' => $request->tipo_rol_reporte,
                'estado_rol_reporte' => $request->estado_rol_reporte,
                // 'observaciones' =>   ***$request->insumos***,
            ]);

            $extraccion = Reportesextraccion::create([
                'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'observaciones_extraccion' => 'Para juntas en sala',
                // 'estado_extraccion' => ,
            ]);

            $insumos = json_decode($request->insumos, true);
            foreach ($insumos as $insumo) {
                Objetossustraidos::create([
                    'id_reporte_extraccion' => $extraccion->id_reporte_extraccion,
                    'id_objeto_inventario' => (int)$insumo['insumo_id'],
                    'cantidad' => (int)$insumo['cantidad'],
                ]);
            }

            $reporte = Reportesala::create([
                'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'motivo_sala' => $request->motivo_sala,
                'tipo_sala' => $request->tipo_sala,
                'reunion_virtual' => $request->reunion_virtual,
                'empresa' => $request->empresa,
                'reporte_extraccion_id' => $extraccion->id_reporte_extraccion,
            ]);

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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Reportesala::findOrFail($id);
        return response()->json([
            "reporte" => ReportesalaResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $reportesala = Reportesala::findOrFail($id);
            $rolreporte = Rolreporte::findOrFail($reportesala->id_rol_reporte);
            $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);


            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
            $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $fechareporte->update($request->only([
                'fecha_inicial',
                'fecha_final',
                'hora_inicial',
                'hora_final',
            ]));

            // $rolreporte->update([
            //     'observaciones' => $request->insumos,
            // ]);
            // Eliminar registros relacionados previos
            $extraccion = Reportesextraccion::where('id_rol_reporte', $rolreporte->id_rol_reporte)
                ->first();
            if ($extraccion) {
                Objetossustraidos::where('id_reporte_extraccion', $extraccion->id_reporte_extraccion)
                    ->get()
                    ->each(fn($obj) => $obj->delete());
                // $extraccion->delete();
            }

            // Crear nuevos registros de extraccion e insumos
            $extraccion->update([
                'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'observaciones_extraccion' => 'Para juntas en sala',
                // 'estado_extraccion' => ,
            ]);

            $insumos = json_decode($request->insumos, true);
            foreach ($insumos as $insumo) {
                Objetossustraidos::create([
                    'id_reporte_extraccion' => $extraccion->id_reporte_extraccion,
                    'id_objeto_inventario' => (int)$insumo['insumo_id'],
                    'cantidad' => (int)$insumo['cantidad'],
                ]);
            }

            $reportesala->update([
                'empresa' => $request->empresa,
                'motivo_sala' => $request->motivo_sala,
                'tipo_sala' => $request->tipo_sala,
                'reunion_virtual' => $request->reunion_virtual,
                'reporte_extraccion_id' => $extraccion->id_reporte_extraccion,
            ]);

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
        $reporte = Reportesala::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
