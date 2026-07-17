<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\EntidadPublicaController;
use App\Http\Controllers\PlanInstitucionalController;
use App\Http\Controllers\IndicadorController;
use App\Http\Controllers\SeguimientoController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\ReporteController;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Usuarios
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/usuarios/{usuario}/activar',
        [UsuarioController::class, 'activar']
    )->name('usuarios.activar');

    Route::patch(
        '/usuarios/{usuario}/desactivar',
        [UsuarioController::class, 'desactivar']
    )->name('usuarios.desactivar');

    Route::patch(
        '/usuarios/{usuario}/bloquear',
        [UsuarioController::class, 'bloquear']
    )->name('usuarios.bloquear');

    Route::patch(
        '/usuarios/{usuario}/desbloquear',
        [UsuarioController::class, 'desbloquear']
    )->name('usuarios.desbloquear');

    Route::patch(
        '/usuarios/{usuario}/restablecer-password',
        [UsuarioController::class, 'restablecerPassword']
    )->name('usuarios.restablecer-password');

    Route::resource(
        'usuarios',
        UsuarioController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'roles',
        RolController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Entidades públicas
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'entidades',
        EntidadPublicaController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Planes institucionales
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/planes/{plane}/pdf',
        [PlanInstitucionalController::class, 'pdf']
    )->name('planes.pdf');

    Route::resource(
        'planes',
        PlanInstitucionalController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Indicadores
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'indicadores',
        IndicadorController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Seguimientos
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'seguimientos',
        SeguimientoController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Auditoría
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/auditoria',
        [AuditoriaController::class, 'index']
    )->name('auditoria.index');

    /*
    |--------------------------------------------------------------------------
    | Reportes
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/reportes',
        [ReporteController::class, 'index']
    )->name('reportes.index');

    Route::get(
        '/reportes/planes/pdf',
        [ReporteController::class, 'planesPdf']
    )->name('reportes.planes.pdf');

    Route::get(
        '/reportes/indicadores/pdf',
        [ReporteController::class, 'indicadoresPdf']
    )->name('reportes.indicadores.pdf');

    Route::get(
        '/reportes/seguimientos/pdf',
        [ReporteController::class, 'seguimientosPdf']
    )->name('reportes.seguimientos.pdf');

    Route::get(
        '/reportes/auditorias/pdf',
        [ReporteController::class, 'auditoriasPdf']
    )->name('reportes.auditorias.pdf');

    /*
    |--------------------------------------------------------------------------
    | Cerrar sesión
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    )->name('logout');
});
