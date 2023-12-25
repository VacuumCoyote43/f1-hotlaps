<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CircuitoTanda extends Model
{
    use HasFactory;

    protected $table = 'circuitos_tandas';

    protected $fillable = ['circuito_id', 'competicion_id', 'tanda', 'es_libre'];

    public function circuito()
    {
        return $this->belongsTo(Circuito::class);
    }

    public function competicion()
    {
        return $this->belongsTo(Competicion::class);
    }

    
}
