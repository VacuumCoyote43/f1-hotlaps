<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\User;
use App\Services\ResultadosService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ParticipanteController extends Controller
{
    public function __construct(private ResultadosService $resultados)
    {
    }

    public function unirse(Request $request, Competicion $competicion): RedirectResponse
    {
        $this->authorize('unirse', $competicion);

        $competicion->participantes()->attach($request->user()->id);

        return back()->with('success', "Te has inscrito en «{$competicion->nombre}». ¡A por la pole!");
    }

    public function abandonar(Request $request, Competicion $competicion): RedirectResponse
    {
        abort_unless($competicion->tieneParticipante($request->user()), 403);

        $this->quitar($competicion, $request->user());

        return back()->with('success', "Has abandonado «{$competicion->nombre}».");
    }

    /**
     * El organizador inscribe a otro usuario.
     */
    public function store(Request $request, Competicion $competicion): RedirectResponse
    {
        $this->authorize('update', $competicion);

        $datos = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($datos['user_id']);

        if ($competicion->tieneParticipante($user)) {
            throw ValidationException::withMessages(['user_id' => "{$user->name} ya participa."]);
        }

        if ($competicion->estaLlena()) {
            throw ValidationException::withMessages(['user_id' => 'La competición está completa.']);
        }

        $competicion->participantes()->attach($user->id);

        return back()->with('success', "{$user->name} se une a la parrilla.");
    }

    public function destroy(Competicion $competicion, User $user): RedirectResponse
    {
        $this->authorize('update', $competicion);
        abort_unless($competicion->tieneParticipante($user), 404);

        $this->quitar($competicion, $user);

        return back()->with('success', "{$user->name} ya no participa.");
    }

    /**
     * Saca a un usuario de la competición junto con sus vueltas y resultados.
     */
    private function quitar(Competicion $competicion, User $user): void
    {
        DB::transaction(function () use ($competicion, $user) {
            $competicion->vueltas()->where('user_id', $user->id)->delete();
            $competicion->resultados()->where('user_id', $user->id)->delete();
            $competicion->participantes()->detach($user->id);
            $this->resultados->recalcularCompeticion($competicion);
        });
    }
}
