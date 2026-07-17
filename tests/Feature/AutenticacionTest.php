<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('muestra correctamente la pantalla de login', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertViewIs('auth.login');
});

test('un usuario activo puede iniciar sesión', function () {
    $usuario = User::factory()->create([
        'email' => 'usuario@sipeip.test',
        'password' => Hash::make('password123'),
        'estado' => true,
        'estado_cuenta' => 'Activo',
        'intentos_fallidos' => 0,
    ]);

    $response = $this->post(route('login.post'), [
        'email' => 'usuario@sipeip.test',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($usuario);
});

test('rechaza credenciales incorrectas', function () {
    User::factory()->create([
        'email' => 'usuario@sipeip.test',
        'password' => Hash::make('password123'),
        'estado' => true,
        'estado_cuenta' => 'Activo',
        'intentos_fallidos' => 0,
    ]);

    $response = $this
        ->from(route('login'))
        ->post(route('login.post'), [
            'email' => 'usuario@sipeip.test',
            'password' => 'incorrecta',
        ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('un usuario bloqueado no puede iniciar sesión', function () {
    User::factory()->create([
        'email' => 'bloqueado@sipeip.test',
        'password' => Hash::make('password123'),
        'estado' => false,
        'estado_cuenta' => 'Bloqueado',
        'intentos_fallidos' => 5,
        'bloqueado_hasta' => now()->addMinutes(30),
    ]);

    $response = $this
        ->from(route('login'))
        ->post(route('login.post'), [
            'email' => 'bloqueado@sipeip.test',
            'password' => 'password123',
        ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('un usuario puede cerrar sesión', function () {
    $usuario = User::factory()->create([
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    $response = $this
        ->actingAs($usuario)
        ->post(route('logout'));

    $response->assertRedirect(route('login'));

    $this->assertGuest();
});
