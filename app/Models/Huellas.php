<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Huellas extends Model
{
    use HasFactory;

    protected $primaryKey = "id_huella";
    protected $table = 'huellas';
    protected $hidden = ['huella'];
    protected $fillable = [
        "id_huella",
        "id_usuario",
    ];

    public function users() {
        return $this->belongsTo(User::class, "id_usuario" , "id");
    }

}
