<?php

use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

Route::resource('roles', RoleController::class)->except(['show']);
Route::resource('users', UserController::class)->except(['show']);
