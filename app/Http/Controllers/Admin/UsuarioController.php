<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Piloto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class UsuarioController extends Controller
{
    public function index(): Response
    {
        $usuarios = User::with('piloto')
            ->withCount(['competiciones', 'competicionesPropias', 'vueltas'])
            ->orderBy('name')
            ->get()
            ->map(fn (User $u) => [
                ...$u->resumen(),
                'email' => $u->email,
                'piloto_id' => $u->piloto_id,
                'es_admin' => $u->es_admin,
                'competiciones_count' => $u->competiciones_count,
                'propias_count' => $u->competiciones_propias_count,
                'vueltas_count' => $u->vueltas_count,
                'created_at' => $u->created_at,
            ]);

        return Inertia::render('Admin/Usuarios', [
            'usuarios' => $usuarios,
            'pilotos' => Piloto::orderBy('nombre')->get(['id', 'nombre', 'src', 'dorsal']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $user = User::create($datos);
        $user->es_admin = $request->boolean('es_admin');
        $user->save();

        return back()->with('success', "Usuario {$user->name} creado.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $datos = $this->validar($request, $user);

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        if ($user->is($request->user()) && ! $request->boolean('es_admin')) {
            throw ValidationException::withMessages(['es_admin' => 'No puedes quitarte a ti mismo el rol de administrador.']);
        }

        $user->fill($datos);
        $user->es_admin = $request->boolean('es_admin');
        $user->save();

        return back()->with('success', "Usuario {$user->name} actualizado.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages(['user' => 'No puedes eliminar tu propia cuenta.']);
        }

        $nombre = $user->name;
        $user->eliminarCompleto();

        return back()->with('success', "Usuario {$nombre} eliminado.");
    }

    private function validar(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('users', 'name')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', Password::min(8)],
            'dorsal' => ['required', 'integer', 'between:0,99'],
            'piloto_id' => ['required', 'exists:pilotos,id'],
            'es_admin' => ['boolean'],
        ]);
    }
}
