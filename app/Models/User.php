<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'piloto_id',
        'es_admin',
        'dorsal',
        'email',
        'password',
    ];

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
     * Get the piloto associated with the user.
     */
    public function piloto()
    {
        return $this->belongsTo(Piloto::class);
    }

    /**
     * Get the competiciones for the user.
     */
    public function participaciones()
    {
        return $this->belongsToMany(Competicion::class, 'competiciones_has_users', 'user_id', 'competicion_id');
    }

    /**
     * Get the inscripciones for the user.
     */

    public function competiciones()
    {
        return $this->hasMany(Competicion::class);
    }

    /**
     * Get the resultados for the user.
     */
    public function resultados()
    {
        return $this->hasMany(Resultado::class);
    }

    //get resultados of view resultados_competicion
    public function resultados_competicion()
    {
        return $this->hasMany(Resultado::class)->join('circuitos', 'circuitos.id', '=', 'resultados.circuito_id')
            ->select('circuitos.nombre', 'circuitos.mapa', 'circuitos.pais', 'resultados.*');
    }
}
