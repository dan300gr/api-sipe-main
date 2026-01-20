<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reporteresguardo extends Model
{
    use HasFactory;
    
    protected $primaryKey = "id_reporte_resguardo";
    protected $table = 'reporte_resguardo';
    protected $fillable = [
        "id_rol_reporte",
        "tipo_resguardo",
        "evidencia_resguardo",
        "id_gasto", 
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function rolreporte() {
        return $this->belongsTo(Rolreporte::class, "id_rol_reporte");
    }
    public function objetosustraido() {
        return $this->hasOne(Objetossustraidos::class, "id_objeto_inventario");
    }
    public function inventarioinsumo() {
        return $this->hasOne(Inventarioinsumos::class, "id_reporte_resguardo");
    }
    public function inventarioarchivo() {
        return $this->hasOne(Inventarioarchivo::class, "id_reporte_resguardo");
    }
}
