<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Vuelta;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $mias = Competicion::where('user_id', $user->id)->latest()->get();

        $participando = $user->competiciones()
            ->where('competiciones.user_id', '!=', $user->id)
            ->latest('competiciones.created_at')
            ->get();

        $abiertas = Competicion::where('publica', true)
            ->where('user_id', '!=', $user->id)
            ->whereDoesntHave('participantes', fn ($q) => $q->where('users.id', $user->id))
            ->withCount('participantes')
            ->latest()
            ->get()
            ->filter(fn (Competicion $c) => $c->participantes_count < $c->max_participantes)
            ->take(4);

        $ultimasVueltas = Vuelta::with(['circuito:id,nombre,codigo,competicion_id', 'competicion:id,nombre'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (Vuelta $v) => [
                'id' => $v->id,
                'tiempo' => $v->tiempo,
                'valida' => $v->valida,
                'dnf' => $v->dnf,
                'offtrack' => $v->offtrack,
                'tanda' => $v->tanda,
                'fecha' => $v->created_at,
                'circuito' => $v->circuito,
                'competicion' => $v->competicion,
            ]);

        $resultados = $user->resultados();

        return Inertia::render('Dashboard', [
            'stats' => [
                'competiciones' => $user->competiciones()->count(),
                'vueltas' => $user->vueltas()->count(),
                'victorias' => (clone $resultados)->where('posicion', 1)->count(),
                'podios' => (clone $resultados)->where('posicion', '<=', 3)->count(),
                'puntos' => (int) (clone $resultados)->sum('puntos'),
            ],
            'misCompeticiones' => $mias->map->tarjeta($user)->values(),
            'participando' => $participando->map->tarjeta($user)->values(),
            'abiertas' => $abiertas->map->tarjeta($user)->values(),
            'ultimasVueltas' => $ultimasVueltas,
        ]);
    }
}
