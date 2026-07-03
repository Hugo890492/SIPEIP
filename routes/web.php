<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\EntidadPublicaController;
use App\Http\Controllers\PlanInstitucionalController;
use App\Http\Controllers\IndicadorController;
use App\Http\Controllers\SeguimientoController;
use App\Http\Controllers\AuditoriaController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('usuarios', UsuarioController::class);
Route::resource('roles', RolController::class);
Route::resource('entidades', EntidadPublicaController::class);
Route::resource('planes', PlanInstitucionalController::class);
Route::resource('indicadores', IndicadorController::class);
Route::resource('seguimientos', SeguimientoController::class);
Route::get('auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
