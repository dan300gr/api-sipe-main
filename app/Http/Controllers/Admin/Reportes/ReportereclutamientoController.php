<?php

namespace App\Http\Controllers\admin\Reportes;

use Carbon\Carbon;
use App\Models\Rolreporte;

use Illuminate\Http\Request;
use App\Models\Fechasreporte;
use App\Http\Controllers\Controller;
use App\Models\Reportereclutamiento;
use App\Http\Resources\Reporte\ReportereclutamientoCollection;
use App\Http\Resources\Reporte\ReportereclutamientoResource;

class ReportereclutamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportereclutamiento::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("nombre_puesto", "like", "%" . $search . "%")
            ->orWhere("tipo_puesto", "like", "%" . $search . "%")
            ->orWhere("tipo_contrato_rc", "like", "%" . $search . "%")
            ->orderBy("id_reporte_reclutamiento", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "reclutamiento" => ReportereclutamientoCollection::make($reporte),
        ]);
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

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $reportefecha = Fechasreporte::create($request->only([
            'fecha_inicial',
            'fecha_final',
            'hora_inicial',
            'hora_final'
        ]));

        $rolreporte = Rolreporte::create([
            'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => $request->tipo_rol_reporte,
            'estado_rol_reporte' => $request->estado_rol_reporte,
        ]);

        $reporte = Reportereclutamiento::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'tipo_puesto' => $request->tipo_puesto,
            'carrera_rc' => $request->carrera_rc,
            'experiencia_rc' => $request->experiencia_rc,
            'funciones_rc' => $request->funciones_rc,
            'sexo_rc' => $request->sexo_rc,
            'habilidades_rc' => $request->habilidades_rc,
            'edad_rc' => $request->edad_rc,
            'nombre_puesto' => $request->nombre_puesto,
            'jornada_rc' => $request->jornada_rc,
            'conocimiento_rc' => $request->conocimiento_rc,
            'ubicacion_rc' => $request->ubicacion_rc,

        ]);

        return response()->json([
            "message" => 200
            // "data" =>  "holaaa",
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Reportereclutamiento::findOrFail($id);
        return response()->json([
            "reporte" => ReportereclutamientoResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $Reclutamiento  = ReporteReclutamiento::findOrFail($id);
        // $rolreporte = Rolreporte::findOrFail($Reclutamiento->id_rol_reporte);
        // $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        // // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        // // $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $editfecha = $fechareporte->update($request->only([
        //     'fecha_inicial',
        //     // 'fecha_final'
        // ]));

        $reporte = $Reclutamiento->update([
            'nombre_puesto' => $request->nombre_puesto,
            'tipo_puesto' => $request->tipo_puesto,
            'sexo_rc' => $request->sexo_rc,
            'edad_rc' => $request->edad_rc,
            'carrera_rc' => $request->carrera_rc,
            'experiencia_rc' => $request->experiencia_rc,
            'habilidades_rc' => $request->habilidades_rc,
            'conocimiento_rc' => $request->conocimiento_rc,
            'funciones_rc' => $request->funciones_rc,
            'jornada_rc' => $request->jornada_rc,
            'ubicacion_rc' => $request->ubicacion_rc,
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
        $reporte = Reportereclutamiento::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
