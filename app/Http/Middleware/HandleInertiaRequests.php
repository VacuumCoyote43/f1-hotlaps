<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => fn () => $request->user() ? [
                'user' => [
                    ...$request->user()->loadMissing('piloto')->resumen(),
                    'email' => $request->user()->email,
                    'es_admin' => $request->user()->es_admin,
                ],
            ] : null,
            // Cada aviso lleva un id para que el cliente lo muestre aunque se repita el texto
            'toast' => fn () => collect(['success', 'error'])
                ->filter(fn ($tipo) => $request->session()->has($tipo))
                ->map(fn ($tipo) => [
                    'id' => (string) Str::uuid(),
                    'tipo' => $tipo,
                    'mensaje' => $request->session()->get($tipo),
                ])
                ->first(),
        ];
    }
}
