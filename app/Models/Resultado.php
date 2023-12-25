<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    use HasFactory;
    protected $table = 'resultados';
    protected $fillable = ['tiempo', 'user_id', 'circuito_id', 'competicion_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function circuito()
    {
        return $this->belongsTo(Circuito::class);
    }

    public function competicion()
    {
        return $this->belongsTo(Competicion::class);
    }


}
