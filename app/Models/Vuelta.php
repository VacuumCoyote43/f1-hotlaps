<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vuelta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'competicion_id',
        'circuito_id',
        'tanda',
        'vuelta',
        'tiempo',
        'dnf',
        'offtrack',
        'es_libre',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function competicion()
    {
        return $this->belongsTo(Competicion::class);
    }

    public function circuito()
    {
        return $this->belongsTo(Circuito::class);
    }


}
