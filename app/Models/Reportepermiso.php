<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportepermiso extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reportes_permiso";
    protected $table = 'reportes_permiso';
    protected $fillable = [
        "id_rol_reporte",
        "tipo_permiso",
        "motivo",
        "evidencia_permiso",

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
