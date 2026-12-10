<?php

use App\Models\User;
use Carbon\Carbon;

test('un usuario activo puede acceder al sistema', function () {
    $usuario = new User([
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    expect($usuario->estaActivo())
        ->toBeTrue();
});

test('un usuario inactivo no puede acceder al sistema', function () {
    $usuario = new User([
        'estado' => false,
        'estado_cuenta' => 'Inactivo',
    ]);

    expect($usuario->estaActivo())
        ->toBeFalse();
});

test('detecta una cuenta con estado bloqueado', function () {
    $usuario = new User([
        'estado' => false,
        'estado_cuenta' => 'Bloqueado',
    ]);

    expect($usuario->estaBloqueado())
        ->toBeTrue();
});

test('detecta un bloqueo temporal vigente', function () {
    $usuario = new User([
        'estado' => true,
        'estado_cuenta' => 'Activo',
        'bloqueado_hasta' => Carbon::now()->addMinutes(20),
    ]);

    expect($usuario->estaBloqueado())
        ->toBeTrue();
});

test('un usuario sin bloqueo puede ingresar', function () {
    $usuario = new User([
        'estado' => true,
        'estado_cuenta' => 'Activo',
        'bloqueado_hasta' => null,
    ]);

    expect($usuario->estaBloqueado())
        ->toBeFalse();
});
