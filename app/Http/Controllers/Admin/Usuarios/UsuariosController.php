<?php

namespace App\Http\Controllers\Admin\Usuarios;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\User\UserResource;
use App\Http\Resources\Empresa\EmpresaResource;
use App\Http\Resources\User\UserCollection;
use App\Models\Directivos;
use App\Models\Familiares;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $usuario = User::where("name", "like", "%" . $search . "%")
            ->orWhere("app_paterno", "like", "%" . $search . "%")
            ->orWhere("email", "like", "%" . $search . "%")
            ->orderBy("id", "desc")
            ->get();
        return response()->json([
            // "empresas" => $empresa,
            "usuarios" => UserCollection::make($usuario),
        ]);
        // $usuarios = User::all();

        // return response()->json([
        //     "usuarios" => UserCollection::make($usuarios)
        // ]);
    }

    public function config()
    {
        $roles = Role::all();
        $empresas = Empresa::all();
        $areas = Directivos::all();

        return response()->json([
            "roles" => $roles,
            "areas" => $areas,
            "empresas" => $empresas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user_is_valid = User::where("email", $request->email)->first();
        if ($user_is_valid) {
            return response()->json([
                "message" => 403,
                "message_text" => "El usuario con este email ya existe",
            ]);
        }

        //guardar imagen
        if ($request->hasFile("imagen")) {
            $path = Storage::putFile("usuarios", $request->file("imagen"));
            $request->request->add(["foto" => $path]);
        }

        if ($request->password) {
            $request->request->add(["password" => bcrypt($request->password)]);
        }

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_nacimiento);
        $request->request->add(["fecha_nacimiento" => Carbon::parse($date_clean)->format("Y-m-d h:i:s")]);

        $date_clean = preg_replace('/\(.*\)|[A-Z]{3}-\d{4}/', '', $request->fecha_ingreso);
        $request->request->add(["fecha_ingreso" => Carbon::parse($date_clean)->format("Y-m-d h:i:s")]);

        $user = User::create($request->all());

        
        $role = Role::findOrFail($request->role_id);
        $user->assignRole($role);
        $familiares = Familiares::create([
            'id_usuario' => $user->id,
            'nombre_familiar' => trim($request->nombre_emergencia . ' ' . $request->ap_pa_emergencia . ' ' . $request->ap_ma_emergencia),
            'telefono_familiar' => $request->num_emergencia,
            'parentesco' => $request->parentesco,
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
        $usuario = User::findOrFail($id);
        return response()->json([
            "usuario" => UserResource::make($usuario),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user_is_valid = User::where("id", "<>", $id)->where("email", $request->email)->first();
        if ($user_is_valid) {
            return response()->json([
                "message" => 403,
                "message_text" => "El usuario con este email ya existe",
            ]);
        }

        $user = User::findOrFail($id);

        //editar imagen
        if ($request->hasFile("imagen")) {
            if ($user->foto) {
                Storage::delete($user->foto);
            }
            $path = Storage::putFile("usuarios", $request->file("imagen"));
            $request->request->add(["foto" => $path]);
        }

        // if ($request->password) {
            $request->request->add(["password" => bcrypt($request->password)]);
        // }

        $user->update($request->all());

        if ($request->role_id != $user->roles()->first()->id) {
            $role_old = Role::findOrFail($user->roles()->first()->id);
            $user->removeRole(($role_old));
            $role_new = Role::findOrFail($request->role_id);
            $user->assignRole($role_new);
        }

        $familiares = Familiares::updateOrCreate(
            ['id_usuario' => $user->id],
            [
            'nombre_familiar' => trim($request->nombre_emergencia . ' ' . $request->ap_pa_emergencia . ' ' . $request->ap_ma_emergencia),
            'telefono_familiar' => $request->num_emergencia,
            'parentesco' => $request->parentesco,
            ]
        );

        return response()->json([
            "message" => 200
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = User::findOrFail($id);
        if ($usuario->foto) {
            Storage::delete($usuario->foto);
        }
        $usuario->delete();

        return response()->json([
            "message" => 200
        ]);
    }
}
