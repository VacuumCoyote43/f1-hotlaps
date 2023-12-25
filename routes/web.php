<?php

use App\Http\Controllers\CircuitoController;
use App\Http\Controllers\CompeticionController;
use App\Http\Controllers\JuegoController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehiculoController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//login routes
Auth::routes();

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/csrf-token', function() {
    return response()->json([
        'csrfToken' => csrf_token()
    ]);
});

Route::get('/login', 'App\Http\Controllers\Auth\LoginController@showLoginForm')->name('login');
//logout
Route::get('/logout', 'App\Http\Controllers\Auth\LoginController@logout')->name('logout');
Route::post('/change-password', [App\Http\Controllers\Auth\LoginController::class, 'updatePassword'])->name('update-password');

Route::get('/test', function () {
    //Send an email to the user.
    $user = User::where('name', 'sidney')->first();

    $user->notify(new \App\Notifications\PasswordReset($user));
    echo 'hecho';
});

Route::group(['middleware' => ['auth']], function () {
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/listado', [UserController::class, 'listado'])->name('users.listado');
        Route::get('/edit/{id}', [UserController::class, 'index'])->name('users.edit');
        Route::post('/update/{id?}',[UserController::class, 'update'])->name('users.update');
        Route::get('/create', [UserController::class , 'create'])->name('users.create');
        Route::post('/store', [UserController::class , 'store'])->name('users.store');
        Route::get('/delete/{id}', 'UserController@delete')->name('users.delete');
    });

    //competiciones
    Route::prefix('competiciones')->group(function(){
        Route::get('/', [CompeticionController::class , 'index'])->name('competiciones.index');
        Route::get('{id}/participantes', [CompeticionController::class , 'participantes'])->name('competiciones.participantes');
        Route::get('/show/{id}', [CompeticionController::class , 'show'])->name('competiciones.show');
        Route::get('{id}/edit', [CompeticionController::class , 'edit'])->name('competiciones.edit');
        Route::post('/update', [CompeticionController::class , 'update'])->name('competiciones.update');
        Route::get('/create', [CompeticionController::class , 'create_view'])->name('competiciones.create_view');
        Route::post('/store', [CompeticionController::class , 'create'])->name('competiciones.create');
        Route::get('/resultados/{circuito_id}/{competicion_id}', [CompeticionController::class , 'ver_resultados'])->name('competiciones.resultados');
        Route::post('/add_circuito', [CompeticionController::class , 'add_circuito'])->name('competiciones.add_circuito');
        Route::post('/add_piloto', [CompeticionController::class , 'add_piloto'])->name('competiciones.add_piloto');
        Route::post('/delete_user/{competicion_id}/{user_id}', [CompeticionController::class , 'delete_user'])->name('competiciones.delete_user');
        Route::delete('/delete_competicion/{id}', [CompeticionController::class , 'delete_competicion'])->name('competiciones.delete_competicion');
    });


    //circuitos
    Route::prefix('circuitos')->group(function(){
        Route::get('/', [CircuitoController::class , 'index'])->name('circuitos.index');
        // Route::get('/create', 'CircuitoController@create')->name('circuitos.create');
        Route::post('/store', [CircuitoController::class , 'store'])->name('circuitos.store');
        Route::get('/sesion/{cicuito_id}/{competicion_id}', [CircuitoController::class , 'sesion'])->name('circuitos.sesion');
        Route::post('/{id}/{competicion_id}/registro', [CircuitoController::class , 'save_registro'])->name('circuitos.save_registro');
        Route::get('/leaderboard/{circuito_id}/{competicion_id}/{tanda}/{es_libre}', [CircuitoController::class , 'get_leaderboard'])->name('circuitos.get_leaderboard');
        Route::post('/end_sesion/{circuito_id}/{competicion_id}', [CircuitoController::class , 'end_sesion'])->name('circuitos.end_sesion');
        Route::post('/save_sesion/{circuito_id}/{competicion_id}', [CircuitoController::class , 'save_sesion'])->name('circuitos.save_sesion');
        // Route::get('/edit/{id}', 'CircuitoController@edit')->name('circuitos.edit');
        // Route::post('/update', 'CircuitoController@update')->name('circuitos.update');
        // Route::get('/delete/{id}', 'CircuitoController@delete')->name('circuitos.delete');
    });

    //vehiculos
    Route::prefix('vehiculos')->group(function(){
        Route::get('/search', [VehiculoController::class , 'search'])->name('vehiculos.search');
    });

    //juegos
    Route::prefix('juegos')->group(function(){
        Route::get('/search', [JuegoController::class , 'search'])->name('juegos.search');

    });

    //tags
    Route::prefix('tags')->group(function(){
        Route::get('/search', [TagController::class , 'search'])->name('tags.search');
    });
});



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

