<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Directivos extends Model
{
    use HasFactory;

    protected $primaryKey = "id_directivo";
    protected $table = 'directivos';
    protected $fillable = [
        "id_directivo",
        "id_usuario",
        "area",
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
        return $this->belongsTo(User::class, 'id_usuario');
    }
}
