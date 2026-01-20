<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cotizacionesgasto extends Model
{
    use HasFactory;

    protected $primaryKey = "id_cotizaciones_gasto";
    protected $table = 'cotizaciones_gasto';
    protected $fillable = [
        "id_reportes_gasto",
        "costo",
        "evidencia",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }
}
