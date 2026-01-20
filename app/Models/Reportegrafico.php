<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportegrafico extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_grafico";
    protected $table = 'reportes_grafico';
    protected $fillable = [
        "id_rol_reporte",
        "nombre_disenio",
        "especificaciones",
        "tipo_archivo",
        "liga_archivo",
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
}
