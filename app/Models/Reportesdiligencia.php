<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportesdiligencia extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_diligencia";
    protected $table = 'reportes_diligencia';

    protected $fillable = [
        "id_rol_reporte",
        "tipo_diligencia",
        "motivo_diligencia",
        "coord_rutas",
        "id_reporte_gasto",
        'gasto_comida',
        'gasto_gasolina',
        'gasto_hospedaje',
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

    public function rolreporte()
    {
        return $this->belongsTo(Rolreporte::class, "id_rol_reporte");
    }
}
