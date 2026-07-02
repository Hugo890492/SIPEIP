<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;

Route::get('/', [DashboardController::class,'index'])->name('dashboard');

Route::resource('usuarios', UsuarioController::class);
Route::resource('roles', RolController::class);
