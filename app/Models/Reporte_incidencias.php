<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reporte_incidencias extends Model
{
    use HasFactory;

    protected $primaryKey = "id_incidencia";
    protected $table = 'reporte_incidencias';
    protected $fillable = [
        "id_huella_usuario",
        "fecha_incidencia",
        "hora_incidencia",
        "motivo_incidencia",
        "estado_incidencia",
        "observaciones_incidencia",

    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function dactilar() {
        return $this->belongsTo(Huellas::class, "id_huella_usuario" , "id_huella");
    }
    

}
