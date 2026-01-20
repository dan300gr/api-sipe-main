<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Estadoreporte extends Model
{
    use HasFactory;

    protected $primaryKey = "id_estado_reporte";
    protected $table = 'estado_reporte';

    protected $fillable = [
        "id_estado_reporte",
        "id_rol_reporte",
        "id_usuario",
        "estado_reporte",
        "observaciones",
        "created_at",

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

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function rolReporte()
    {
        return $this->belongsTo(RolReporte::class, 'id_rol_reporte');
    }
}
