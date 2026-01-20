<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reportepaqueteria extends Model
{
    use HasFactory;

    protected $table = 'reporte_paqueteria';
    protected $primaryKey = "id";

    protected $fillable = [
        "id_rol_reporte",
        "nombre_destinatario",
        "direccion_entrega",
        "tipo_paqueteria",
        "telefono",
        "email",
        "guia",
    ];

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
