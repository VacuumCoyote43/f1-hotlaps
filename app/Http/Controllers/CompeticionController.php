<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Resultado;
use App\Models\User;
use App\Services\ResultadosService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CompeticionController extends Controller
{
    /** Sistema de puntuación por defecto: el de la F1 actual. */
    public const PUNTOS_F1 = [25, 18, 15, 12, 10, 8, 6, 4, 2, 1];

    public function index(Request $request): Response
    {
        $user = $request->user();
        $filtro = $request->input('filtro', 'todas');
        $busqueda = trim((string) $request->input('q', ''));

        $competiciones = Competicion::visiblesPara($user)
            ->when($busqueda !== '', fn ($q) => $q->where('nombre', 'like', "%{$busqueda}%"))
            ->when($filtro === 'mias', fn ($q) => $q->where('user_id', $user->id))
            ->when($filtro === 'participo', fn ($q) => $q->whereHas('participantes', fn ($p) => $p->where('users.id', $user->id)))
            ->when($filtro === 'abiertas', fn ($q) => $q->where('publica', true)
                ->whereDoesntHave('participantes', fn ($p) => $p->where('users.id', $user->id)))
            ->latest()
            ->get()
            ->map->tarjeta($user)
            ->values();

        return Inertia::render('Competiciones/Index', [
            'competiciones' => $competiciones,
            'filtros' => ['filtro' => $filtro, 'q' => $busqueda],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Competiciones/Form', [
            'competicion' => null,
            'defaults' => [
                'nombre' => '',
                'descripcion' => '',
                'publica' => true,
                'tandas' => 3,
                'intentos' => 3,
                'intentos_libres' => 5,
                'max_participantes' => 20,
                'puntos' => self::PUNTOS_F1,
                'participar' => true,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $competicion = DB::transaction(function () use ($request, $datos) {
            $competicion = $request->user()->competicionesPropias()->create($datos);

            if ($request->boolean('participar')) {
                $competicion->participantes()->attach($request->user()->id);
            }

            return $competicion;
        });

        return redirect()->route('competiciones.show', $competicion)
            ->with('success', 'Competición creada. ¡Añade los circuitos del calendario!');
    }

    public function show(Request $request, Competicion $competicion): Response
    {
        $this->authorize('view', $competicion);

        $user = $request->user();
        $competicion->load('user.piloto');

        $circuitos = $competicion->circuitos()
            ->withCount('vueltas')
            ->with(['resultados' => fn ($q) => $q->where('posicion', '<=', 3)->with('user.piloto')])
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'nombre' => $c->nombre,
                'pais' => $c->pais,
                'codigo' => $c->codigo,
                'fecha' => $c->fecha?->format('Y-m-d'),
                'finalizado' => $c->finalizado,
                'mapa_url' => $c->mapa_url,
                'orden' => $c->orden,
                'vueltas_count' => $c->vueltas_count,
                'podio' => $c->resultados->map(fn (Resultado $r) => [
                    'posicion' => $r->posicion,
                    'tiempo' => $r->tiempo,
                    'user' => $r->user->resumen(),
                ])->values(),
            ]);

        $participantes = $competicion->participantes()->with('piloto')->orderBy('name')->get();
        $puedeEditar = $user->can('update', $competicion);

        return Inertia::render('Competiciones/Show', [
            'competicion' => [
                'id' => $competicion->id,
                'nombre' => $competicion->nombre,
                'descripcion' => $competicion->descripcion,
                'publica' => $competicion->publica,
                'tandas' => $competicion->tandas,
                'intentos' => $competicion->intentos,
                'intentos_libres' => $competicion->intentos_libres,
                'max_participantes' => $competicion->max_participantes,
                'puntos' => $competicion->puntos,
                'organizador' => $competicion->user->resumen(),
                'created_at' => $competicion->created_at,
            ],
            'circuitos' => $circuitos,
            'clasificacion' => $competicion->clasificacion(),
            'evolucion' => $this->evolucion($competicion, $circuitos->pluck('id')->all(), $participantes),
            'participantes' => $participantes->map->resumen()->values(),
            'invitables' => $puedeEditar
                ? User::with('piloto')->whereNotIn('id', $participantes->pluck('id'))->orderBy('name')->get()->map->resumen()->values()
                : [],
            'catalogo' => $puedeEditar ? config('circuitos') : [],
            'permisos' => [
                'editar' => $puedeEditar,
                'unirse' => $user->can('unirse', $competicion),
                'participo' => $participantes->contains('id', $user->id),
                'llena' => $participantes->count() >= $competicion->max_participantes,
            ],
        ]);
    }

    public function edit(Competicion $competicion): Response
    {
        $this->authorize('update', $competicion);

        return Inertia::render('Competiciones/Form', [
            'competicion' => $competicion->only([
                'id', 'nombre', 'descripcion', 'publica', 'tandas', 'intentos',
                'intentos_libres', 'max_participantes', 'puntos',
            ]),
            'defaults' => null,
            'participantesActuales' => $competicion->participantes()->count(),
        ]);
    }

    public function update(Request $request, Competicion $competicion, ResultadosService $resultados): RedirectResponse
    {
        $this->authorize('update', $competicion);

        $datos = $this->validar($request, $competicion->participantes()->count());
        $puntosCambiados = $datos['puntos'] !== $competicion->puntos;

        $competicion->update($datos);

        if ($puntosCambiados) {
            $resultados->recalcularCompeticion($competicion);
        }

        return redirect()->route('competiciones.show', $competicion)
            ->with('success', 'Competición actualizada.');
    }

    public function destroy(Competicion $competicion): RedirectResponse
    {
        $this->authorize('delete', $competicion);

        $nombre = $competicion->nombre;
        $competicion->eliminarCompleta();

        return redirect()->route('competiciones.index')
            ->with('success', "«{$nombre}» se ha eliminado.");
    }

    private function validar(Request $request, int $participantesActuales = 0): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'publica' => ['required', 'boolean'],
            'tandas' => ['required', 'integer', 'between:1,10'],
            'intentos' => ['required', 'integer', 'between:1,20'],
            'intentos_libres' => ['required', 'integer', 'between:0,30'],
            'max_participantes' => ['required', 'integer', 'between:2,50', 'min:'.max(2, $participantesActuales)],
            'puntos' => ['required', 'array', 'min:1', 'max:50'],
            'puntos.*' => ['required', 'integer', 'between:0,1000'],
        ], [
            'max_participantes.min' => 'Ya hay :min participantes inscritos; no puedes bajar de ahí.',
        ]);

        $datos['puntos'] = array_map('intval', array_values($datos['puntos']));

        return $datos;
    }

    /**
     * Puntos acumulados circuito a circuito de cada participante (para la gráfica).
     */
    private function evolucion(Competicion $competicion, array $circuitoIds, $participantes): array
    {
        $porCircuito = Resultado::where('competicion_id', $competicion->id)
            ->get(['circuito_id', 'user_id', 'puntos'])
            ->groupBy('circuito_id');

        $conResultados = array_values(array_filter($circuitoIds, fn ($id) => isset($porCircuito[$id])));

        $series = $participantes->map(function (User $u) use ($conResultados, $porCircuito) {
            $acumulado = 0;
            $serie = [];
            foreach ($conResultados as $id) {
                $acumulado += (int) ($porCircuito[$id]->firstWhere('user_id', $u->id)->puntos ?? 0);
                $serie[] = $acumulado;
            }

            return ['user' => $u->resumen(), 'serie' => $serie];
        })->values()->all();

        return ['circuitos' => $conResultados, 'series' => $series];
    }
}
