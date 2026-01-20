<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\Rol\RolesController;
use App\Http\Controllers\admin\Ajustes\ajustesController;
use App\Http\Controllers\admin\Nominas\nominasController;
use App\Http\Controllers\admin\Visitas\VisitasController;
use App\Http\Controllers\Admin\Empresas\EmpresasController;
use App\Http\Controllers\Admin\Usuarios\UsuariosController;
use App\Http\Controllers\admin\Usuarios\DirectivosController;
use App\Http\Controllers\admin\Visitas\ProveedoresController;
use App\Http\Controllers\Admin\Reportes\ReportesalaController;

use App\Http\Controllers\Admin\Reportes\ReportegastoController;
use App\Http\Controllers\Admin\Reportes\ReportesaludController;
use App\Http\Controllers\admin\Incidencias\IncidenciaController;
use App\Http\Controllers\admin\Reportes\EstadoreporteController;
use App\Http\Controllers\Admin\Reportes\ReportegraficoController;
use App\Http\Controllers\Admin\Reportes\ReportepermisoController;
use App\Http\Controllers\admin\Reportes\ReportesistemasController;
use App\Http\Controllers\Admin\Reportes\ReporteresguardoController;
use App\Http\Controllers\admin\empresas\InventariogeneralController;
use App\Http\Controllers\Admin\Reportes\ReportecomunicadoController;
use App\Http\Controllers\Admin\Reportes\ReportediligenciaController;
use App\Http\Controllers\Admin\Reportes\ReportepaqueteriaController;
use App\Http\Controllers\Admin\Usuarios\RegistrovehicularController;
use App\Http\Controllers\Admin\Reportes\ReportesextraccionController;
use App\Http\Controllers\Admin\Reportes\ReportereclutamientoController;

// use App\Models\Ajustes;
// use App\Models\Proovedores;
// use App\Models\Registrovehicular;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group([

    // 'middleware' => 'auth:api',
    'prefix' => 'auth',
    // 'middleware' => ['permission:publish articles'],
], function ($router) {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');
    Route::post('/me', [AuthController::class, 'me'])->name('me');
});

Route::group([
    'middleware' => 'auth:api',
    // 'prefix' => 'auth',
    // 'middleware' => ['permission:publish articles'],
], function ($router) {
    Route::resource("roles", RolesController::class);

    Route::post("usuarios/{id}", [UsuariosController::class, "update"]);
    Route::get("usuarios/config", [UsuariosController::class, "config"]);
    Route::resource("usuarios", UsuariosController::class);

    Route::post("directivos/{id}", [DirectivosController::class, "update"]);
    Route::get("directivos/config", [DirectivosController::class, "config"]);
    Route::resource("directivos", DirectivosController::class);

    Route::post("empresas/{id}", [EmpresasController::class, "update"]);
    Route::resource("empresas", EmpresasController::class);

    Route::get("nominas/config", [NominasController::class, "config"]);
    Route::post("nominas/{id}", [NominasController::class, "update"]);
    Route::resource("nominas", NominasController::class);

    Route::post("reportesalud/{id}", [ReportesaludController::class, "update"]);
    Route::get("reportesalud/config", [ReportesaludController::class, "config"]);
    Route::get("reportesalud/byCommonId/{id}", [ReportesaludController::class, "showByCommonId"]);
    Route::resource("reportesalud", ReportesaludController::class);

    Route::resource("reportecomunicado", ReportecomunicadoController::class);
    Route::post("reportecomunicado/{id}", [ReportecomunicadoController::class, "update"]);

    //
    Route::post("reportevisitas/{id}", [VisitasController::class, "update"]);
    Route::get("reportevisitas/config", [VisitasController::class, "config"]); // cada vez que se agrege una nueva ruta fuera de la api debe ser antes de la ruta api
    Route::resource("reportevisitas", VisitasController::class);
    Route::post("reporteproovedor/{id}", [ProveedoresController::class, "update"]);
    Route::resource("reporteproovedor", ProveedoresController::class);

    //Inventario
    Route::get("inventariobodega/config", [InventariogeneralController::class, "config"]);
    Route::post("inventariobodega/{id}", [InventariogeneralController::class, "update"]);
    Route::resource("inventariobodega", InventariogeneralController::class);


    Route::post("reporteresguardo/showID/{id}", [ReporteresguardoController::class, "show"]);
    Route::post("reporteresguardo/{id}", [ReporteresguardoController::class, "update"]);
    Route::get("reporteresguardo/config", [ReporteresguardoController::class, "config"]);
    Route::get("reporteresguardo/insumos", [ReporteresguardoController::class, "insumos"]); // cada vez que se agrege una nueva ruta fuera de la api debe ser antes de la ruta api
    Route::get("reporteresguardo/archivo", [ReporteresguardoController::class, "archivo"]); // cada vez que se agrege una nueva ruta fuera de la api debe ser antes de la ruta api
    Route::get("reporteresguardo/computo", [ReporteresguardoController::class, "equipo"]); // cada vez que se agrege una nueva ruta fuera de la api debe ser antes de la ruta api
    Route::get("reporteresguardo/mobiliario", [ReporteresguardoController::class, "mobiliario"]); // cada vez que se agrege una nueva ruta fuera de la api debe ser antes de la ruta api

    Route::resource("reporteresguardo", ReporteresguardoController::class);
    Route::post("reportegasto/{id}", [ReportegastoController::class, "update"]);
    Route::resource("reportegasto", ReportegastoController::class);

    Route::resource("incidencias", IncidenciaController::class);

    Route::get("reportepaqueteria/config", [ReportepaqueteriaController::class, "config"]);
    Route::post("reportepaqueteria/{id}", [ReportepaqueteriaController::class, "update"]);
    Route::resource("reportepaqueteria", ReportepaqueteriaController::class);

    Route::post("reportesistemas/{id}", [ReportesistemasController::class, "update"]);
    Route::resource("reportesistemas", ReportesistemasController::class);
    
    Route::post("reporteextraccion/{id}", [ReportesextraccionController::class, "update"]);
    Route::resource("reporteextraccion", ReportesextraccionController::class);

    Route::get("reportesala/config", [ReportesalaController::class, "config"]);
    Route::post("reportesala/{id}", [ReportesalaController::class, "update"]);
    Route::get("reportesala/byCommonId/{id}", [ReportesalaController::class, "showByCommonId"]);
    Route::resource("reportesala", ReportesalaController::class);


    Route::post("reportereclutamiento/{id}", [ReportereclutamientoController::class, "update"]);
    Route::resource("reportereclutamiento", ReportereclutamientoController::class);

    Route::get("reportepermiso/config", [ReportepermisoController::class, "config"]);
    Route::post("reportepermiso/{id}", [ReportepermisoController::class, "update"]);
    Route::resource("reportepermiso", ReportepermisoController::class);

    Route::post("reportegrafico/{id}", [ReportegraficoController::class, "update"]);
    Route::resource("reportegrafico", ReportegraficoController::class);

    Route::get("reportediligencia/config", [ReportediligenciaController::class, "config"]);
    Route::post("reportediligencia/{id}", [ReportediligenciaController::class, "update"]);
    Route::resource("reportediligencia", ReportediligenciaController::class);

    Route::get("registrovehicular/config", [RegistrovehicularController::class, "config"]);
    Route::post("registrovehicular/{id}", [RegistrovehicularController::class, "update"]);
    Route::resource("registrovehicular", RegistrovehicularController::class);

    Route::resource("ajustes", ajustesController::class);

    Route::resource("estadoreporte", EstadoreporteController::class);
});
