<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventariomobiliario extends Model
{
    use HasFactory;
    protected $primaryKey = "id_inventario_mobiliario";
    protected $table = 'inventario_mobiliario';
    protected $fillable = [
        "id_inventario_general",
        "id_reporte_resguardo",
        "nombre_mobiliario",
        "modelo_mobiliario",
        "descripcion_mobiliario"
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function general()
    {
        return $this->belongsTo(Inventariogeneral::class, "id_inventario_general");
    }

    public function resguardo()
    {
        return $this->belongsTo(Reporteresguardo::class, "id_reporte_resguardo");
    }
    
}
