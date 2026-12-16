<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function(){
    return view('auth.login');
})->name('login');

Route::get('/dashboard', function() {
    return view('dashboard');
})->name('dashboard')->middleware('auth');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/clients', [ClientController::class, 'index'])->name('client.index');
Route::get('/clients/create', [ClientController::class, 'create'])->name('client.create');
Route::post('clients', [ClientController::class, 'store'])->name('client.store');
Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('client.edit');
Route::put('clients/{id}', [ClientController::class, 'update'])->name('client.update');
Route::delete('/clients/{id}', [ClientController::class, 'destroy'])->name('client.destroy');