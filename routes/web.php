<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\CustomerBillingController;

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

    // Project Management (full resource under /project-management, named projects.*)
    Route::prefix('project-management')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
    });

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

    // Purchase Orders
    Route::resource('purchase-orders', PurchaseOrderController::class);

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::prefix('customer-billing')->name('customer-billing.')->group(function () {
    Route::get('/', [CustomerBillingController::class, 'index'])->name('index');
    Route::post('/', [CustomerBillingController::class, 'store'])->name('store');
    Route::get('/{invoice}', [CustomerBillingController::class, 'show'])->name('show');
    Route::get('/{invoice}/edit', [CustomerBillingController::class, 'edit'])->name('edit');
    Route::put('/{invoice}', [CustomerBillingController::class, 'update'])->name('update');
    Route::delete('/{invoice}', [CustomerBillingController::class, 'destroy'])->name('destroy');
    Route::get('/{invoice}/pdf', [CustomerBillingController::class, 'downloadPdf'])->name('pdf');
});