<?php

namespace App\Http\Controllers\admin\empresas;

use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Models\Inventariogeneral;
use App\Http\Controllers\Controller;
use App\Http\Resources\Inventario\InventariogeneralCollection;
use App\Http\Resources\Inventario\InventariogeneralResource;

class InventariogeneralController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $bodega = Inventariogeneral::where("nombre_bodega", "like", "%" . $search . "%")
            ->orWhere("tipo_bodega", "like", "%" . $search . "%")
            ->orWhere("id_empresa", "like", "%" . $search . "%")
            ->orderBy("id_inventario_general", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "bodegas" => InventariogeneralCollection::make($bodega),
        ]);
    }

    public function config()
    {
        // $roles = Role::all();
        $empresas = Empresa::all();

        return response()->json([
            // "roles" => $roles,
            "empresas" => $empresas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $empresa_valida = Inventariogeneral::where("id_empresa", $request->id_empresa)->first();

        if ($empresa_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "La bodega con esa empresa ya existe"
            ]);
        }

        $empresa = Inventariogeneral::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $empresa = Inventariogeneral::findOrFail($id);

        return response()->json([
            "Inventario" => InventariogeneralResource::make($empresa),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $empresa_valida = Inventariogeneral::where("id_empresa", "<>", $id)->where("id_empresa", $request->id_empresa)->first();

        if ($empresa_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "El inventario general con esa Empresa ya existe"
            ]);
        }

        $empresa = Inventariogeneral::findOrFail($id);
        //editar imagen

        $empresa->update([
            "nombre_bodega" => $request->nombre_bodega,
            "tipo_bodega" => $request->tipo_bodega,
            "descripcion_bodega" => $request->observaciones_bodega,
            "id_empresa" => $request->id_empresa,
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
        $empresa = Inventariogeneral::findOrFail($id);
        $empresa->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
