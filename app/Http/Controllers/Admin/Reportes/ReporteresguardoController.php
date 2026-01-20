<?php

namespace App\Http\Controllers\admin\Reportes;

use App\Http\Controllers\Controller;
use App\Http\Resources\Inventario\InventarioarchivoCollection;
use App\Http\Resources\Inventario\InventarioarchivoResource;
use App\Http\Resources\Inventario\InventariocomputoCollection;
use App\Http\Resources\Inventario\InventariocomputoResource;
use App\Http\Resources\Inventario\InventarioinsumosCollection;
use App\Http\Resources\Inventario\InventarioinsumosResource;
use App\Http\Resources\Inventario\InventariomobiliarioCollection;
use App\Http\Resources\Inventario\InventariomobiliarioResource;
use App\Http\Resources\Reporte\ReporteresguardoResource;
use App\Models\Inventariogeneral;
use App\Models\Inventarioinsumos;
use Illuminate\Http\Request;

use Carbon\Carbon;
use App\Models\Rolreporte;
use App\Models\Fechasreporte;
use App\Models\Inventarioarchivo;
use App\Models\Inventariocomputo;
use App\Models\Inventariomobiliario;
use App\Models\Reporteresguardo;
use Illuminate\Support\Facades\Storage;


class ReporteresguardoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        // $reporte = Reportesistemas::where("id_rol_reporte", "like", "%" . $search . "%")
        //     ->orWhere("num_cita_salud", "like", "%" . $search . "%")
        //     ->orWhere("tipo_cita_salud", "like", "%" . $search . "%")
        //     ->orWhere("estado_reporte_salud", "like", "%" . $search . "%")
        //     ->orderBy("id_reporte_salud", "desc")
        //     ->get();
        // return response()->json([
        //     // "empresas" => $empresa,
        //     "usuarios" => ReportesaludCollection::make($reporte),
        // ]);
    }

    public function config()
    {
        // $roles = Role::all();
        $bodega = Inventariogeneral::all();

        return response()->json([
            // "roles" => $roles,
            "bodegas" => $bodega
        ]);
    }

    public function insumos(Request $request)
    {
        $search = $request->search;

        $reporte = Inventarioinsumos::where("id_inventario_general", "like", "%" . $search . "%")
            ->orWhere("id_reporte_resguardo", "like", "%" . $search . "%")
            ->orWhere("nombre_insumo", "like", "%" . $search . "%")
            ->orWhere("descripcion", "like", "%" . $search . "%")
            ->orderBy("id_inventario_insumo", "desc")
            ->get();
        return response()->json([
            // "insumos" => "empresa",
            "insumos" => InventarioinsumosCollection::make($reporte),
        ]);
    }


    public function mobiliario(Request $request)
    {
        $search = $request->search;

        $reporte = Inventariomobiliario::where("id_inventario_general", "like", "%" . $search . "%")
            ->orWhere("id_reporte_resguardo", "like", "%" . $search . "%")
            ->orWhere("nombre_mobiliario", "like", "%" . $search . "%")
            ->orWhere("modelo_mobiliario", "like", "%" . $search . "%")
            ->orderBy("id_inventario_mobiliario", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "mobiliario" =>  InventariomobiliarioCollection::make($reporte),
        ]);
    }

    public function archivo(Request $request)
    {
        $search = $request->search;

        $reporte = Inventarioarchivo::where("id_inventario_general", "like", "%" . $search . "%")
            ->orWhere("id_reporte_resguardo", "like", "%" . $search . "%")
            ->orWhere("nombre_caja", "like", "%" . $search . "%")
            ->orWhere("titulo_archivo", "like", "%" . $search . "%")
            ->orWhere("folio_carpeta", "like", "%" . $search . "%")
            ->orderBy("id_inventario_archivo", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "archivo" =>  InventarioarchivoCollection::make($reporte),
        ]);
    }

    public function equipo(Request $request)
    {
        $search = $request->search;

        $reporte = Inventariocomputo::where("id_inventario_general", "like", "%" . $search . "%")
            ->orWhere("id_reporte_resguardo", "like", "%" . $search . "%")
            ->orWhere("marca_equipo", "like", "%" . $search . "%")
            ->orWhere("modelo_equipo", "like", "%" . $search . "%")
            ->orderBy("id_equipo_computo", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "equipos" =>  InventariocomputoCollection::make($reporte),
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


        if (!$request->tipo_resguardo) {
            return response()->json([
                "message" => 403,
                "message_text" => "No hay tipo de inventario"
            ]);
        }

        if ($request->tipo_resguardo < 1 || $request->tipo_resguardo > 4) {
            return response()->json([
                "message" => 403,
                "message_text" => "No existe el tipo de inventario "
            ]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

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
            'observaciones' => $request->observaciones,

        ]);

        switch ($request->tipo_resguardo) {
            case '1': //INSUMOS
                if ($request->hasFile("imagen")) {
                    $path = Storage::putFile("insumos", $request->file("imagen"));
                    $request->request->add(["evidencia_resguardo" => $path]);
                }

                $reporteresguardo = Reporteresguardo::create([
                    'id_rol_reporte' => $rolreporte->id_rol_reporte,
                    'tipo_resguardo' => $request->tipo_resguardo,
                    'evidencia_resguardo' => $request->evidencia_resguardo,
                    // 'id_gasto' => $request->id_gasto,
                ]);

                $reporte = Inventarioinsumos::create([
                    "id_reporte_resguardo" => $reporteresguardo->id_reporte_resguardo,
                    "id_inventario_general" => $request->id_inventario_general,
                    "nombre_insumo" => $request->nombre_insumo,
                    "descripcion" => $request->descripcion,
                    "cantidad" => $request->cantidad,
                    "categoria" => $request->categoria,
                ]);

                return response()->json([
                    "message" => 200
                ]);

            case '2': //ARCHIVO
                if ($request->hasFile("imagen")) {
                    $path = Storage::putFile("archivo", $request->file("imagen"));
                    $request->request->add(["evidencia_resguardo" => $path]);
                }

                $reporteresguardo = Reporteresguardo::create([
                    'id_rol_reporte' => $rolreporte->id_rol_reporte,
                    'tipo_resguardo' => $request->tipo_resguardo,
                    'evidencia_resguardo' => $request->evidencia_resguardo,
                    // 'id_gasto' => $request->id_gasto,
                ]);

                $reporte = Inventarioarchivo::create([
                    "id_reporte_resguardo" => $reporteresguardo->id_reporte_resguardo,
                    "id_inventario_general" => $request->id_inventario_general,
                    "nombre_caja" => $request->nombre_caja,
                    "titulo_archivo" => $request->titulo_archivo,
                    "folio_carpeta" => $request->folio_carpeta,
                    "area_documento" => $request->area_documento,
                ]);

                return response()->json([
                    "message" => 200
                ]);

            case '3': //EQUIPO COMPUTO
                if ($request->hasFile("imagen")) {
                    $path = Storage::putFile("computo", $request->file("imagen"));
                    $request->request->add(["evidencia_resguardo" => $path]);
                }

                $reporteresguardo = Reporteresguardo::create([
                    'id_rol_reporte' => $rolreporte->id_rol_reporte,
                    'tipo_resguardo' => $request->tipo_resguardo,
                    'evidencia_resguardo' => $request->evidencia_resguardo,
                    // 'id_gasto' => $request->id_gasto,
                ]);

                $reporte = Inventariocomputo::create([
                    "id_reporte_resguardo" => $reporteresguardo->id_reporte_resguardo,
                    "id_inventario_general" => $request->id_inventario_general,
                    "marca_equipo" => $request->marca_equipo,
                    "modelo_equipo" => $request->modelo_equipo,
                    "numeroserie_equipo" => $request->numeroserie_equipo,
                    "descripcion_equipo" => $request->descripcion_equipo,
                    "tipo_equipo" => $request->tipo_equipo,
                ]);

                return response()->json([
                    "message" => 200
                ]);
            case '4': //MOBILIARIO

                if ($request->hasFile("imagen")) {
                    $path = Storage::putFile("mobiliario", $request->file("imagen"));
                    $request->request->add(["evidencia_resguardo" => $path]);
                }

                $reporteresguardo = Reporteresguardo::create([
                    'id_rol_reporte' => $rolreporte->id_rol_reporte,
                    'tipo_resguardo' => $request->tipo_resguardo,
                    'evidencia_resguardo' => $request->evidencia_resguardo,
                    // 'id_gasto' => $request->id_gasto,
                ]);

                $reporte = Inventariomobiliario::create([
                    "id_reporte_resguardo" => $reporteresguardo->id_reporte_resguardo,
                    "id_inventario_general" => $request->id_inventario_general,
                    "nombre_mobiliario" => $request->nombre_mobiliario,
                    "modelo_mobiliario" => $request->modelo_mobiliario,
                    "descripcion_mobiliario" => $request->descripcion_mobiliario,
                ]);

                return response()->json([
                    "message" => 200
                ]);

            default:
                return response()->json([
                    "message" => 403,
                    "message_text" => "No reconoce el tipo de inventario"
                ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        if ($request->tipo) {
            switch ($request->tipo) {
                case '4':
                    $reporte = Inventariomobiliario::findOrFail($id);
                    return response()->json([
                        "inventario" => InventariomobiliarioResource::make($reporte),
                    ]);
                    break;
                case '1':
                    $reporte = Inventarioinsumos::findOrFail($id);
                    return response()->json([
                        "inventario" => InventarioinsumosResource::make($reporte),
                    ]);
                    break;
                case '3':
                    $reporte = Inventariocomputo::findOrFail($id);
                    return response()->json([
                        "inventario" => InventariocomputoResource::make($reporte),
                    ]);
                    break;
                case '2':
                    $reporte = Inventarioarchivo::findOrFail($id);
                    return response()->json([
                        "inventario" => InventarioarchivoResource::make($reporte),
                    ]);
                    break;

                default:
                    $reporte = Reporteresguardo::findOrFail($id);
                    return response()->json([
                        "default" => $request->tipo,
                    ]);
                    break;
            }
        }

        $reporte = Reporteresguardo::findOrFail($id);
        if ($inventario = Inventariomobiliario::where('id_reporte_resguardo', $id)->first()) {
            return response()->json([
                "reporte" => ReporteresguardoResource::make($reporte),
                "inventario" => InventariomobiliarioResource::make($inventario),
            ]);
        }
        else if ($inventario=Inventarioinsumos::where('id_reporte_resguardo', $id)->first()) {
            return response()->json([
                "reporte" => ReporteresguardoResource::make($reporte),
                "inventario" => InventarioinsumosResource::make($inventario),
            ]);
        }
        else if ($inventario=Inventariocomputo::where('id_reporte_resguardo', $id)->first()) {
            return response()->json([
                "reporte" => ReporteresguardoResource::make($reporte),
                "inventario" => InventariocomputoResource::make($inventario),
            ]);
        }
        else if ($inventario=Inventarioarchivo::where('id_reporte_resguardo', $id)->first()) {
            return response()->json([
                "reporte" => ReporteresguardoResource::make($reporte),
                "inventario" => InventarioarchivoResource::make($inventario),
            ]);
        }
        return response()->json([
            "reporte" => ReporteresguardoResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // return response()->json([
        //     "dentro" => $request->id_reporte_resguardo
        // ]);
        $reporteresguardo  = Reporteresguardo::findOrFail($request->id_reporte_resguardo);
        $rolreporte = Rolreporte::findOrFail($reporteresguardo->id_rol_reporte);
        $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);
        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);
        $editfecha = $fechareporte->update($request->only([
            'fecha_inicial',
        ]));
        switch ($request->tipo_resguardo) {
            case '4':
                $reporteEdit = Inventariomobiliario::findOrFail($id);
                $update = $reporteEdit->update([
                    "nombre_mobiliario" => $request->nombre_mobiliario,
                    "modelo_mobiliario" => $request->modelo_mobiliario,
                    "descripcion_mobiliario" => $request->descripcion_mobiliario,
                ]);
                break;
            case '1':
                $reporteEdit = Inventarioinsumos::findOrFail($id);
                $update = $reporteEdit->update([
                    "nombre_insumo" => $request->nombre_insumo,
                    "cantidad" => $request->cantidad,
                    "descripcion" => $request->descripcion,
                    "categoria" => $request->categoria,
                ]);
                break;
            case '3':
                $reporteEdit = Inventariocomputo::findOrFail($id);
                $update = $reporteEdit->update([
                    "marca_equipo" => $request->marca_equipo,
                    "modelo_equipo" => $request->modelo_equipo,
                    "numeroserie_equipo" => $request->numeroserie_equipo,
                    "tipo_equipo" => $request->tipo_equipo,
                    "descripcion_equipo" => $request->descripcion_equipo,
                ]);
                break;
            case '2':
                $reporteEdit = Inventarioarchivo::findOrFail($id);
                $update = $reporteEdit->update([
                    "nombre_caja" => $request->nombre_caja,
                    "titulo_archivo" => $request->titulo_archivo,
                    "folio_carpeta" => $request->folio_carpeta,
                    "area_documento" => $request->area_documento,
                ]);
                break;
            
            default:
                # code...
                break;
        }


        // // $reporte = $reportesalud->update([
        // //     // 'id_usuario' => $request->id_usuario,
        // //     // 'tipo_rol_reporte' => $request->tipo_rol_reporte,
        // //     // 'estado_rol_reporte' => $request->estado_rol_reporte,
        // // ]);

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $reporte = Reporteresguardo::findOrFail($id);
        if ($reporte->evidencia_resguardo) {
            Storage::delete($reporte->evidencia_resguardo);
        }
        $reporte->delete();


        return response()->json([
            "message" => 200
        ]);
    }
}
