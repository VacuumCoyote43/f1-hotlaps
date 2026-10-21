<?php

use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CircuitoController;
use App\Http\Controllers\CompeticionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParticipanteController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\VueltaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('home');

    // Perfil
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'password'])->name('perfil.password');

    // Competiciones
    Route::resource('competiciones', CompeticionController::class)
        ->parameters(['competiciones' => 'competicion']);

    Route::prefix('competiciones/{competicion}')->group(function () {
        Route::post('/unirse', [ParticipanteController::class, 'unirse'])->name('competiciones.unirse');
        Route::delete('/abandonar', [ParticipanteController::class, 'abandonar'])->name('competiciones.abandonar');
        Route::post('/participantes', [ParticipanteController::class, 'store'])->name('competiciones.participantes.store');
        Route::delete('/participantes/{user}', [ParticipanteController::class, 'destroy'])->name('competiciones.participantes.destroy');

        Route::post('/circuitos', [CircuitoController::class, 'store'])->name('circuitos.store');
        Route::put('/circuitos/orden', [CircuitoController::class, 'ordenar'])->name('circuitos.ordenar');

        Route::scopeBindings()->group(function () {
            Route::get('/circuitos/{circuito}', [CircuitoController::class, 'show'])->name('circuitos.show');
            Route::put('/circuitos/{circuito}', [CircuitoController::class, 'update'])->name('circuitos.update');
            Route::delete('/circuitos/{circuito}', [CircuitoController::class, 'destroy'])->name('circuitos.destroy');
            Route::post('/circuitos/{circuito}/finalizar', [CircuitoController::class, 'finalizar'])->name('circuitos.finalizar');

            Route::post('/circuitos/{circuito}/vueltas', [VueltaController::class, 'store'])->name('vueltas.store');
            Route::put('/circuitos/{circuito}/vueltas/{vuelta}', [VueltaController::class, 'update'])->name('vueltas.update');
            Route::delete('/circuitos/{circuito}/vueltas/{vuelta}', [VueltaController::class, 'destroy'])->name('vueltas.destroy');
        });
    });

    // Administración
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::put('/usuarios/{user}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{user}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    });
});
