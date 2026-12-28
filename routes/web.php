<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BikeModelController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active.user', 'prevent.back'])->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('dashboard');

    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('bike-models', BikeModelController::class)->except(['show']);
    Route::resource('spare-parts', SparePartController::class)->except(['show']);
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
