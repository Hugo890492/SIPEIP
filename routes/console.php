<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

\Illuminate\Support\Facades\Artisan::command('sipeip:notificar', function () {
    \App\Services\NotificacionesPoa::detectar();
    \App\Services\NotificacionesPoa::procesar();
    $this->line('Eventos POA revisados y notificaciones encoladas.');
})->purpose('Detectar eventos temporales y procesar el buzón de salida POA');
\Illuminate\Support\Facades\Schedule::command('sipeip:notificar')->everyTenSeconds()->withoutOverlapping(2);

\Illuminate\Support\Facades\Artisan::command('sipeip:demo', function () {
    if (!app()->environment('local') || config('mail.default') !== 'log') { $this->error('La demo solo se puede cargar en APP_ENV=local y MAIL_MAILER=log.'); return 1; }
    $cred = \App\Services\DemoV2::crear();
    $this->line('Demo creada. Guarde estas contraseñas en un lugar seguro; solo se muestran al crear cada cuenta.');
    foreach($cred as [$email,$pass]) $this->line($email.'  |  '.$pass);
    if (!$cred) $this->line('Las cuentas de demo ya existen; no se cambiaron las contraseñas.');
    return 0;
})->purpose('Cargar datos ficticios y crear cuentas locales con contraseñas aleatorias');

\Illuminate\Support\Facades\Artisan::command('sipeip:feriado {fecha} {nombre}', function () {
    $fecha=$this->argument('fecha');$v=\Illuminate\Support\Facades\Validator::make(['fecha'=>$fecha,'nombre'=>$this->argument('nombre')],['fecha'=>'required|date_format:Y-m-d','nombre'=>'required|string|max:255']);
    if($v->fails()){ $this->error($v->errors()->first());return 1; }
    \Illuminate\Support\Facades\DB::table('poa_feriados')->updateOrInsert(['fecha'=>$fecha],['nombre'=>$this->argument('nombre')]);$this->line('Feriado registrado.');return 0;
})->purpose('Registrar feriado institucional para el cálculo de días hábiles');
