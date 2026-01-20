<?php

namespace App\Http\Controllers\admin\Reportes;

use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Reportesalud;
use Illuminate\Http\Request;
use App\Models\Fechasreporte;
use App\Http\Controllers\Controller;
use App\Http\Resources\Reporte\ReportesaludCollection;
use App\Http\Resources\Reporte\ReportesaludResource;

class ReportesaludController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportesalud::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("num_cita_salud", "like", "%" . $search . "%")
            ->orWhere("tipo_cita_salud", "like", "%" . $search . "%")
            ->orWhere("estado_reporte_salud", "like", "%" . $search . "%")
            ->orderBy("id_reporte_salud", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "usuarios" => ReportesaludCollection::make($reporte),
        ]);
    }

    public function showByCommonId(string $id)
    {

        $reportes = Rolreporte::where("id_usuario", 1)
            ->where("tipo_rol_reporte", "salud")
            ->get();

        //verificar si esto se puede simplicar aun mas  ********************************************************
        $reportesConRelacion = $reportes->flatMap(function ($reporte) {
            $datosRelacionados = Reportesalud::where('id_rol_reporte', $reporte->id_rol_reporte)
               ->get();
            return $datosRelacionados->isNotEmpty() ? $datosRelacionados : [];
        });
    
        // return response()->json(["usuarios" => $reportes]);

        if ($reportes->isEmpty()) {
            return response()->json(
                ['message' => 'No se encontraron registros.'], 404
            );
        }
        // ReportesaludCollection::make($reportesConRelacion)
        return response()->json(
            ReportesaludCollection::make($reportesConRelacion), 200
        );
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
        $nomina_valida = Reportesalud::where("id_rol_reporte", $request->id_rol_reporte)->first();

        if ($nomina_valida) {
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
            'hora_final'
        ]));

        $rolreporte = Rolreporte::create([
            'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => $request->tipo_rol_reporte,
            'estado_rol_reporte' => $request->estado_rol_reporte,
        ]);

        $reporte = Reportesalud::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'tipo_cita_salud' => $request->tipo_cita_salud,
            'num_cita_salud' => 1, // (int)$request->numero_cita,
            'estado_reporte_salud' => $request->estado_reporte_salud,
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
        $reporte = Reportesalud::findOrFail($id);
        return response()->json([
            "reporte" => ReportesaludResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {



        $reportesalud  = Reportesalud::findOrFail($id);
        $rolreporte = Rolreporte::findOrFail($reportesalud->id_rol_reporte);
        $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $editfecha = $fechareporte->update($request->only([
            'fecha_inicial',
            'fecha_final',
            'hora_inicial',
            'hora_final'
        ]));
        if (isset($request->reagendar) && $request->reagendar == true) {
            return response()->json([
                "message" => 200
            ]);
        }
        $reporte = $reportesalud->update([
            'tipo_cita_salud' => $request->tipo_cita_salud,
            'num_cita_salud' => 1,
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
        $reporte = Reportesalud::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
