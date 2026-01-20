<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportecomunicado extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_comunicado";
    protected $table = 'reportes_comunicado';

    protected $fillable = [
        "id_reporte_comunicado",
        "comunicado",
        "id_rol_reporte",
        "tipo_comunicado",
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
