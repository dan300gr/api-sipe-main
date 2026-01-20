<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventariogeneral extends Model
{
    use HasFactory;
    protected $primaryKey = "id_inventario_general";
    protected $table = 'inventario_general';
    protected $fillable = [
        "nombre_bodega",
        "tipo_bodega",
        "descripcion_bodega",
        "id_empresa", 
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, "id_empresa");
    }
}
