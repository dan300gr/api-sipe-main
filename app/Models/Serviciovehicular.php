<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Serviciovehicular extends Model
{
    use HasFactory;

    protected $primaryKey = "id_servicios_vehicular";
    protected $table = 'servicios_vehicular';
    protected $fillable = [
        "id_servicios_vehicular",
        "tipo_servicio",
        "fecha_servicio",
        "km_registrado",
        "estado_servicio",
        "observaciones_servicio",
        "id_reporte_gastos",
        "id_registros_vehicular",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function registro_vehicular()
    {
        return $this->belongsTo(Empresa::class, "id_registros_vehicular");
    }
}
