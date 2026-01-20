<?php

namespace App\Http\Controllers\admin\Visitas;

use Carbon\Carbon;
use App\Models\Proveedores;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Visita\ProveedorCollection;
use App\Http\Resources\Visita\ProveedorResource;

class ProveedoresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $vehiculos = Proveedores::where("id_proveedor", "like", "%" . $search . "%")
            ->orWhere("giro_proveedor", "like", "%" . $search . "%")
            ->orWhere("telefono_proveedor", "like", "%" . $search . "%")
            ->orWhere("observaciones_proveedor", "like", "%" . $search . "%")
            ->orderBy("id_proveedor", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "proveedores" => ProveedorCollection::make($vehiculos),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $vehiculo_valido = Proveedores::where("telefono_proveedor", $request->telefono_proveedor)->first();

        if ($vehiculo_valido) {
            return response()->json([
                "message" => 403,
                "message_text" => "El id del reporte ya existe"
            ]);
        }

        $registro = Proveedores::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Proveedores::findOrFail($id);
        return response()->json([
            "proveedor" => ProveedorResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $proveedor  = Proveedores::findOrFail($id);
        // $rolreporte = Rolreporte::findOrFail($proveedor->id_rol_reporte);
        // $fechareporte = Fechasreporte::findOrFail($rolreporte->id_fecha_reporte);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_inicial);
        // $request->request->add(["fecha_inicial" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_final);
        // $request->request->add(["fecha_final" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

        // $editfecha = $fechareporte->update($request->only([
        //     'fecha_inicial',
        //     'fecha_final'
        // ]));

        $reporte = $proveedor->update([
            'giro_proveedor' => $request->giro_proveedor,
            'telefono_proveedor' => $request->telefono_proveedor,
            'observaciones_proveedor' => $request->observaciones_proveedor,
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
        $reporte = Proveedores::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
