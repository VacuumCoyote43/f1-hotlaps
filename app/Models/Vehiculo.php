<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    //Relación uno a muchos
    public function competiciones()
    {
        return $this->hasMany(Competicion::class);
    }
}
