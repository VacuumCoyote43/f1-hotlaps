<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circuito extends Model
{
    use HasFactory;

    protected $table = 'circuitos';

    protected $fillable = ['nombre', 'mapa', 'pais'];

    public function competicion()
    {
        return  $this->belongsToMany(Competicion::class, 'competiciones_has_circuitos', 'circuito_id', 'competicion_id')->withTimestamps();
    }

    public function resultados()
    {
        return $this->hasMany(Resultado::class);
    }

    public function vueltas()
    {
        return $this->hasMany(Vuelta::class);
    }

    //make a scope to get the best time result of a circuit in the table resultados the time is in a string format like 00:00:00.000
    public function scopeBestTime($query, $competicion_id)
    {
        return $query->where('competicion_id', $competicion_id)->orderBy('tiempo', 'asc')->first();
    }

    public function tandas()
    {
        return $this->hasMany(CircuitoTanda::class);
    }

}
