<?php

namespace App\Http\Controllers\admin\Usuarios;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\DirectivosCollection;
use App\Http\Resources\User\DirectivosResource;
use App\Models\Directivos;
use App\Models\User;
use Illuminate\Http\Request;

class DirectivosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $directivo = Directivos::where("id_usuario", "like", "%" . $search . "%")
            ->orWhere("area", "like", "%" . $search . "%")
            ->get();
        return response()->json([
            "directivos" => DirectivosCollection::make($directivo),
        ]);
    }

    public function config()
    {
        $usuarios = User::all();

        return response()->json([
            "usuarios" => $usuarios
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $reporte = Directivos::create([
            'id_usuario' => $request->id_usuario,
            'area' => $request->area,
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
        $reporte = Directivos::findOrFail($id);
        return response()->json([
            "directivo" => DirectivosResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $directivo  = Directivos::findOrFail($id);

        $editdirectivo = $directivo->update([
            'area' => $request->area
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
        $directivo = Directivos::findOrFail($id);
        $directivo->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
