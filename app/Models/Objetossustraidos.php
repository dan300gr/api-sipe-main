<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Symfony\Component\CssSelector\Node\FunctionNode;

class Objetossustraidos extends Model
{
    use HasFactory;

    protected $primaryKey = "id_objeto_sustraido";
    protected $table = 'objetos_sustraidos';

    protected $fillable = [
        "id_objeto_sustraido",
        "id_reporte_extraccion",
        "id_objeto_inventario",
        "cantidad",
    ];

    //Aun no tienen los ultimos atributos

    public function setCreatedAtAtribute($value)
    {
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"] = Carbon::now();
    }

    public function setUpdateAtAtribute($value)
    {
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"] = Carbon::now();
    }

    public function reporteextraccion()
    {
        return $this->belongsTo(Reportesextraccion::class, "id_reporte_extraccion");
    }
    public function resguardo() {
        return $this->belongsTo(Reporteresguardo::class, "id_objeto_inventario");
    }
}
