<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resultado extends Model
{
    use HasFactory;

    protected $fillable = [
        'competicion_id',
        'user_id',
        'circuito_id',
        'posicion',
        'puntos',
        'tiempo',
    ];

    protected $casts = [
        'posicion' => 'integer',
        'puntos' => 'integer',
        'tiempo' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function circuito(): BelongsTo
    {
        return $this->belongsTo(Circuito::class);
    }

    public function competicion(): BelongsTo
    {
        return $this->belongsTo(Competicion::class);
    }
}
