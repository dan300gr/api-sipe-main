<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empresa extends Model
{
    use HasFactory;
    use SoftDeletes;
    //sin la llaveprimaria por defecto seria id
    protected $primaryKey = "id_empresa";
    // protected $table = 'empresas';
    protected $fillable = [
        "id_empresa",
        "nombre_empresa",
        "imagen_logo",
        "direccion_empresa",
        "url_maps",
        "celular_empresa",
        "rfc_empresa",
        "ssd_wiffi",
        "pass_wiffi",
        "num_servicio_luz",
        "num_servicio_telefono",
        "id_ajuste_sipe",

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
        return $this->hasMany(User::class, "id_empresa");
    }

    public function ajustes() {
         return $this->belongsTo(Ajustes::class, "id_ajuste_sipe");
    }
}
