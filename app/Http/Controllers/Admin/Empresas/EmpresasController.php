<?php

namespace App\Http\Controllers\Admin\Empresas;

use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Empresa\EmpresaResource;
use App\Http\Resources\Empresa\EmpresaCollection;

class EmpresasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $empresa = Empresa::where("nombre_empresa", "like", "%" . $search . "%")
            ->orWhere("rfc_empresa", "like", "%" . $search . "%")
            ->orderBy("id_empresa", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "empresas" => EmpresaCollection::make($empresa),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $empresa_valida = Empresa::where("rfc_empresa", $request->rfc_empresa)->first();

        if ($empresa_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "La empresa con este RFC ya existe"
            ]);
        }
        //guardar imagen
        if ($request->hasFile("imagen")) {
            $path = Storage::putFile("empresas",$request->file("imagen"));
            $request->request->add(["imagen_logo" => $path]);
        }

        $empresa = Empresa::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $empresa = Empresa::findOrFail($id);

        return response()->json([
            "empresa" => EmpresaResource::make($empresa),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $empresa_valida = Empresa::where("id_empresa", "<>", $id)->where("rfc_empresa", $request->rfc_empresa)->first();

        if ($empresa_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "La empresa con este RFC ya existe"
            ]);
        }

        $empresa = Empresa::findOrFail($id);
        //editar imagen
        if ($request->hasFile("imagen")) {
            if ($empresa->imagen_logo) {
                Storage::delete($empresa->imagen_logo);
            }
            $path = Storage::putFile("empresas",$request->file("imagen"));
            $request->request->add(["imagen_logo" => $path]);
        }
        $empresa->update($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $empresa = Empresa::findOrFail($id);
        if ($empresa->imagen_logo) {
            Storage::delete($empresa->imagen_logo);
        }
        $empresa->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
