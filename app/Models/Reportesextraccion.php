<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportesextraccion extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_extraccion";
    protected $table = 'reportes_extraccion';

    protected $fillable = [
        "id_rol_reporte",
        "observaciones_extraccion",
    ];

    //Aun no tienen los ultimos atributos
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

    public function objetossustraidos() {
        return $this->hasMany(Objetossustraidos::class, "id_reporte_extraccion");
    }
}
