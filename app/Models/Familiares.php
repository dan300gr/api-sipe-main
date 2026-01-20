<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Familiares extends Model
{
    use HasFactory;

    protected $primaryKey = "id_familiar";
    protected $table = 'familiares';

    protected $fillable = [
        "id_familiar",
        "id_usuario",
        "nombre_familiar",
        "telefono_familiar",
        "parentesco",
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
        return $this->belongsTo(User::class, "id_usuario","id");
    }
}
