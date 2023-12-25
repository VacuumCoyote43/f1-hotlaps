<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competicion extends Model
{
    use HasFactory;
    protected $table = 'competiciones';
    protected $fillable = ['id','nombre', 'publica', 'user_id', 'tandas', 'intentos', 'intentos_libres', 'puntos', 'participantes', 'vehiculo_id', 'juego_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vueltas()
    {
        return $this->hasMany(Vuelta::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'competiciones_has_users', 'competicion_id', 'user_id');
    }

    public function circuitos()
    {
        return $this->belongsToMany(Circuito::class, 'competiciones_has_circuitos', 'competicion_id', 'circuito_id')
        ->withTimestamps();
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'tags_has_competiciones', 'competicion_id', 'tag_id')
        ->withTimestamps();
    }

    //vehiculo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    //juego
    public function juego()
    {
        return $this->belongsTo(Juego::class);
    }
}
