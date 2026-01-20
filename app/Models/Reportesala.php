<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportesala extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_sala";
    protected $table = 'reportes_sala';
    protected $fillable = [
        "id_rol_reporte",
        "motivo_sala",
        "tipo_sala",
        "reunion_virtual",
        "liga_videoconferencia",
        "empresa",
        "reporte_extraccion_id",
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
