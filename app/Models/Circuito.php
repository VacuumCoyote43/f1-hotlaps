<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Circuito extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'pais',
        'codigo',
        'mapa',
        'orden',
        'fecha',
        'finalizado',
        'competicion_id',
    ];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
        'finalizado' => 'boolean',
        'orden' => 'integer',
    ];

    protected $appends = ['mapa_url'];

    public function competicion(): BelongsTo
    {
        return $this->belongsTo(Competicion::class);
    }

    public function vueltas(): HasMany
    {
        return $this->hasMany(Vuelta::class);
    }

    public function resultados(): HasMany
    {
        return $this->hasMany(Resultado::class)->orderByRaw('posicion IS NULL, posicion');
    }

    public function getMapaUrlAttribute(): ?string
    {
        return $this->mapa ? Storage::disk('public')->url($this->mapa) : null;
    }
}
