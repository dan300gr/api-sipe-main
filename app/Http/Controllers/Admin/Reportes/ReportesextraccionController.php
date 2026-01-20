<?php

namespace App\Http\Controllers\admin\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Estadoreporte;
use Illuminate\Http\Request;
use App\Http\Resources\Reporte\ReportesextraccionCollection;
use App\Http\Resources\Reporte\ReportesextraccionResource;

use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Fechasreporte;
use App\Models\Objetossustraidos;
use App\Models\Reportesextraccion;

class ReportesextraccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportesextraccion::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("observaciones_extraccion", "like", "%" . $search . "%")
            ->orderBy("id_reporte_extraccion", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "reporte" => ReportesextraccionCollection::make($reporte),
        ]);
    }

    public function showByCommonId(string $id)
    {

        // $reportes = Rolreporte::where("id_usuario", 1)
        //     ->where("tipo_rol_reporte", "sextraccion")
        //     ->get();

        // //verificar si esto se puede simplicar aun mas  ********************************************************
        // $reportesConRelacion = $reportes->flatMap(function ($reporte) {
        //     $datosRelacionados = Reportesextraccion::where('id_rol_reporte', $reporte->id_rol_reporte)->get();
        //     return $datosRelacionados->isNotEmpty() ? $datosRelacionados : [];
        // });

        // // return response()->json(["usuarios" => $reportes]);

        // if ($reportes->isEmpty()) {
        //     return response()->json(['message' => 'No se encontraron registros.'], 404);
        // }
        // // ReportesextraccionCollection::make($reportesConRelacion)
        // return response()->json(ReportesextraccionCollection::make($reportesConRelacion), 200);
    }



    public function config()
    {
        // $roles = Role::all();
        // $empresas = Empresa::all();

        // return response()->json([
        //     "roles" => $roles,
        //     "empresas" => $empresas
        // ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return response()->json([
        //     "message" => $request->all()
        // ]);
        
        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $reportefecha = Fechasreporte::create($request->only([
            'fecha_inicial',
            'hora_inicial',
            'hora_final'
        ]));

        $rolreporte = Rolreporte::create([
            'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => 'extraccion',
            'estado_rol_reporte' => '1', //pendiente
        ]);

        Estadoreporte::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'id_usuario' => $rolreporte->id_usuario,
            'estado_reporte' => 'Pendiente',
            'observaciones' => $request->observacion,
        ]);

        $reporte = Reportesextraccion::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'observaciones_extraccion' => $request->observacion,
            // 'estado_extraccion' => ,
        ]);

        Objetossustraidos::create([
            'id_reporte_extraccion' => $reporte->id_reporte_extraccion,
            'id_objeto_inventario' => $request->insumo_id,
            'cantidad' => $request->cantidad,
        ]);


        return response()->json([
            "message" => 200
            // "hora inicial" =>  $request->fecha_inicial,
            // "hora final" =>  $request->fecha_final,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $reporte = Reportesextraccion::findOrFail($id);
        // return response()->json([
        //     "reporte" => "Reportesextraccion::make(reporte),"
        // ]);
        return response()->json([
            "reporte" => ReportesextraccionResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $reportesextraccion  = Reportesextraccion::findOrFail($id);
            $rolreporte = $reportesextraccion->rolreporte;
            $fechareporte = $rolreporte->fecha();
            $estadoreporte = $rolreporte->estadoreporte();

            // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
            // $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            // $editfecha = $fechareporte->update($request->only([
            //     'fecha_inicial',
            //     'fecha_final'
            // ]));

            $estadoreporte->update(['observaciones' => $request->observacion]);

            // return response()->json([
            //     "message" => $request->all()
            // ]);
            $reportesextraccion->update(['observaciones_extraccion' => $request->observacion]);

            $reportesextraccion->objetossustraidos()->get()->each(fn($item) => $item->delete());

            Objetossustraidos::create([
            'id_reporte_extraccion' => $reportesextraccion->id_reporte_extraccion,
            'id_objeto_inventario' => $request->insumo_id,
            'cantidad' => $request->cantidad,
            ]);

            return response()->json([
            "message" => 200
            ]);
        } catch (\Exception $e) {
            return response()->json([
            "message" => "Error al actualizar el reporte.",
            "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reporte = Reportesextraccion::findOrFail($id);
        $reporte->objetossustraidos()->get()->each(fn($item) => $item->delete());
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
