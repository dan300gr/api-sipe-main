<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nomina extends Model
{
    use HasFactory;
    protected $primaryKey = "id_recibo_nomina";
    protected $table = 'nomina_recibos';

    protected $fillable = [
        "id_usuario",
        "folio_nomina",
        "archivo_nomina",
    ];

    public function setCreatedAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["created_at"]= Carbon::now();
    }

    public function setUpdateAtAtribute($value){
        date_default_timezone_set('America/Mexico_City');
        $this->attributes["updated_at"]= Carbon::now();
    }

    public function users() {
        return $this->belongsTo(User::class, "id_usuario" , "id");
    }

}
