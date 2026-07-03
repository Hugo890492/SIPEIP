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
use App\Http\Controllers\ReporteController;

Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');

Route::get('reportes/planes/pdf', [ReporteController::class, 'planesPdf'])->name('reportes.planes.pdf');
Route::get('reportes/planes/excel', [ReporteController::class, 'planesExcel'])->name('reportes.planes.excel');

Route::get('reportes/indicadores/pdf', [ReporteController::class, 'indicadoresPdf'])->name('reportes.indicadores.pdf');
Route::get('reportes/indicadores/excel', [ReporteController::class, 'indicadoresExcel'])->name('reportes.indicadores.excel');

Route::get('reportes/seguimientos/pdf', [ReporteController::class, 'seguimientosPdf'])->name('reportes.seguimientos.pdf');
Route::get('reportes/seguimientos/excel', [ReporteController::class, 'seguimientosExcel'])->name('reportes.seguimientos.excel');

Route::get('reportes/auditorias/pdf', [ReporteController::class, 'auditoriasPdf'])->name('reportes.auditorias.pdf');
Route::get('reportes/auditorias/excel', [ReporteController::class, 'auditoriasExcel'])->name('reportes.auditorias.excel');
