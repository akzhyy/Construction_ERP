<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\CustomerBillingController;
<<<<<<< Updated upstream
use App\Http\Controllers\ItemCategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\StockLedgerController;
use App\Http\Controllers\StockTransferController;
=======
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\NotificationController;


>>>>>>> Stashed changes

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

    // Item Categories
    Route::resource('item-categories', ItemCategoryController::class);

    // Item Management
    Route::resource('items', ItemController::class);

    // Warehouse Management
    Route::resource('warehouses', WarehouseController::class);

    // Inventory Management
    Route::get('/inventory', [InventoryController::class, 'index'])
    ->name('inventory.index');

    // Stock In Management
    Route::get('/stock-in/create', [StockInController::class, 'create'])
    ->name('stock-in.create');

    Route::post('/stock-in', [StockInController::class, 'store'])
    ->name('stock-in.store');

    // Stock Out Management
    Route::get('/stock-out/available-items/{warehouseId}',
       [StockOutController::class, 'availableItems']
        )->name('stock-out.available-items');

    Route::get('/stock-out/create', [StockOutController::class, 'create'])
    ->name('stock-out.create');

    Route::post('/stock-out', [StockOutController::class, 'store'])
    ->name('stock-out.store');

    // Stock Ledger
    Route::get('/stock-ledger', [StockLedgerController::class, 'index'])
    ->name('stock-ledger.index');

    // Stock Transfer Management
    Route::get('/stock-transfers/create', [StockTransferController::class, 'create'])
    ->name('stock-transfers.create');

    Route::post('/stock-transfers', [StockTransferController::class, 'store'])
    ->name('stock-transfers.store');

    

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

// Admin-only
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::prefix('customer-billing')->name('customer-billing.')->group(function () {
        Route::get('/', [CustomerBillingController::class, 'index'])->name('index');
        Route::post('/', [CustomerBillingController::class, 'store'])->name('store');
        Route::get('/{invoice}', [CustomerBillingController::class, 'show'])->name('show');
        Route::get('/{invoice}/edit', [CustomerBillingController::class, 'edit'])->name('edit');
        Route::put('/{invoice}', [CustomerBillingController::class, 'update'])->name('update');
        Route::delete('/{invoice}', [CustomerBillingController::class, 'destroy'])->name('destroy');
        Route::get('/{invoice}/pdf', [CustomerBillingController::class, 'downloadPdf'])->name('pdf');
    });
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/project/{project}', [ReportsController::class, 'projectOverview'])->name('project');
        Route::get('/project/{project}/pdf', [ReportsController::class, 'projectOverviewPdf'])->name('project.pdf');
    });
});


Route::post('/projects/{project}/milestones', [MilestoneController::class, 'store'])->name('milestones.store');
Route::put('/milestones/{milestone}', [MilestoneController::class, 'update'])->name('milestones.update');
Route::delete('/milestones/{milestone}', [MilestoneController::class, 'destroy'])->name('milestones.destroy');
Route::post('/milestones/{milestone}/complete', [MilestoneController::class, 'markComplete'])->name('milestones.complete');
Route::post('/milestones/{milestone}/approve-invoice', [MilestoneController::class, 'approveAndInvoice'])
     ->middleware('admin')->name('milestones.approve-invoice');

     Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
Route::post('/{invoice}/mark-paid', [CustomerBillingController::class, 'markPaid'])
     ->name('mark-paid');