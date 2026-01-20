<?php

namespace App\Http\Controllers\admin\Nominas;

use App\Models\User;
use App\Models\Nomina;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\User\UserCollection;
use App\Http\Resources\Nomina\NominaResource;
use App\Http\Resources\Nomina\NominaCollection;

class NominasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $nomina = Nomina::where("folio_nomina", "like", "%" . $search . "%")
            ->orderBy("id_recibo_nomina", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "nominas" => NominaCollection::make($nomina),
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
        $nomina_valida = Nomina::where("folio_nomina", $request->folio_nomina)->first();

        if ($nomina_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "La nomina con este folio ya existe"
            ]);
        }
        //guardar archivo
        if ($request->hasFile("archivo")) {
            $path = Storage::putFile("nominas", $request->file("archivo"));
            $request->request->add(["archivo_nomina" => $path]);
        }

        $nomina = Nomina::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $nomina = Nomina::findOrFail($id);

        return response()->json([
            "nomina" => NominaResource::make($nomina),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $nomina_valida = Nomina::where("id_recibo_nomina", "<>", $id)->where("folio_nomina", $request->recibo_nomina)->first();

        if ($nomina_valida) {
            return response()->json([
                "message" => 403,
                "message_text" => "El folio de nomina ya existe"
            ]);
        }

        $nomina = Nomina::findOrFail($id);
        // editar archivo

        if ($request->hasFile("archivo") || $request->archivo) {
            if (!str_starts_with($request->archivo, 'http')) {
                if ($nomina->archivo_nomina) {
                    Storage::delete($nomina->archivo_nomina);
                }
                $path = Storage::putFile("nominas", $request->file("archivo"));
                $request->request->add(["archivo_nomina" => $path]);
                // else
            } else {
                $nomina->update([
                    'folio_nomina' => $request->folio_nomina,
                    // 'archivo_nomina' => $request->archivo_nomina,
                ]);

                return response()->json([
                    "message" => 200
                ]);
            }
            // if (str_starts_with($request->archivo, 'http')) {
            //     $split = explode('/', $request->archivo);
            //     foreach ($split as $key => $value) {
            //         if ($value === 'nominas') {
            //             $request->request->add(["archivo_nomina" => implode('/', $split)]);
            //             break;
            //         }
            //         unset($split[$key]);
            //     }
            //     // return response()->json([
            //     //     "message" => $split
            //     // ]);
            //     // $request->request->add(["archivo_nomina" => $request->archivo]);
            // } else {
            // }
        }
        $nomina->update([
            'folio_nomina' => $request->folio_nomina,
            'archivo_nomina' => $request->archivo_nomina,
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
        $nomina = Nomina::findOrFail($id);
        if ($nomina->archivo_nomina) {
            Storage::delete($nomina->archivo_nomina);
        }
        $nomina->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
