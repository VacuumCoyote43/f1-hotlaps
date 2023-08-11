<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competicion extends Model
{
    use HasFactory;
    protected $table = 'competiciones';
    protected $fillable = ['nombre', 'publica', 'user_id', 'tandas', 'intentos', 'intentos_libres', 'puntos', 'participantes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vueltas()
    {
        return $this->hasMany(Vuelta::class);
    }

    public function participantes()
    {
        return $this->belongsToMany(User::class, 'competiciones_has_users', 'competicion_id', 'user_id');
    }

    public function circuitos()
    {
        return $this->hasMany(Circuito::class);
    }
}
