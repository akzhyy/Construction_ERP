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

Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');


//  Protected Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');

// Protected Client Management routes
Route::middleware('auth')->group(function () {

    Route::get('/clients', [ClientController::class, 'index'])->name('client.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('client.create');
    Route::post('clients', [ClientController::class, 'store'])->name('client.store');
    Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('client.edit');
    Route::put('clients/{id}', [ClientController::class, 'update'])->name('client.update');
    Route::delete('/clients/{id}', [ClientController::class, 'destroy'])->name('client.destroy');

    // Protected Customer - Billing routes

    Route::get('/customer-billing', function () {
        return view('customer-billing.index');
    })->name('customer-billing.index');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
