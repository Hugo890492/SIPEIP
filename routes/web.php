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

Route::view('/', 'landing')->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')->name('login.post');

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

    Route::get('/dashboard', [DashboardController::class, 'index'])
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
    )->except('show');

    /*
    |--------------------------------------------------------------------------
    | Entidades públicas
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'entidades',
        EntidadPublicaController::class
    )->except('show');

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

Route::middleware(['auth'])->group(function () {
    Route::resource('proyectos', \App\Http\Controllers\ProyectoController::class);
    Route::resource('obras', \App\Http\Controllers\ObraController::class);
    Route::get('objetivos', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'index'])->name('objetivos.index');
    Route::post('objetivos', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'guardar'])->name('objetivos.store');
    Route::put('objetivos/{objetivo}', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'guardar'])->name('objetivos.update');
    Route::post('proyectos/{proyecto}/oei', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'vincular'])->name('proyectos.oei');
    Route::get('pai', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'pai'])->name('pai.index');
    Route::post('pai', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'crearPai'])->name('pai.store');
    Route::post('pai/{pai}/proyectos', [\App\Http\Controllers\EstrategiaInstitucionalController::class,'programar'])->name('pai.programar');
    Route::prefix('proyectos/{proyecto}/foda')->name('foda.')->controller(\App\Http\Controllers\FodaController::class)->group(function(){
        Route::get('/', 'show')->name('show'); Route::post('/', 'crear')->name('crear');
        Route::post('factores','factor')->name('factor.store'); Route::put('factores/{factor}','factor')->name('factor.update'); Route::delete('factores/{factor}','borrarFactor')->name('factor.destroy');
        Route::post('estrategias','estrategia')->name('estrategia.store'); Route::put('estrategias/{estrategia}','estrategia')->name('estrategia.update'); Route::delete('estrategias/{estrategia}','borrarEstrategia')->name('estrategia.destroy');
        Route::post('completar','completar')->name('completar'); Route::post('reabrir','reabrir')->name('reabrir'); Route::get('exportar/{formato}','exportar')->whereIn('formato',['json','pdf'])->name('exportar');
    });
    Route::get('poa',[\App\Http\Controllers\PoaController::class,'index'])->name('poa.index');
    Route::post('poa',[\App\Http\Controllers\PoaController::class,'store'])->name('poa.store');
    Route::get('poa/{actividad}',[\App\Http\Controllers\PoaController::class,'show'])->name('poa.show');
    Route::put('poa/{actividad}',[\App\Http\Controllers\PoaController::class,'update'])->name('poa.update');
    Route::post('poa/{actividad}/transicion',[\App\Http\Controllers\PoaController::class,'transicion'])->name('poa.transicion');
    Route::get('notificaciones',[\App\Http\Controllers\NotificacionPoaController::class,'index'])->name('notificaciones.index');
    Route::get('notificaciones/historial',[\App\Http\Controllers\NotificacionPoaController::class,'historial'])->name('notificaciones.historial');
    Route::post('notificaciones/preferencias',[\App\Http\Controllers\NotificacionPoaController::class,'preferencias'])->name('notificaciones.preferencias');
    Route::post('notificaciones/{notificacion}/leer',[\App\Http\Controllers\NotificacionPoaController::class,'leer'])->name('notificaciones.leer');
});
