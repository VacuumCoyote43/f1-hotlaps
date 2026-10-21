<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Muestra los errores HTTP con la página de error de la app (Inertia).
     * Con APP_DEBUG activo, los 500 siguen mostrando la página de depuración de Laravel.
     */
    public function render($request, Throwable $e): Response
    {
        $response = parent::render($request, $e);
        $status = $response->getStatusCode();

        $mostrar = in_array($status, [403, 404, 429], true)
            || (! config('app.debug') && in_array($status, [500, 503], true));

        if ($mostrar && ! $request->expectsJson() && $this->esNavegacion($request)) {
            return Inertia::render('Error', ['status' => $status])
                ->toResponse($request)
                ->setStatusCode($status);
        }

        if ($status === 419) {
            return back()->with('error', 'La sesión ha caducado. Inténtalo de nuevo.');
        }

        return $response;
    }

    private function esNavegacion(Request $request): bool
    {
        return $request->isMethod('GET') || $request->header('X-Inertia');
    }
}
