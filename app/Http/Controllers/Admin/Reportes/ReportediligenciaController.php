<?php

namespace App\Http\Controllers\admin\Reportes;
// namespace App\Http\Controllers\admin\Reportes\ReportesgastoController;
use App\Http\Controllers\admin\Reportes\ReportegastoController;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\Ajustes\AjustesCollection;
use App\Http\Resources\Reporte\ReportegastoResource;
use App\Http\Resources\User\UserCollection;
use App\Http\Resources\Reporte\ReportesdiligenciaCollection;
use App\Http\Resources\Reporte\ReportesdiligenciaResource;
use App\Http\Resources\Rolreporte\InvolucradosreporteResource;
use App\Models\Ajustes;
use Illuminate\Http\Request;


use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Fechasreporte;
use App\Models\Involucradosreporte;
use App\Models\Reportegasto;
// use App\Controllers\Admin\Reportes\ReportegastoController;
use App\Models\Reportesdiligencia;

class ReportediligenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportesdiligencia::where("reportes_diligencia.id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("motivo_diligencia", "like", "%" . $search . "%")
            ->orWhere("tipo_diligencia", "like", "%" . $search . "%")
            // ->orWhere("estado_reporte_salud", "like", "%" . $search . "%")
            ->join('rol_reporte', 'reportes_diligencia.id_rol_reporte', '=', 'rol_reporte.id_rol_reporte')
            ->join('fechas_reporte', 'rol_reporte.id_fecha_reporte', '=', 'fechas_reporte.id_fecha_reporte')
            ->orderBy("fechas_reporte.hora_inicial", "asc")
            ->select('reportes_diligencia.*')
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "reporte" => ReportesdiligenciaCollection::make($reporte),
        ]);
    }

    public function showByCommonId(string $id)
    {

        // $reportes = Rolreporte::where("id_usuario", 1)
        //     ->where("tipo_rol_reporte", "salud")
        //     ->get();

        // //verificar si esto se puede simplicar aun mas  ********************************************************
        // $reportesConRelacion = $reportes->flatMap(function ($reporte) {
        //     $datosRelacionados = Reportesdiligencia::where('id_rol_reporte', $reporte->id_rol_reporte)->get();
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
        $usuarios = User::all();
        $ajustes = Ajustes::all(); // none

        return response()->json([
            "usuarios" => UserCollection::make($usuarios),
            "ajustes" => AjustesCollection::make($ajustes)[0]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tipo = "";
        try {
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
                'tipo_rol_reporte' => "diligencias",
                'estado_rol_reporte' => "1"
            ]);

            switch ($request->tipo_diligencia) {
                case '1':
                    $tipo = 'Mensajeria';
                    break;
                case '2':
                    $tipo = 'Auto propio';
                    break;
                case '3':
                    $tipo = 'Auto de la empresa';
                    break;
                case '4':
                    $tipo = 'Taxi de sitio';
                    break;
            }

            $gasto = Reportegasto::create([
                'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'tipo_gasto' => "1",
                'importe_solicitado' => floatval($request->gasolina) + floatval($request->comida) + floatval($request->hospedaje),
                'concepto_gasto' => ($request->gasolina ? 'gasolina ' : '') .
                    ($request->comida ? 'comida ' : '') .
                    ($request->hospedaje ? 'hospedaje ' : ''),
                'descripcion_gasto' => $request->motivo,
                'forma_pago_gasto' => $request->forma_pago_gasto,
                'factura' => $request->factura,
                'rfc' => $request->rfc,
                'beneficiariop' => $request->beneficiario,
                'banco' => $request->banco,
                'cuenta' => $request->cuenta,
                'clabe' => $request->clabe,
            ]);

            $observaciones = explode(",", $request->observaciones);
            $involucrados = explode(",", $request->involucrados);
            // return response()->json([
            //     "message" => $involucrados
            // ]);

            if (!empty($involucrados) && $involucrados[0] !== "") {
                foreach ($involucrados as $key => $involucrado) {
                    $user = User::where("id", $involucrado)->first();
                    $rol_involucrado = $user ? $user->puesto : null;
                    Involucradosreporte::create([
                        'id_rol_reporte' => $rolreporte->id_rol_reporte,
                        'id_usuario' => $involucrado,
                        'rol_involucrado' => $rol_involucrado,
                        'motivo_involucrado' => $observaciones[$key],
                    ]);
                }
            }

            $reporte = Reportesdiligencia::create([
                'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'tipo_diligencia' => $request->tipo_diligencia == "5" ? $request->otros : $tipo,
                'motivo_diligencia' => $request->motivo,
                'coord_rutas' => $request->coord_rutas,
                'id_reporte_gasto' => $gasto->id_reportes_gasto,
                'gasto_comida' => floatval($request->comida),
                'gasto_gasolina' => floatval($request->gasolina),
                'gasto_hospedaje' => floatval($request->hospedaje),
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
        $reporte = Reportesdiligencia::findOrFail($id);
        $gastos = Reportegasto::where("id_rol_reporte", $reporte->id_rol_reporte)->first();
        $involucrados = Involucradosreporte::where("id_rol_reporte", $reporte->id_rol_reporte)->get();
        return response()->json([
            "reporte" => ReportesdiligenciaResource::make($reporte),
            "gastos" => ReportegastoResource::make($gastos),
            "involucrados" => InvolucradosreporteResource::collection($involucrados),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tipo = "";
        try {
            $reportedilig  = Reportesdiligencia::findOrFail($id);
            $reportegasto  = Reportegasto::findOrFail($reportedilig->id_reporte_gasto);
            $rolreporte = Rolreporte::findOrFail($reportedilig->id_rol_reporte);
            $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
            $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);
            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $editfecha = $fechareporte->update($request->only([
                'fecha_inicial',
                'fecha_final',
                'hora_inicial',
                'hora_final'
            ]));

            // $rolreporte->update([
            //     'observaciones' => $request->observaciones,
            // ]);

            switch ($request->tipo_diligencia) {
                case '1':
                    $tipo = 'Mensajeria';
                    break;
                case '2':
                    $tipo = 'Auto propio';
                    break;
                case '3':
                    $tipo = 'Auto de la empresa';
                    break;
                case '4':
                    $tipo = 'Uber';
                    break;
            }

            $reportegasto->update([
                // 'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'tipo_gasto' => "1",
                'importe_solicitado' => floatval($request->gasolina) + floatval($request->comida) + floatval($request->hospedaje),
                'concepto_gasto' => ($request->gasolina ? 'gasolina ' : '') .
                    ($request->comida ? 'comida ' : '') .
                    ($request->hospedaje ? 'hospedaje ' : ''),
                'descripcion_gasto' => $request->motivo,
                'forma_pago_gasto' => $request->forma_pago_gasto,
                'factura' => $request->factura,
                'rfc' => $request->rfc,
                'beneficiariop' => $request->beneficiario,
                'banco' => $request->banco,
                'cuenta' => $request->cuenta,
                'clabe' => $request->clabe,
            ]);

            $observaciones = explode(",", $request->observaciones);
            $involucrados = explode(",", $request->involucrados);


            $involucradosreporte = Involucradosreporte::where("id_rol_reporte", $rolreporte->id_rol_reporte)->get();
            $involucradosreporte->each(function ($item) {
                $item->delete();
            });
            // return response()->json([
            //     "message" => $request->involucrados,
            // ]);


            if (!empty($involucrados) && $involucrados[0] !== "") {
                foreach ($involucrados as $key => $involucrado) {
                    $user = User::where("id", $involucrado)->first();
                    $rol_involucrado = $user ? $user->puesto : null;
                    Involucradosreporte::create([
                        'id_rol_reporte' => $rolreporte->id_rol_reporte,
                        'id_usuario' => $involucrado,
                        'rol_involucrado' => $rol_involucrado,
                        'motivo_involucrado' => $observaciones[$key],
                    ]);
                }
            }

            $reporte = $reportedilig->update([
                'tipo_diligencia' => $request->tipo_diligencia == "5" ? $request->otros : $tipo,
                'motivo_diligencia' => $request->motivo,
                'coord_rutas' => $request->coord_rutas,
                'gasto_comida' => floatval($request->comida),
                'gasto_gasolina' => floatval($request->gasolina),
                'gasto_hospedaje' => floatval($request->hospedaje),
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
        $reporte = Reportesdiligencia::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
