<?php

namespace App\Http\Controllers\Admin\Reportes;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

use App\Http\Resources\Reporte\ReportepaqueteriaCollection;
use App\Http\Resources\Reporte\ReportepaqueteriaResource;
use App\Http\Resources\User\UserCollection;
use Illuminate\Http\Request;
use App\Models\Reportepaqueteria;
use App\Models\Fechasreporte;
use App\Models\RolReporte;
use App\Models\User;
use Carbon\Carbon;

class ReportepaqueteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $reporte = Reportepaqueteria::where("id_rol_reporte", "like", "%" . $search . "%")
            ->orWhere("nombre_destinatario", "like", "%" . $search . "%")
            ->orWhere("direccion_entrega", "like", "%" . $search . "%")
            ->orWhere("tipo_paqueteria", "like", "%" . $search . "%")
            ->orWhere("telefono", "like", "%" . $search . "%")
            ->orWhere("email", "like", "%" . $search . "%")
            ->orderBy("id", "desc")
            ->get();
        return response()->json([
            "reporte" => ReportepaqueteriaCollection::make($reporte),
        ]);
    }

    public function config()
    {
        $usuarios = User::all();

        return response()->json([
            "usuarios" => UserCollection::make($usuarios)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // return response()->json([
            //     "message" => $request->all()
            // ]);
            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
            $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);
            // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $reportefecha = Fechasreporte::create($request->only([
                'fecha_inicial',
                // 'fecha_final',
                'hora_inicial',
                // 'hora_final'
            ]));

            $rolreporte = Rolreporte::create([
                'id_fecha_reporte' => $reportefecha->id_fecha_reporte,
                'id_usuario' => $request->id_usuario,
                'tipo_rol_reporte' => "paqueteria",
                'estado_rol_reporte' => "1",
                'observaciones' => $request->descripcion,
            ]);

            if ($request->hasFile("archivo")) {
                $path = Storage::putFile("paqueteria", $request->file("archivo"));
                $request->request->add(["guia" => $path]);
            }

            $direccion_entrega = '';
            $partes = [];
            if (!empty($request->calle_numero)) {
                $partes[] = $request->calle_numero;
            }
            if (!empty($request->numero_interior)) {
                $partes[] = $request->numero_interior;
            }
            if (!empty($request->colonia_barrio)) {
                $partes[] = $request->colonia_barrio;
            }
            if (!empty($request->cp)) {
                $partes[] = $request->cp;
            }
            if (!empty($request->ciudad)) {
                $partes[] = $request->ciudad;
            }
            if (!empty($request->estado)) {
                $partes[] = $request->estado;
            }
            if (!empty($partes)) {
                $direccion_entrega = implode(', ', $partes);
            }
            $request->request->add(['direccion_entrega' => $direccion_entrega]);

            $reporte = Reportepaqueteria::create([
                'id_rol_reporte' => $rolreporte->id_rol_reporte,
                'nombre_destinatario' => $request->nombre,
                'direccion_entrega' => $request->direccion_entrega,
                'tipo_paqueteria' => $request->tipo_paqueteria,
                'telefono' => $request->telefono,
                'email' => $request->email,
                'guia' => $request->guia,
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
        $reporte = Reportepaqueteria::findOrFail($id);
        return response()->json([
            "reporte" => ReportepaqueteriaResource::make($reporte)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $reportepaqueteria  = Reportepaqueteria::findOrFail($id);
            $rolreporte = Rolreporte::findOrFail($reportepaqueteria->id_rol_reporte);
            $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

            $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
            $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);
            // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
            // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

            $fechareporte->update($request->only([
                'fecha_inicial',
                // 'fecha_final',
                'hora_inicial',
                // 'hora_final'
            ]));

            $rolreporte->update([
                'observaciones' => $request->descripcion,
            ]);

            $direccion_entrega = '';
            $partes = [];
            if (!empty($request->calle_numero)) {
                $partes[] = $request->calle_numero;
            }
            if (isset($request->numero_interior) && !empty($request->numero_interior)) {
                $partes[] = $request->numero_interior;
            }
            if (!empty($request->colonia_barrio)) {
                $partes[] = $request->colonia_barrio;
            }
            if (!empty($request->cp)) {
                $partes[] = $request->cp;
            }
            if (!empty($request->ciudad)) {
                $partes[] = $request->ciudad;
            }
            if (!empty($request->estado)) {
                $partes[] = $request->estado;
            }
            if (!empty($partes)) {
                $direccion_entrega = implode(', ', $partes);
            }
            $request->request->add(['direccion_entrega' => $direccion_entrega]);


            $reportepaqueteria->update([
                'nombre_destinatario' => $request->nombre,
                'direccion_entrega' => $request->direccion_entrega,
                'tipo_paqueteria' => $request->tipo_paqueteria,
                'telefono' => $request->telefono,
                'email' => $request->email,
                // 'guia' => $request->guia,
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

        $reporte = Reportepaqueteria::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
