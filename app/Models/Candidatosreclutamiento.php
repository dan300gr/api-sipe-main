<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidatosreclutamiento extends Model
{
    use HasFactory;

    protected $primaryKey = "id_candidato_reclutamiento";
    protected $table = 'candidatos_reclutamiento';
    protected $fillable = [
        "nombre_candidato",
        "prueba_psicometrica",
        "observaciones_entrevista",
        "tipo",
        "id_reporte_resguardo",
        "id_visita",
        "cv_rc",
        "estado_candidato",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }
}
