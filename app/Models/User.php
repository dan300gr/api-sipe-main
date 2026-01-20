<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRoles;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        //
        'app_paterno',
        'app_materno',
        'fecha_nacimiento',
        'sexo',
        'fecha_ingreso',
        'fecha_egreso',
        'estado_civil',
        'direccion',
        'departamento',
        'puesto',
        'tipo_contratacion',
        'telefono',
        'foto',
        'id_empresa',
    ];

     public function directivos()
    {
        return $this->hasMany(Directivos::class, 'id_usuario', 'id');
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, "id_empresa");
    }

    public function familiares() {
        return $this->hasMany(Familiares::class, "id_usuario","id");
    }

    public function nomina()
    {
        return $this->hasMany(Nomina::class, "id_usuario", "id");
    }

    public function involucrados()
    {
        return $this->hasMany(InvolucradosReporte::class, 'id_usuario', 'id');
    }

    public function rolesReporte()
    {                                               // ** I mayuscula o minuscula en la tabla involucrados
        return $this->belongsToMany(RolReporte::class, 'involucrados_reporte', 'id_usuario', 'id_rol_reporte');  
    }

    public function registro_vehicular() {
        return $this->hasMany(Registrovehicular::class, "id" , "id_usuario");
    }

    public function huella() {
        return $this->hasMany(Huellas::class, "id" , "id_usuario");
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
