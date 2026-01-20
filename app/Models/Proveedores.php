<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proveedores extends Model
{
    use HasFactory;

    protected $primaryKey = "id_proveedor";
    protected $table = 'proveedores';
    protected $fillable = [
        "giro_proveedor",
        "telefono_proveedor",
        "observaciones_proveedor",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }
    
    public function visitas() {
        return $this->hasMany(Visitas::class, "id_proveedor");
    }
}
