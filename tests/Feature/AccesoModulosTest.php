<?php

use App\Models\User;

test('un visitante es redirigido al login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('un usuario autenticado puede acceder al dashboard', function () {
    $usuario = User::factory()->create([
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    $response = $this
        ->actingAs($usuario)
        ->get(route('dashboard'));

    $response->assertStatus(200);
});

test('un visitante no puede acceder al módulo de planes', function () {
    $response = $this->get(route('planes.index'));

    $response->assertRedirect(route('login'));
});

test('un visitante no puede acceder al módulo de usuarios', function () {
    $response = $this->get(route('usuarios.index'));

    $response->assertRedirect(route('login'));
});

test('un visitante no puede acceder a reportes', function () {
    $response = $this->get(route('reportes.index'));

    $response->assertRedirect(route('login'));
});
