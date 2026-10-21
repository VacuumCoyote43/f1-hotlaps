<?php

namespace App\Http\Controllers;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\User;
use App\Models\Vuelta;
use App\Services\ResultadosService;
use App\Support\Tiempo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VueltaController extends Controller
{
    /** Tiempo máximo admitido por vuelta: 10 minutos. */
    private const TIEMPO_MAXIMO = 600000;

    public function __construct(private ResultadosService $resultados)
    {
    }

    public function store(Request $request, Competicion $competicion, Circuito $circuito): RedirectResponse
    {
        $this->asegurarAbierto($circuito);

        $datos = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'tanda' => ['required', 'integer', 'between:0,'.$competicion->tandas],
            ...$this->reglasTiempo($request),
        ]);
        $datos['tanda'] = (int) $datos['tanda'];

        $piloto = User::findOrFail($datos['user_id']);
        $this->authorize('registrarVuelta', [$competicion, $circuito, $piloto]);

        $limite = $datos['tanda'] === Vuelta::TANDA_LIBRES ? $competicion->intentos_libres : $competicion->intentos;
        $nombreTanda = $datos['tanda'] === Vuelta::TANDA_LIBRES ? 'los libres' : "la tanda {$datos['tanda']}";

        $mejorAntes = $this->resultados->mejoresVueltas($circuito)->first()?->tiempo;

        $vuelta = DB::transaction(function () use ($circuito, $competicion, $datos, $limite, $nombreTanda, $piloto) {
            $usadas = $circuito->vueltas()
                ->where('user_id', $piloto->id)
                ->where('tanda', $datos['tanda'])
                ->lockForUpdate()
                ->count();

            if ($usadas >= $limite) {
                throw ValidationException::withMessages([
                    'tanda' => "{$piloto->name} ya ha usado sus {$limite} intentos en {$nombreTanda}.",
                ]);
            }

            return $circuito->vueltas()->create([
                'user_id' => $piloto->id,
                'competicion_id' => $competicion->id,
                'tanda' => $datos['tanda'],
                'vuelta' => $usadas + 1,
                ...$this->normalizar($datos),
            ]);
        });

        $this->resultados->recalcular($circuito);

        return back()->with('success', $this->mensaje($vuelta, $piloto, $mejorAntes));
    }

    public function update(Request $request, Competicion $competicion, Circuito $circuito, Vuelta $vuelta): RedirectResponse
    {
        $this->asegurarAbierto($circuito);
        $this->authorize('modificarVuelta', [$competicion, $vuelta]);

        $datos = $request->validate($this->reglasTiempo($request));

        $vuelta->update($this->normalizar($datos));
        $this->resultados->recalcular($circuito);

        return back()->with('success', 'Vuelta corregida.');
    }

    public function destroy(Competicion $competicion, Circuito $circuito, Vuelta $vuelta): RedirectResponse
    {
        $this->asegurarAbierto($circuito);
        $this->authorize('modificarVuelta', [$competicion, $vuelta]);

        DB::transaction(function () use ($circuito, $vuelta) {
            $vuelta->delete();

            // Renumerar los intentos restantes de esa tanda
            $circuito->vueltas()
                ->where('user_id', $vuelta->user_id)
                ->where('tanda', $vuelta->tanda)
                ->orderBy('vuelta')
                ->get()
                ->each(fn (Vuelta $v, $i) => $v->update(['vuelta' => $i + 1]));
        });

        $this->resultados->recalcular($circuito);

        return back()->with('success', 'Vuelta eliminada.');
    }

    private function asegurarAbierto(Circuito $circuito): void
    {
        if ($circuito->finalizado) {
            throw ValidationException::withMessages([
                'circuito' => 'Este circuito ya está finalizado. Reábrelo para modificar vueltas.',
            ]);
        }
    }

    private function reglasTiempo(Request $request): array
    {
        return [
            'dnf' => ['boolean'],
            'offtrack' => ['boolean'],
            'tiempo' => [
                'nullable',
                Rule::requiredIf(fn () => ! $request->boolean('dnf')),
                'integer',
                'between:1,'.self::TIEMPO_MAXIMO,
            ],
        ];
    }

    /**
     * Una vuelta DNF no tiene tiempo.
     */
    private function normalizar(array $datos): array
    {
        $dnf = (bool) ($datos['dnf'] ?? false);

        return [
            'dnf' => $dnf,
            'offtrack' => ! $dnf && (bool) ($datos['offtrack'] ?? false),
            'tiempo' => $dnf ? null : $datos['tiempo'],
        ];
    }

    private function mensaje(Vuelta $vuelta, User $piloto, ?int $mejorAntes): string
    {
        if ($vuelta->dnf) {
            return "DNF registrado para {$piloto->name}.";
        }

        $tiempo = Tiempo::formatear($vuelta->tiempo);

        if ($vuelta->offtrack) {
            return "{$tiempo} de {$piloto->name} — vuelta invalidada por track limits.";
        }

        if ($vuelta->tanda !== Vuelta::TANDA_LIBRES && ($mejorAntes === null || $vuelta->tiempo < $mejorAntes)) {
            return "¡VUELTA MÁS RÁPIDA! {$piloto->name} lidera con {$tiempo}.";
        }

        return "{$tiempo} registrado para {$piloto->name}.";
    }
}
