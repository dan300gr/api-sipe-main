<?php

namespace App\Http\Controllers\admin\Reportes;

use App\Http\Controllers\Controller;
use App\Http\Resources\Reporte\ReportegastoCollection;
use App\Http\Resources\Reporte\ReportegastoResource;
use Illuminate\Http\Request;

use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Fechasreporte;
use App\Models\Reportegasto;

class ReportegastoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportegasto::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("tipo_gasto", "like", "%" . $search . "%")
            ->orWhere("importe_solicitado", "like", "%" . $search . "%")
            ->orWhere("concepto_gasto", "like", "%" . $search . "%")
            ->orderBy("id_reportes_gasto", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "gastos" => ReportegastoCollection::make($reporte),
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nomina_valida = Reportegasto::where("id_rol_reporte", $request->id_rol_reporte)->first();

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

        $reporte = Reportegasto::create([
            'id_rol_reporte' => $rolreporte->id_rol_reporte,
            'tipo_gasto' => $request->tipo_gasto,
            'importe_solicitado' => $request->importe_solicitado,
            'concepto_gasto' => $request->concepto_gasto,
            'descripcion_gasto' => $request->descripcion_gasto,
            'forma_pago_gasto' => $request->forma_pago_gasto,
            'factura' => $request->factura,
            'rfc' => $request->rfc,
            'beneficiariop' => $request->beneficiario,
            'banco' => $request->banco,
            'cuenta' => $request->cuenta,
            'clabe' => $request->clabe,

        ]);

        return response()->json([
            "message" => 200
            // "beneficiario" => $request->all()
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Reportegasto::findOrFail($id);
        return response()->json([
            "reporte" => ReportegastoResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reportegasto  = Reportegasto::findOrFail($id);
        $rolreporte = Rolreporte::findOrFail($reportegasto->id_rol_reporte);
        $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        // $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $editfecha = $fechareporte->update($request->only([
        //     'fecha_inicial',
        //     'fecha_final'
        // ]));

        $reporte = $reportegasto->update([
            'tipo_gasto' => $request->tipo_gasto_select,
            'importe_solicitado' => $request->importe_solicitado,
            'concepto_gasto' => $request->concepto,
            'descripcion_gasto' => $request->descripcion_detallada,
            'forma_pago_gasto' => $request->formas_pago_select,
            'factura' => $request->factura,
            'rfc' => $request->rfc,
            'beneficiariop' => $request->beneficiario,
            'banco' => $request->banco,
            'cuenta' => $request->cuenta,
            'clabe' => $request->clabe,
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
        $reporte = Reportegasto::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
