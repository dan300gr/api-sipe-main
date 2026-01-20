<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visitas extends Model
{
    use HasFactory;

    protected $primaryKey = "id_reporte_visita";
    protected $table = 'reporte_visitas';
    protected $fillable = [
        "motivo_visita",
        "fecha_visita",
        "hora_visita",
        "nombre_visita",
        "estacionamiento_visita",
        "id_usuario",
        "id_proveedor",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function proveedores()
    {
        return $this->belongsTo(Proveedores::class, "id_proveedor");
    }

    public function users()
    {
        return $this->belongsTo(User::class, "id_usuario", "id");
    }


}
