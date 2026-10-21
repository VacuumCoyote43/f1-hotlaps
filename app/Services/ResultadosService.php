<?php

namespace App\Services;

use App\Models\Circuito;
use App\Models\Resultado;
use App\Models\Vuelta;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ResultadosService
{
    /**
     * Mejor vuelta válida de cada piloto en las tandas puntuables (no libres),
     * ordenada de más rápida a más lenta. Empate de tiempo: gana quien la marcó antes.
     *
     * @return Collection<int, Vuelta>
     */
    public function mejoresVueltas(Circuito $circuito): Collection
    {
        return $circuito->vueltas()
            ->validas()
            ->where('tanda', '>', Vuelta::TANDA_LIBRES)
            ->orderBy('tiempo')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->unique('user_id')
            ->values();
    }

    /**
     * Regenera la tabla de resultados del circuito a partir de sus vueltas.
     */
    public function recalcular(Circuito $circuito): void
    {
        $competicion = $circuito->competicion;

        DB::transaction(function () use ($circuito, $competicion) {
            $mejores = $this->mejoresVueltas($circuito);

            Resultado::where('circuito_id', $circuito->id)
                ->whereNotIn('user_id', $mejores->pluck('user_id'))
                ->delete();

            foreach ($mejores as $i => $vuelta) {
                Resultado::updateOrCreate(
                    ['circuito_id' => $circuito->id, 'user_id' => $vuelta->user_id],
                    [
                        'competicion_id' => $competicion->id,
                        'posicion' => $i + 1,
                        'puntos' => $competicion->puntosPorPosicion($i + 1),
                        'tiempo' => $vuelta->tiempo,
                    ]
                );
            }
        });
    }

    /**
     * Recalcula todos los circuitos de una competición (p.ej. al cambiar el sistema de puntos).
     */
    public function recalcularCompeticion(\App\Models\Competicion $competicion): void
    {
        $competicion->circuitos()->get()->each(fn (Circuito $c) => $this->recalcular($c));
    }
}
