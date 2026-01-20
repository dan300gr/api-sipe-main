<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reportegasto extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reportes_gasto";
    protected $table = 'reportes_gasto';
    protected $fillable = [
        "id_rol_reporte",
        "tipo_gasto",
        "importe_solicitado",
        "concepto_gasto",
        "descripcion_gasto",
        "forma_pago_gasto",
        "factura",
        "rfc",
        "beneficiariop",
        "banco",
        "cuenta",
        "clabe",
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
