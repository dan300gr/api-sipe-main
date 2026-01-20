<?php

namespace App\Http\Controllers\admin\Ajustes;

use App\Http\Controllers\Controller;
use App\Http\Resources\Ajustes\AjustesCollection;
use App\Http\Resources\Ajustes\AjustesResource;
use App\Models\Ajustes;
use Illuminate\Http\Request;

class ajustesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $ajustes = Ajustes::where("gasto_comida", "like", "%" . $search . "%")
            ->orWhere("gasto_desayuno", "like", "%" . $search . "%")
            ->orWhere("gasto_gasolina", "like", "%" . $search . "%")
            ->orderBy("id_ajuste_sipe", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "ajustes" => AjustesCollection::make($ajustes),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $ajustes = ajustes::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ajustes = Ajustes::findOrFail($id);

        return response()->json([
            "Inventario" => AjustesResource::make($ajustes),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $ajustes = ajustes::findOrFail($id);
        //editar imagen

        $ajustes->update($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ajustes = Ajustes::findOrFail($id);
        $ajustes->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
