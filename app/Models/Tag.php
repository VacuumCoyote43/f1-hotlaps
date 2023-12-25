<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    //Relación muchos a muchos
    public function competiciones()
    {
        return $this->belongsToMany(Competicion::class);
    }
//
//     //Relación muchos a muchos
//     public function circuitos()
//     {
//         return $this->belongsToMany(Circuito::class);
//     }
}
