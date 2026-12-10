<?php

use App\Models\Rol;
use App\Models\User;

beforeEach(function () {
    $usuario = User::factory()->create([
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    $this->actingAs($usuario);
});

test('un usuario autenticado puede consultar la gestión de roles', function () {
    Rol::create([
        'nombre' => 'Administrador',
        'descripcion' => 'Acceso general',
        'permisos' => ['*'],
        'estado' => true,
    ]);

    $this->get(route('roles.index'))
        ->assertOk()
        ->assertViewIs('roles.index')
        ->assertViewHas('roles');
});

test('se puede registrar y actualizar un rol', function () {
    $this->post(route('roles.store'), [
        'nombre' => 'Planificador institucional',
        'descripcion' => 'Gestiona planes institucionales',
        'estado' => 1,
    ])
        ->assertRedirect(route('roles.index'))
        ->assertSessionHas('success');

    $rol = Rol::where('nombre', 'Planificador institucional')->firstOrFail();

    $this->put(route('roles.update', $rol), [
        'nombre' => 'Planificador actualizado',
        'descripcion' => 'Gestiona planes y seguimiento',
        'estado' => 1,
    ])
        ->assertRedirect(route('roles.index'))
        ->assertSessionHas('success');

    $rol->refresh();

    expect($rol->nombre)->toBe('Planificador actualizado')
        ->and($rol->descripcion)->toBe('Gestiona planes y seguimiento')
        ->and($rol->estado)->toBeTrue();
});
