<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Involucradosreporte extends Model
{
    use HasFactory;

    protected $primaryKey = "id_involucrado_reporte";
    protected $table = 'involucrados_reporte';
    protected $fillable = [
        "id_involucrado_reporte",
        "id_usuario",
        "id_rol_reporte",
        "rol_involucrado",
        "motivo_involucrado",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function user(){
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function rolReporte()
    {
        return $this->belongsTo(RolReporte::class, 'id_rol_reporte');
    }
    
}
