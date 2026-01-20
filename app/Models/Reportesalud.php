<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportesalud extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_salud";
    protected $table = 'reportes_salud';

    protected $fillable = [
        "id_reporte_salud",
        "num_cita_salud",
        "id_rol_reporte",
        "medicamento_salud",
        "tipo_cita_salud",
        "estado_reporte_salud",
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
