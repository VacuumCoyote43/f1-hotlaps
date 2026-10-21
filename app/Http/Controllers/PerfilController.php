<?php

namespace App\Http\Controllers;

use App\Models\Piloto;
use App\Models\Vuelta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class PerfilController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user()->load('piloto');
        $resultados = $user->resultados();

        return Inertia::render('Perfil/Edit', [
            'perfil' => $user->only(['id', 'name', 'email', 'dorsal', 'piloto_id']),
            'pilotos' => Piloto::orderBy('nombre')->get(['id', 'nombre', 'src', 'dorsal']),
            'stats' => [
                'vueltas' => $user->vueltas()->count(),
                'validas' => $user->vueltas()->validas()->count(),
                'victorias' => (clone $resultados)->where('posicion', 1)->count(),
                'podios' => (clone $resultados)->where('posicion', '<=', 3)->count(),
                'puntos' => (int) (clone $resultados)->sum('puntos'),
                'mejor_vuelta' => $user->vueltas()->validas()->where('tanda', '>', Vuelta::TANDA_LIBRES)
                    ->with('circuito:id,nombre,codigo')->orderBy('tiempo')->first(['id', 'tiempo', 'circuito_id']),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('users', 'name')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'dorsal' => ['required', 'integer', 'between:0,99'],
            'piloto_id' => ['required', 'exists:pilotos,id'],
        ]);

        $user->update($datos);

        return back()->with('success', 'Perfil guardado.');
    }

    public function password(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $datos['password']]);

        return back()->with('success', 'Contraseña actualizada.');
    }
}
