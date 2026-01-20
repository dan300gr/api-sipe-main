<?php

namespace App\Http\Controllers\Admin\Usuarios;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Registrovehicular;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\RegistrovehicularCollection;
use App\Http\Resources\User\RegistrovehicularResource;
use App\Http\Resources\User\UserCollection;


class RegistrovehicularController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $vehiculos = Registrovehicular::where("id_usuario", "like", "%" . $search . "%")
            ->orWhere("kilometraje_total", "like", "%" . $search . "%")
            ->orWhere("tipo_vehiculo", "like", "%" . $search . "%")
            ->orWhere("marca", "like", "%" . $search . "%")
            ->orderBy("id_registros_vehicular", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "vehiculos" => RegistrovehicularCollection::make($vehiculos),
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



    public function config()
    {
        $usuarios = User::all();

        return response()->json([
            "usuarios" => UserCollection::make($usuarios),
            // "usuarios" => $usuarios
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $vehiculo_valido = Registrovehicular::where("id_usuario", $request->id_usuario)->first();

        if ($vehiculo_valido) {
            return response()->json([
                "message" => 403,
                "message_text" => "El usuario ya tiene un vehiculo asignado "
            ]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->anio);
        $request->request->add(["anio" => Carbon::parse($date_clean)->format("Y")]);

        $registro = Registrovehicular::create($request->all());

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reporte = Registrovehicular::findOrFail($id);
        return response()->json([
            "reporte" => RegistrovehicularResource::make($reporte),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reportevehicular   = Registrovehicular::findOrFail($id);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->anio);
        $request->request->add(["anio" => Carbon::parse($date_clean)->format("Y-m-d H:i:s")]);

    

        $reporte = $reportevehicular->update([
            'anio' => $request->anio,
            'tipo_vehiculo' => $request->tipo_vehiculo,
            'tipo_motor' => $request->tipo_motor,
            'rendimiento' => $request->rendimiento,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'kilometraje_total' => $request->kilometraje_total,
            'kilometraje_llantas' => $request->kilometraje_llantas,
            'kilometraje_servicio' => $request->kilometraje_servicio,
        ]);

        return response()->json([
            "message" => 200
        ]);

        // $request->all()
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reporte = Registrovehicular::findOrFail($id);
        $reporte->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
