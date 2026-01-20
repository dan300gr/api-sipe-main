<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Reporteresextraccion;

class Rolreporte extends Model
{
    use HasFactory;
    protected $primaryKey = "id_rol_reporte";
    protected $table = 'rol_reporte';
    protected $fillable = [
        "id_rol_reporte",
        "id_fecha_reporte",
        "id_usuario",
        "tipo_rol_reporte",
        "estado_rol_reporte",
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

    public function users()
    {
        return $this->belongsTo(User::class, "id_usuario", "id");
    }

    public function fecha()
    {
        return $this->belongsTo(Fechasreporte::class, 'id_fecha_reporte');
    }

    public function estadoreporte()
    {
        return $this->hasMany(Estadoreporte::class, 'id_rol_reporte');
    }

    public function involucrados()
    {
        return $this->hasMany(InvolucradosReporte::class, 'id_rol_reporte');
    }

    public function userinvolucrados()
    {
        return $this->belongsToMany(User::class, 'involucrados_reporte', 'id_rol_reporte', 'id_usuario');
    }
    public function reportesextraccion()
    {
        return $this->hasMany(Reportesextraccion::class, 'id_rol_reporte');
    }
}
