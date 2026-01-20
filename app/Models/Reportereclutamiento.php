<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportereclutamiento extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_reclutamiento";
    protected $table = 'reporte_reclutamiento';
    protected $fillable = [
        "id_rol_reporte",
        "nombre_puesto",
        "tipo_puesto",
        "sexo_rc",
        "edad_rc",
        "carrera_rc",
        "experiencia_rc",
        "habilidades_rc",
        "conocimiento_rc",
        "funciones_rc",
        "tipo_contrato_rc",
        "contrato_ind_rc",
        "salario_inicial_rc",
        "salario_final_rc",
        "jornada_rc",
        "ubicacion_rc",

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
