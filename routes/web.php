<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BikeModelController;
use App\Http\Controllers\BikeSaleController;
use App\Http\Controllers\BikeStockController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerLedgerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatabaseBackupController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PosUdharController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active.user', 'prevent.back', 'log.activity'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pos', [PosController::class, 'index'])
        ->middleware('can:pos.view')
        ->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])
        ->middleware('can:pos.view')
        ->name('pos.checkout');
    Route::get('/pos/sales', [PosController::class, 'sales'])
        ->middleware('can:pos.sales')
        ->name('pos.sales');
    Route::get('/pos/sales/{posSale}/receipt', [PosController::class, 'receipt'])
        ->middleware('can:pos.sales')
        ->name('pos.receipt');
    Route::get('/pos/sales/{posSale}/edit', [PosController::class, 'edit'])
        ->middleware('can:pos.sales')
        ->name('pos.edit');
    Route::put('/pos/sales/{posSale}', [PosController::class, 'update'])
        ->middleware('can:pos.sales')
        ->name('pos.update');

    // POS Udhar / Khata
    Route::get('/pos/udhar', [PosUdharController::class, 'index'])
        ->middleware('can:pos.udhar')
        ->name('pos.udhar.index');
    Route::get('/pos/udhar/{customer}', [PosUdharController::class, 'show'])
        ->middleware('can:pos.udhar')
        ->name('pos.udhar.show');
    Route::post('/pos/udhar/{customer}', [PosUdharController::class, 'storePayment'])
        ->middleware('can:pos.udhar')
        ->name('pos.udhar.store');
    Route::delete('/pos/udhar/transactions/{transaction}', [PosUdharController::class, 'destroyTransaction'])
        ->middleware('can:pos.udhar')
        ->name('pos.udhar.destroy');

    // Full Database SQL Backup (Super Admin only)
    Route::get('/backup/database', [DatabaseBackupController::class, 'download'])
        ->name('backup.database');

    // System Activity & Route Audit Logs (Super Admin only)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');
    Route::delete('/activity-logs/prune', [ActivityLogController::class, 'prune'])
        ->name('activity-logs.prune');

    // Reports
    Route::get('/reports/daily', [ReportController::class, 'daily'])
        ->middleware('can:reports.daily')
        ->name('reports.daily');

    // Roles
    Route::get('/roles', [RoleController::class, 'index'])->middleware('can:roles.view')->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->middleware('can:roles.create')->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('can:roles.create')->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->middleware('can:roles.edit')->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('can:roles.edit')->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('can:roles.delete')->name('roles.destroy');

    // Users
    Route::get('/users', [UserController::class, 'index'])->middleware('can:users.view')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('can:users.create')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->middleware('can:users.create')->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('can:users.edit')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:users.edit')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('can:users.delete')->name('users.destroy');

    // Bike Models
    Route::get('/bike-models', [BikeModelController::class, 'index'])->middleware('can:bike-models.view')->name('bike-models.index');
    Route::get('/bike-models/create', [BikeModelController::class, 'create'])->middleware('can:bike-models.create')->name('bike-models.create');
    Route::post('/bike-models', [BikeModelController::class, 'store'])->middleware('can:bike-models.create')->name('bike-models.store');
    Route::get('/bike-models/{bike_model}/edit', [BikeModelController::class, 'edit'])->middleware('can:bike-models.edit')->name('bike-models.edit');
    Route::put('/bike-models/{bike_model}', [BikeModelController::class, 'update'])->middleware('can:bike-models.edit')->name('bike-models.update');
    Route::delete('/bike-models/{bike_model}', [BikeModelController::class, 'destroy'])->middleware('can:bike-models.delete')->name('bike-models.destroy');

    // Bike Stock
    Route::get('/bike-stock', [BikeStockController::class, 'index'])->middleware('can:bike-stock.view')->name('bike-stock.index');
    Route::get('/bike-stock/create', [BikeStockController::class, 'create'])->middleware('can:bike-stock.create')->name('bike-stock.create');
    Route::post('/bike-stock', [BikeStockController::class, 'store'])->middleware('can:bike-stock.create')->name('bike-stock.store');
    Route::delete('/bike-stock/{bikeStock}', [BikeStockController::class, 'destroy'])->middleware('can:bike-stock.delete')->name('bike-stock.destroy');

    // Spare Parts Catalog
    Route::get('/spare-parts', [SparePartController::class, 'index'])->middleware('can:spare-parts.view')->name('spare-parts.index');
    Route::get('/spare-parts/export-sql', [SparePartController::class, 'exportSql'])->middleware('can:spare-parts.view')->name('spare-parts.export-sql');
    Route::get('/spare-parts/create', [SparePartController::class, 'create'])->middleware('can:spare-parts.create')->name('spare-parts.create');
    Route::post('/spare-parts', [SparePartController::class, 'store'])->middleware('can:spare-parts.create')->name('spare-parts.store');
    Route::get('/spare-parts/{spare_part}/edit', [SparePartController::class, 'edit'])->middleware('can:spare-parts.edit')->name('spare-parts.edit');
    Route::put('/spare-parts/{spare_part}', [SparePartController::class, 'update'])->middleware('can:spare-parts.edit')->name('spare-parts.update');
    Route::delete('/spare-parts/{spare_part}', [SparePartController::class, 'destroy'])->middleware('can:spare-parts.delete')->name('spare-parts.destroy');

    // Parts Inventory (Stock In / GST / POS Rate)
    Route::get('/inventory', [InventoryController::class, 'index'])->middleware('can:inventory.view')->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->middleware('can:inventory.create')->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->middleware('can:inventory.create')->name('inventory.store');
    Route::get('/inventory/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])->middleware('can:customers.view')->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->middleware('can:customers.create')->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->middleware('can:customers.create')->name('customers.store');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->middleware('can:customers.edit')->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('can:customers.edit')->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('can:customers.delete')->name('customers.destroy');

    // Bike Sales
    Route::get('/bike-sales', [BikeSaleController::class, 'index'])->middleware('can:bike-sales.view')->name('bike-sales.index');
    Route::get('/bike-sales/create', [BikeSaleController::class, 'create'])->middleware('can:bike-sales.create')->name('bike-sales.create');
    Route::post('/bike-sales', [BikeSaleController::class, 'store'])->middleware('can:bike-sales.create')->name('bike-sales.store');
    Route::delete('/bike-sales/{bike_sale}', [BikeSaleController::class, 'destroy'])->middleware('can:bike-sales.delete')->name('bike-sales.destroy');

    // Customer Khata / Ledger
    Route::get('/customer-ledger', [CustomerLedgerController::class, 'index'])->middleware('can:customer-ledger.view')->name('customer-ledger.index');
    Route::get('/customers/{customer}/ledger', [CustomerLedgerController::class, 'show'])->middleware('can:customer-ledger.view')->name('customer-ledger.show');
    Route::post('/customers/{customer}/ledger', [CustomerLedgerController::class, 'storeTransaction'])->middleware('can:customer-ledger.create')->name('customer-ledger.store');
    Route::delete('/customer-transactions/{transaction}', [CustomerLedgerController::class, 'destroyTransaction'])->middleware('can:customer-ledger.delete')->name('customer-ledger.destroy');

    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.edit');
    Route::put('/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
