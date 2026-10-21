<?php

namespace App\Http\Controllers;

use App\Models\Piloto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Auth/Login');
    }

    /**
     * Permite iniciar sesión con el nombre de usuario o con el email.
     */
    public function login(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ]);

        $campo = filter_var($datos['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (! Auth::attempt([$campo => $datos['login'], 'password' => $datos['password']], $datos['remember'] ?? false)) {
            throw ValidationException::withMessages([
                'login' => 'Usuario o contraseña incorrectos.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', '¡Bienvenido de nuevo, '.Auth::user()->name.'!');
    }

    public function showRegister(): Response
    {
        return Inertia::render('Auth/Register', [
            'pilotos' => Piloto::orderBy('nombre')->get(['id', 'nombre', 'src', 'dorsal']),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:40', 'alpha_dash', 'unique:users,name'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'piloto_id' => ['required', 'exists:pilotos,id'],
            'dorsal' => ['required', 'integer', 'between:0,99'],
        ]);

        $user = User::create($datos);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', '¡Bienvenido al paddock, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
