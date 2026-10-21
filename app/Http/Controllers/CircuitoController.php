<?php

namespace App\Http\Controllers;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\User;
use App\Models\Vuelta;
use App\Services\ResultadosService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CircuitoController extends Controller
{
    public function __construct(private ResultadosService $resultados)
    {
    }

    public function show(Request $request, Competicion $competicion, Circuito $circuito): Response
    {
        $this->authorize('view', $competicion);

        $user = $request->user();
        $participantes = $competicion->participantes()->with('piloto')->orderBy('name')->get();
        $vueltas = $circuito->vueltas()->orderBy('tanda')->orderBy('vuelta')->get()->groupBy('user_id');
        $puntuables = $this->resultados->mejoresVueltas($circuito);
        $lider = $puntuables->first()?->tiempo;

        $clasificacion = $puntuables->values()->map(fn (Vuelta $v, $i) => [
            'posicion' => $i + 1,
            'user' => $participantes->firstWhere('id', $v->user_id)?->resumen(),
            'tiempo' => $v->tiempo,
            'gap' => $i === 0 ? null : $v->tiempo - $lider,
            'intervalo' => $i === 0 ? null : $v->tiempo - $puntuables[$i - 1]->tiempo,
            'tanda' => $v->tanda,
            'puntos' => $competicion->puntosPorPosicion($i + 1),
        ])->filter(fn ($f) => $f['user'] !== null)->values();

        $sinTiempo = $participantes->whereNotIn('id', $puntuables->pluck('user_id'))->map->resumen()->values();

        $libres = $circuito->vueltas()->validas()->where('tanda', Vuelta::TANDA_LIBRES)
            ->orderBy('tiempo')->get()->unique('user_id')->values()
            ->map(fn (Vuelta $v, $i) => [
                'posicion' => $i + 1,
                'user' => $participantes->firstWhere('id', $v->user_id)?->resumen(),
                'tiempo' => $v->tiempo,
            ])->filter(fn ($f) => $f['user'] !== null)->values();

        $pilotos = $participantes->map(fn (User $p) => [
            'user' => $p->resumen(),
            'vueltas' => ($vueltas[$p->id] ?? collect())->map(fn (Vuelta $v) => $v->only([
                'id', 'tanda', 'vuelta', 'tiempo', 'dnf', 'offtrack', 'valida', 'created_at',
            ]))->values(),
        ])->values();

        $circuitos = $competicion->circuitos()->get(['id', 'nombre', 'codigo', 'orden']);
        $indice = $circuitos->search(fn ($c) => $c->id === $circuito->id);

        return Inertia::render('Circuitos/Show', [
            'competicion' => [
                'id' => $competicion->id,
                'nombre' => $competicion->nombre,
                'tandas' => $competicion->tandas,
                'intentos' => $competicion->intentos,
                'intentos_libres' => $competicion->intentos_libres,
                'puntos' => $competicion->puntos,
            ],
            'circuito' => [
                'id' => $circuito->id,
                'nombre' => $circuito->nombre,
                'pais' => $circuito->pais,
                'codigo' => $circuito->codigo,
                'fecha' => $circuito->fecha?->format('Y-m-d'),
                'finalizado' => $circuito->finalizado,
                'mapa_url' => $circuito->mapa_url,
                'ronda' => $indice + 1,
                'total_rondas' => $circuitos->count(),
            ],
            'navegacion' => [
                'anterior' => $indice > 0 ? $circuitos[$indice - 1] : null,
                'siguiente' => $indice < $circuitos->count() - 1 ? $circuitos[$indice + 1] : null,
            ],
            'clasificacion' => $clasificacion,
            'sinTiempo' => $sinTiempo,
            'libres' => $libres,
            'pilotos' => $pilotos,
            'permisos' => [
                'organizador' => $user->can('update', $competicion),
                'participo' => $participantes->contains('id', $user->id),
            ],
        ]);
    }

    public function store(Request $request, Competicion $competicion): RedirectResponse
    {
        $this->authorize('update', $competicion);

        $datos = $this->validar($request);
        $datos['orden'] = (int) $competicion->circuitos()->max('orden') + 1;

        if ($request->hasFile('mapa')) {
            $datos['mapa'] = $request->file('mapa')->store('circuitos', 'public');
        }

        $competicion->circuitos()->create($datos);

        return back()->with('success', "{$datos['nombre']} añadido al calendario.");
    }

    public function update(Request $request, Competicion $competicion, Circuito $circuito): RedirectResponse
    {
        $this->authorize('update', $competicion);

        $datos = $this->validar($request);

        if ($request->hasFile('mapa') || $request->boolean('quitar_mapa')) {
            if ($circuito->mapa) {
                Storage::disk('public')->delete($circuito->mapa);
            }
            $datos['mapa'] = $request->hasFile('mapa')
                ? $request->file('mapa')->store('circuitos', 'public')
                : null;
        }

        $circuito->update($datos);

        return back()->with('success', 'Circuito actualizado.');
    }

    public function destroy(Competicion $competicion, Circuito $circuito): RedirectResponse
    {
        $this->authorize('update', $competicion);

        DB::transaction(function () use ($circuito) {
            $circuito->resultados()->delete();
            $circuito->vueltas()->delete();
            $circuito->delete();
        });

        if ($circuito->mapa) {
            Storage::disk('public')->delete($circuito->mapa);
        }

        return redirect()->route('competiciones.show', $competicion)
            ->with('success', "{$circuito->nombre} eliminado del calendario.");
    }

    /**
     * Cierra (o reabre) el circuito: cerrado ya no admite vueltas y su resultado es definitivo.
     */
    public function finalizar(Competicion $competicion, Circuito $circuito): RedirectResponse
    {
        $this->authorize('update', $competicion);

        $circuito->update(['finalizado' => ! $circuito->finalizado]);
        $this->resultados->recalcular($circuito);

        return back()->with('success', $circuito->finalizado
            ? "Bandera a cuadros en {$circuito->nombre}. Resultados definitivos."
            : "{$circuito->nombre} reabierto.");
    }

    public function ordenar(Request $request, Competicion $competicion): RedirectResponse
    {
        $this->authorize('update', $competicion);

        $datos = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        DB::transaction(function () use ($competicion, $datos) {
            foreach ($datos['ids'] as $orden => $id) {
                $competicion->circuitos()->whereKey($id)->update(['orden' => $orden + 1]);
            }
        });

        return back();
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'pais' => ['required', 'string', 'max:80'],
            'codigo' => ['nullable', 'string', 'size:2', 'alpha'],
            'fecha' => ['nullable', 'date'],
            'mapa' => ['nullable', 'image', 'max:4096'],
        ]);

        // El fichero del mapa se guarda aparte
        unset($datos['mapa']);
        $datos['codigo'] = isset($datos['codigo']) ? strtolower($datos['codigo']) : null;

        return $datos;
    }
}
