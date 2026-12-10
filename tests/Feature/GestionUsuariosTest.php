<?php

use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function crearUsuarioAutenticadoParaGestion(): User
{
    $rol = Rol::create([
        'nombre' => 'Administrador',
        'descripcion' => 'Rol para pruebas funcionales',
        'estado' => true,
        'permisos' => ['*'],
    ]);

    $usuario = User::factory()->create([
        'rol_id' => $rol->id,
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    test()->actingAs($usuario);

    return $usuario;
}

test('un visitante es redirigido al iniciar la gestión de usuarios', function () {
    $this->get(route('usuarios.index'))
        ->assertRedirect(route('login'));
});

test('un usuario autenticado puede consultar el listado de usuarios', function () {
    crearUsuarioAutenticadoParaGestion();

    $this->get(route('usuarios.index'))
        ->assertOk()
        ->assertViewIs('usuarios.index')
        ->assertViewHasAll([
            'usuarios',
            'totalUsuarios',
            'usuariosActivos',
            'usuariosInactivos',
            'usuariosBloqueados',
            'roles',
            'entidades',
        ]);
});

test('se puede registrar un usuario activo', function () {
    crearUsuarioAutenticadoParaGestion();

    $rolNuevo = Rol::create([
        'nombre' => 'Planificador',
        'descripcion' => 'Rol del nuevo usuario',
        'estado' => true,
    ]);

    $this->post(route('usuarios.store'), [
        'name' => 'Usuario Funcional',
        'email' => 'funcional@sipeip.test',
        'password' => 'Password123*',
        'password_confirmation' => 'Password123*',
        'rol_id' => $rolNuevo->id,
        'entidad_publica_id' => null,
        'estado_cuenta' => 'Activo',
    ])
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHas('success');

    $usuario = User::where('email', 'funcional@sipeip.test')->firstOrFail();

    expect($usuario->name)->toBe('Usuario Funcional')
        ->and($usuario->estado)->toBeTrue()
        ->and($usuario->estado_cuenta)->toBe('Activo')
        ->and(Hash::check('Password123*', $usuario->password))->toBeTrue();
});

test('no se puede registrar un usuario con correo duplicado', function () {
    crearUsuarioAutenticadoParaGestion();

    $rol = Rol::create([
        'nombre' => 'Revisor',
        'descripcion' => null,
        'estado' => true,
    ]);

    User::factory()->create([
        'email' => 'duplicado@sipeip.test',
        'rol_id' => $rol->id,
    ]);

    $this->from(route('usuarios.create'))
        ->post(route('usuarios.store'), [
            'name' => 'Usuario duplicado',
            'email' => 'duplicado@sipeip.test',
            'password' => 'Password123*',
            'password_confirmation' => 'Password123*',
            'rol_id' => $rol->id,
            'entidad_publica_id' => null,
            'estado_cuenta' => 'Activo',
        ])
        ->assertRedirect(route('usuarios.create'))
        ->assertSessionHasErrors('email');
});

test('se puede actualizar la información de un usuario', function () {
    crearUsuarioAutenticadoParaGestion();

    $rol = Rol::create([
        'nombre' => 'Auditor',
        'descripcion' => null,
        'estado' => true,
    ]);

    $usuario = User::factory()->create([
        'name' => 'Nombre anterior',
        'email' => 'anterior@sipeip.test',
        'rol_id' => $rol->id,
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    $this->put(route('usuarios.update', $usuario), [
        'name' => 'Nombre actualizado',
        'email' => 'actualizado@sipeip.test',
        'rol_id' => $rol->id,
        'entidad_publica_id' => null,
        'estado_cuenta' => 'Inactivo',
        'password' => '',
        'password_confirmation' => '',
    ])
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHas('success');

    $usuario->refresh();

    expect($usuario->name)->toBe('Nombre actualizado')
        ->and($usuario->email)->toBe('actualizado@sipeip.test')
        ->and($usuario->estado)->toBeFalse()
        ->and($usuario->estado_cuenta)->toBe('Inactivo');
});

test('se puede bloquear y desbloquear a otro usuario', function () {
    crearUsuarioAutenticadoParaGestion();

    $usuario = User::factory()->create([
        'estado' => true,
        'estado_cuenta' => 'Activo',
        'intentos_fallidos' => 3,
    ]);

    $this->from(route('usuarios.index'))
        ->patch(route('usuarios.bloquear', $usuario))
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHas('success');

    $usuario->refresh();

    expect($usuario->estado)->toBeFalse()
        ->and($usuario->estado_cuenta)->toBe('Bloqueado')
        ->and($usuario->bloqueado_hasta)->not->toBeNull();

    $this->from(route('usuarios.index'))
        ->patch(route('usuarios.desbloquear', $usuario))
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHas('success');

    $usuario->refresh();

    expect($usuario->estado)->toBeTrue()
        ->and($usuario->estado_cuenta)->toBe('Activo')
        ->and($usuario->bloqueado_hasta)->toBeNull()
        ->and($usuario->intentos_fallidos)->toBe(0);
});
