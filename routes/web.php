<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PurchaseOrderController;


/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

/*
|--------------------------------------------------------------------------
| Protected Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Project Management
    Route::get('/project-management', [ProjectController::class, 'index'])->name('projects.dashboard');
    // Project Registration
    Route::get('/project-management/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/project-management', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/project-management/{project}/edit', [ProjectController::class, 'edit']) ->name('projects.edit');

    Route::put('/project-management/{project}', [ProjectController::class, 'update'])->name('projects.update');

    Route::delete('/project-management/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Client Management
    Route::get('/clients',           [ClientController::class, 'index'])  ->name('client.index');
    Route::get('/clients/create',    [ClientController::class, 'create']) ->name('client.create');
    Route::post('/clients',          [ClientController::class, 'store'])  ->name('client.store');
    Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])   ->name('client.edit');
    Route::put('/clients/{id}',      [ClientController::class, 'update']) ->name('client.update');
    Route::delete('/clients/{id}',   [ClientController::class, 'destroy'])->name('client.destroy');

    // Customer Billing
    Route::get('/customer-billing', function () {
        return view('customer-billing.index');
    })->name('customer-billing.index');

    // Supplier Management
    Route::prefix('suppliers')->name('supplier.')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('index');
    Route::get('/create', [SupplierController::class, 'create'])->name('create');
    Route::post('/', [SupplierController::class, 'store'])->name('store');

    Route::get('/{supplier}', [SupplierController::class, 'show'])->name('show');
    Route::get('/{supplier}/edit', [SupplierController::class, 'edit'])->name('edit');

    Route::put('/{supplier}', [SupplierController::class, 'update'])->name('update');
    Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
});

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::resource('purchase-orders', PurchaseOrderController::class);
