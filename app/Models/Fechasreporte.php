<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fechasreporte extends Model
{
    use HasFactory;

    protected $primaryKey = "id_fecha_reporte";
    protected $table = 'fechas_reporte';
    protected $fillable = [
        "id_fecha_reporte",
        "fecha_inicial",
        "fecha_final",
        "hora_inicial",
        "hora_final",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function rolreportes() {
        return $this->hasOne(Rolreporte::class, 'id_fecha_reporte');
    }
}
