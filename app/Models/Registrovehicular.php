<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Registrovehicular extends Model
{
    use HasFactory;

    protected $primaryKey = "id_registros_vehicular";
    protected $table = 'registros_vehicular';
    protected $fillable = [
        "id_servicios_vehicular",
        "tipo_vehiculo",
        "tipo_motor",
        "rendimiento",
        "marca",
        "modelo",
        "anio",
        "kilometraje_total",
        "kilometraje_servicio",
        "kilometraje_llantas",
        "id_usuario",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function users() {
        return $this->belongsTo(User::class, "id_usuario" , "id");
    }

    public function servicios() {
        return $this->hasMany(User::class, "id_registros_vehicular");
    }


}
