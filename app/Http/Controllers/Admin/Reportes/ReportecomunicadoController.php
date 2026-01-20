<?php

namespace App\Http\Controllers\admin\Reportes;

use Carbon\Carbon;
use App\Models\Rolreporte;
use Illuminate\Http\Request;
use App\Models\Fechasreporte;
use App\Models\Reportecomunicado;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Reporte\ReportecomunicadoResource;
use App\Http\Resources\Reporte\ReportecomunicadoCollection;

class ReportecomunicadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportecomunicado::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("tipo_comunicado", "like", "%" . $search . "%")
            ->orderBy("id_reporte_comunicado", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "usuarios" => ReportecomunicadoCollection::make($reporte),
        ]);
    }

    public function config()
    {
        $roles = Reportecomunicado::all();
        // $empresas = Empresa::all();

        return response()->json([
            "roles" => $roles,
            // "empresas" => $empresas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nomina_valida = Reportecomunicado::where("id_rol_reporte", $request->id_rol_reporte)->first();

        if ($nomina_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "El id del reporte ya existe"
            ]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d h:i:s")]);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d h:i:s")]);

        $reportefecha = Fechasreporte::create($request->only([
            'fecha_inicial',
            'fecha_final'
        ]));

        $rolreporte = Rolreporte::create([
            'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => $request->tipo_rol_reporte,
            'estado_rol_reporte' => $request->estado_rol_reporte,
        ]);

        //guardar archivo
        if ($request->hasFile("archivo")) {
            $path = Storage::putFile("comunicados", $request->file("archivo"));
            $request->request->add(["comunicado" => $path]);
        }

        $reporte = Reportecomunicado::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'comunicado' => $request->comunicado,
            'tipo_comunicado' => $request->tipo_comunicado
        ]);

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Reportecomunicado::findOrFail($id);
        return response()->json([
            "reporte" => ReportecomunicadoResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $reportecomunicado = Reportecomunicado::findOrFail($id);
        $rolreporte = Rolreporte::findOrFail($reportecomunicado->id_rol_reporte);
        $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d h:i:s")]);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d h:i:s")]);

        $editfecha = $fechareporte->update($request->only([
            'fecha_inicial',
            'fecha_final'
        ]));

        $editrolreporte = $rolreporte->update([
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => $request->tipo_rol_reporte,
            'estado_rol_reporte' => $request->estado_rol_reporte,
        ]);

        // editar imagen
        if ($request->hasFile("archivo")) {
            if ($reportecomunicado->comunicado) {
                Storage::delete($reportecomunicado->comunicado);
            }
            $path = Storage::putFile("comunicados", $request->file("archivo"));
            $request->request->add(["comunicado" => $path]);
        }




        if ($request->filled('comunicado')) {
            $updateData['comunicado'] = $request->comunicado;
        }
        $reporte = $reportecomunicado->update($updateData);

        // $reportecomunicado->update($request->all());

        return response()->json([
            "message" => 200,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reporte = Reportecomunicado::findOrFail($id);
        if ($reporte->comunicado) {
            Storage::delete($reporte->comunicado);
        }
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
