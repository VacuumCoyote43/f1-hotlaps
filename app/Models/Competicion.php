<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Competicion extends Model
{
    use HasFactory;

    protected $table = 'competiciones';

    protected $fillable = [
        'nombre',
        'descripcion',
        'publica',
        'user_id',
        'tandas',
        'intentos',
        'intentos_libres',
        'puntos',
        'max_participantes',
    ];

    protected $casts = [
        'publica' => 'boolean',
        'puntos' => 'array',
        'tandas' => 'integer',
        'intentos' => 'integer',
        'intentos_libres' => 'integer',
        'max_participantes' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vueltas(): HasMany
    {
        return $this->hasMany(Vuelta::class);
    }

    public function resultados(): HasMany
    {
        return $this->hasMany(Resultado::class);
    }

    public function participantes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'competiciones_has_users', 'competicion_id', 'user_id')
            ->withTimestamps();
    }

    public function circuitos(): HasMany
    {
        return $this->hasMany(Circuito::class)->orderBy('orden')->orderBy('id');
    }

    /**
     * Competiciones que un usuario puede ver: públicas, propias o en las que participa.
     */
    public function scopeVisiblesPara($query, User $user)
    {
        if ($user->es_admin) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('publica', true)
                ->orWhere('user_id', $user->id)
                ->orWhereHas('participantes', fn ($p) => $p->where('users.id', $user->id));
        });
    }

    public function tieneParticipante(User $user): bool
    {
        return $this->participantes()->where('users.id', $user->id)->exists();
    }

    public function estaLlena(): bool
    {
        return $this->participantes()->count() >= $this->max_participantes;
    }

    /**
     * Puntos que otorga una posición (1-indexed) según el sistema de puntuación.
     */
    public function puntosPorPosicion(int $posicion): int
    {
        return (int) ($this->puntos[$posicion - 1] ?? 0);
    }

    /**
     * Clasificación general: suma de puntos de todos los circuitos.
     * Desempate por número de victorias y después por podios.
     */
    public function clasificacion(): array
    {
        $totales = Resultado::query()
            ->where('competicion_id', $this->id)
            ->select('user_id')
            ->selectRaw('SUM(puntos) as puntos')
            ->selectRaw('SUM(CASE WHEN posicion = 1 THEN 1 ELSE 0 END) as victorias')
            ->selectRaw('SUM(CASE WHEN posicion <= 3 THEN 1 ELSE 0 END) as podios')
            ->selectRaw('MIN(posicion) as mejor_posicion')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        return $this->participantes()->with('piloto')->get()
            ->map(fn (User $u) => [
                'user' => $u->resumen(),
                'puntos' => (int) ($totales[$u->id]->puntos ?? 0),
                'victorias' => (int) ($totales[$u->id]->victorias ?? 0),
                'podios' => (int) ($totales[$u->id]->podios ?? 0),
                'mejor_posicion' => isset($totales[$u->id]) ? (int) $totales[$u->id]->mejor_posicion : null,
            ])
            ->sort(fn ($a, $b) => [$b['puntos'], $b['victorias'], $b['podios'], $a['user']['name']]
                <=> [$a['puntos'], $a['victorias'], $a['podios'], $b['user']['name']])
            ->values()
            ->map(fn ($fila, $i) => ['posicion' => $i + 1] + $fila)
            ->all();
    }

    /**
     * Datos para las tarjetas de listado, desde el punto de vista de $viewer.
     */
    public function tarjeta(User $viewer): array
    {
        $this->loadMissing('user.piloto')->loadCount([
            'participantes',
            'circuitos',
            'circuitos as circuitos_finalizados_count' => fn ($q) => $q->where('finalizado', true),
        ]);

        $clasificacion = collect($this->clasificacion());
        $mia = $clasificacion->firstWhere('user.id', $viewer->id);
        $lider = $clasificacion->first(fn ($f) => $f['puntos'] > 0);

        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'publica' => $this->publica,
            'tandas' => $this->tandas,
            'intentos' => $this->intentos,
            'intentos_libres' => $this->intentos_libres,
            'max_participantes' => $this->max_participantes,
            'participantes_count' => $this->participantes_count,
            'circuitos_count' => $this->circuitos_count,
            'circuitos_finalizados_count' => $this->circuitos_finalizados_count,
            'organizador' => $this->user->resumen(),
            'es_propia' => $this->user_id === $viewer->id,
            'participo' => $mia !== null,
            'mi_posicion' => $mia['posicion'] ?? null,
            'mis_puntos' => $mia['puntos'] ?? null,
            'lider' => $lider ? ['user' => $lider['user'], 'puntos' => $lider['puntos']] : null,
            'proximo_circuito' => $this->circuitos()->where('finalizado', false)->first(['id', 'nombre', 'pais', 'codigo', 'fecha']),
        ];
    }

    /**
     * Borra la competición con todos sus datos dependientes.
     */
    public function eliminarCompleta(): void
    {
        DB::transaction(function () {
            $this->resultados()->delete();
            $this->vueltas()->delete();
            Circuito::where('competicion_id', $this->id)->delete();
            $this->participantes()->detach();
            $this->delete();
        });
    }
}
