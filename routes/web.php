<?php

use App\Http\Controllers\CompeticionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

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

Route::group( [], function () {
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::post('/update',[UserController::class, 'update'])->name('users.update');
        Route::get('/create', 'UserController@create')->name('users.create');
        Route::post('/store', 'UserController@store')->name('users.store');
        Route::get('/delete/{id}', 'UserController@delete')->name('users.delete');
    });

    //competiciones
    Route::prefix('competiciones')->group(function(){
        Route::get('/', [CompeticionController::class , 'index'])->name('competiciones.index');
        Route::get('{id}/participantes', [CompeticionController::class , 'participantes'])->name('competiciones.participantes');
        Route::get('{id}', [CompeticionController::class , 'show'])->name('competiciones.show');
        Route::get('{id}/edit', [CompeticionController::class , 'edit'])->name('competiciones.edit');
        Route::post('/update', [CompeticionController::class , 'update'])->name('competiciones.update');
        Route::get('/resultados/{circuito_id}/{competicion_id}', [CompeticionController::class , 'ver_resultados'])->name('competiciones.resultados');
    });

})->middleware('auth');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

