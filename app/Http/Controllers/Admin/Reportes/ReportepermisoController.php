<?php

namespace App\Http\Controllers\admin\Reportes;

use App\Http\Controllers\Controller;
use App\Http\Resources\Reporte\ReportepermisoCollection;
use App\Http\Resources\Reporte\ReportepermisoResource;
use Illuminate\Http\Request;

use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Fechasreporte;
use App\Models\Reportepermiso;
use Illuminate\Support\Facades\Storage;

class ReportepermisoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // "message" => $request->all(), //para ver el resultado del request

        $search = $request->search;

        $reporte = Reportepermiso::where("id_reportes_permiso", "like", "%" . $search . "%")
            ->orWhere("tipo_permiso", "like", "%" . $search . "%")
            // ->orWhere("estado_permiso", "like", "%" . $search . "%")
            // ->orWhere("fecha_solicitada_inicio", "like", "%" . $search . "%")
            ->orderBy("tipo_permiso", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "reporte" => ReportepermisoCollection::make($reporte),
        ]);
    }

    public function showByCommonId(string $id)
    {

        // $reportes = Rolreporte::where("id_usuario", 1)
        //     ->where("tipo_rol_reporte", "salud")
        //     ->get();

        // //verificar si esto se puede simplicar aun mas  ********************************************************
        // $reportesConRelacion = $reportes->flatMap(function ($reporte) {
        //     $datosRelacionados = Reportesalud::where('id_rol_reporte', $reporte->id_rol_reporte)->get();
        //     return $datosRelacionados->isNotEmpty() ? $datosRelacionados : [];
        // });

        // // return response()->json(["usuarios" => $reportes]);

        // if ($reportes->isEmpty()) {
        //     return response()->json(['message' => 'No se encontraron registros.'], 404);
        // }
        // // ReportesaludCollection::make($reportesConRelacion)
        // return response()->json(ReportesaludCollection::make($reportesConRelacion), 200);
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
        $permiso_valido = Reportepermiso::where("id_rol_reporte", $request->id_rol_reporte)->first();

        if ($permiso_valido) {
            return response()->json([
                "message" => 403,
                "message_text" => "El id del reporte ya existe"
            ]);
        }

        if ($request->hasFile("evidencia_permiso")) {
            $path = Storage::putFile("permisos", $request->file("evidencia_permiso"));
            $request->request->add(["evidencia_resguardo" => $path]);
        }

        
        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicia);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_fina);
        $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        if ($request->tipo_permiso !== "Vacaciones") {
            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->hora_inicia);
            $request->request->add(["hora_inicial" => Carbon::parse($date_clean)->format("H:i:s")]);
    
            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->hora_fina);
            $request->request->add(["hora_final" => Carbon::parse($date_clean)->format("H:i:s")]);
        }

        $reportefecha = Fechasreporte::create(/*$request->only(*/[
            'fecha_inicial' => $request->fecha_inicial,
            'fecha_final' => $request->fecha_final,
            'hora_inicial' => $request->hora_inicial?$request->hora_inicial:null,
            'hora_final' => $request->hora_final?$request->hora_final:null
        ]);

        $rolreporte = Rolreporte::create([
            'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => "permisos",
            'estado_rol_reporte' => $request->estado_rol_reporte,
        ]);

        $reporte = Reportepermiso::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            "tipo_permiso" => $request->tipo_permiso,
            "motivo" => $request->motivo_permiso,    
            "evidencia_permiso" => $request->evidencia_resguardo,
        ]);

        // "message" => $request->all(), //para ver el resultado del request

        return response()->json([
            "message" => $request->all(),
        ]);
    }

    /**
     * Display the specified resource.c:\xampp\htdocs\Proyecto_Sipe.rar c:\xampp\htdocs\Proyecto_Sipe
     */
    public function show(string $id)
    {
        $reporte = Reportepermiso::findOrFail($id);
        return response()->json([
            "reporte" => ReportepermisoResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reportepermiso  = Reportepermiso::findOrFail($id);
        $rolreporte = Rolreporte::findOrFail($reportepermiso->id_rol_reporte);
        $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        if ($request->hasFile("evidencia_permiso")) {
            if ($reportepermiso->evidencia_permiso) {
                // return response()->json([
                //     "evidencia" => $reportepermiso->evidencia_permiso
                // ]);
                Storage::delete($reportepermiso->evidencia_permiso);
            }
            $path = Storage::putFile("permisos", $request->file("evidencia_permiso"));
            $request->request->add(["evidencia_resguardo" => $path]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        if ($request->tipo_permiso !== "Vacaciones") {
            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->hora_inicia);
            $request->request->add(["hora_inicial" => Carbon::parse($date_clean)->format("H:i:s")]);
    
            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->hora_fina);
            $request->request->add(["hora_final" => Carbon::parse($date_clean)->format("H:i:s")]);
        }

        $reportefecha = $fechareporte->update([
            'fecha_inicial' => $request->fecha_inicial,
            'fecha_final' => $request->fecha_final,
            'hora_inicial' => $request->hora_inicial?$request->hora_inicial:null,
            'hora_final' => $request->hora_final?$request->hora_final:null
        ]);

        $reporte = $reportepermiso->update([
            "tipo_permiso" => $request->tipo_permiso,
            "motivo" => $request->motivo_permiso,    
            "evidencia_permiso" => $request->evidencia_resguardo?$request->evidencia_resguardo:$reportepermiso->evidencia_permiso,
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
        $reporte = Reportepermiso::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
