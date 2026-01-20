<?php

namespace App\Http\Controllers\admin\Reportes;

use Carbon\Carbon;
use App\Models\Rolreporte;

use Illuminate\Http\Request;
use App\Models\Fechasreporte;
use App\Models\Reportesistema;
use App\Http\Controllers\Controller;
use App\Http\Resources\Reporte\ReportesistemasCollection;
use App\Http\Resources\Reporte\ReportesistemasResource;
use Illuminate\Support\Facades\Storage;


class ReportesistemasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportesistema::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("motivo_sistemas", "like", "%" . $search . "%")
            ->orderBy("id_reportes_sistemas", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "tikets" => ReportesistemasCollection::make($reporte),
            // "motivo" => "holaaa",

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
        $ticket_valida = Reportesistema::where("id_rol_reporte", $request->id_rol_reporte)->first();

        if ($ticket_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "El id del reporte ya existe"
            ]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        $reportefecha = Fechasreporte::create($request->only([
            'fecha_inicial',
            'hora_inicial',
        ]));

        $rolreporte = Rolreporte::create([
            'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
            'id_usuario' => $request->id_usuario,
            'tipo_rol_reporte' => $request->tipo_rol_reporte,
            'estado_rol_reporte' => $request->estado_rol_reporte,
            'observaciones' => $request->descripcion_tiket,

        ]);

        if ($request->hasFile("evidencia_sistemas")) {
            $path = Storage::putFile("sistemas", $request->file("evidencia_sistemas"));
            $request->request->add(inputs: ["evidencia" => $path]);
        }

        $reporte = Reportesistema::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'motivo_sistemas' => $request->motivo_sistemas,
            'estado_sistemas' => $request->estado_sistemas,
            'evidencia' => $request->evidencia,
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
        $reporte = Reportesistema::findOrFail($id);
        return response()->json([
            "reporte" => ReportesistemasResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reportesistemas  = Reportesistema::findOrFail($id);
        $rolreporte = Rolreporte::findOrFail($reportesistemas->id_rol_reporte);
        $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        // $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $editfecha = $fechareporte->update($request->only([
        //     'fecha_inicial',
        //     'fecha_final'
        // ]));
          //editar imagen
          if ($request->hasFile("imagen")) {
            if ($reportesistemas->evidencia) {
                Storage::delete($reportesistemas->evidencia);
            }
            $path = Storage::putFile("sistemas", $request->file("imagen"));
            $request->request->add(["evidencia" => $path]);
        }

        $reporte = $rolreporte->update([
            'observaciones' => $request->descripcion_tiket
        ]);
        
        $reporte = $reportesistemas->update([
            'evidencia' => $request->evidencia?$request->evidencia:$reportesistemas->evidencia,
            'motivo_sistemas' => $request->motivo_tiket,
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
        $reporte = Reportesistema::findOrFail($id);
        if ($reporte->evidencia) {
            Storage::delete($reporte->evidencia);
        }

        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
