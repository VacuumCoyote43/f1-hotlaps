<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vuelta extends Model
{
    use HasFactory;

    /** La tanda 0 son los entrenamientos libres: no puntúan. */
    public const TANDA_LIBRES = 0;

    protected $fillable = [
        'user_id',
        'competicion_id',
        'circuito_id',
        'tanda',
        'vuelta',
        'tiempo',
        'dnf',
        'offtrack',
    ];

    protected $casts = [
        'tanda' => 'integer',
        'vuelta' => 'integer',
        'tiempo' => 'integer',
        'dnf' => 'boolean',
        'offtrack' => 'boolean',
    ];

    protected $appends = ['valida'];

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

    public function getValidaAttribute(): bool
    {
        return ! $this->dnf && ! $this->offtrack && $this->tiempo !== null;
    }

    public function scopeValidas($query)
    {
        return $query->where('dnf', false)->where('offtrack', false)->whereNotNull('tiempo');
    }
}
