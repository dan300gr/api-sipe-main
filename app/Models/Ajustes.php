<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ajustes extends Model
{
    use HasFactory;
    

     protected $primaryKey = "id_ajuste_sipe";
    protected $table = 'ajustes_sipe';
    protected $fillable = [
        "id_empresa",
        "id_ajuste_sipe",
        "gasto_cena",
        "gasto_comida",
        "gasto_desayuno",
        "gasto_gasolina",
        "tolerancia_retardo",
        "tolerancia_faltas",
        "gasto_hospedaje",
        "numero_citas_medicas",
        "meses_servicio_vehiculo",
        "meses_llantas_vehiculo",
        "dias_vacaciones",
        "dias_aumento_vacaciones_anual",
        "hora_desayuno",
        "hora_comida",


    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function empresa() {
        return $this->hasMany(Empresa::class, "id_ajuste_sipe", "id_ajuste_sipe");
    }

}
