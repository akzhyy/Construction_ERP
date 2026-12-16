<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
| Send the base URL straight to the login screen (or dashboard if already
| authenticated — the auth middleware / guest middleware will handle it).
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Guest only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
| Used by the "Logout" link in the sidebar/header dropdown.
| Adjust the implementation to match your LoginController if you have a
| dedicated logout() method.
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | Client Management (Master Management)
    |----------------------------------------------------------------------
    */
    Route::prefix('clients')->name('client.')->group(function () {

        Route::get('/',              [ClientController::class, 'index'])  ->name('index');
        Route::get('/create',        [ClientController::class, 'create']) ->name('create');
        Route::post('/',             [ClientController::class, 'store'])  ->name('store');
        Route::get('/{id}/edit',     [ClientController::class, 'edit'])   ->name('edit');
        Route::put('/{id}',          [ClientController::class, 'update']) ->name('update');
        Route::delete('/{id}',       [ClientController::class, 'destroy'])->name('destroy');

    });

});