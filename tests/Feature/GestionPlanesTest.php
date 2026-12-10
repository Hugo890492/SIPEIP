<?php

use App\Models\EntidadPublica;
use App\Models\PlanInstitucional;
use App\Models\User;

function autenticarUsuarioParaPlanes(): User
{
    $usuario = User::factory()->create([
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    test()->actingAs($usuario);

    return $usuario;
}

function crearEntidadParaPlanes(): EntidadPublica
{
    return EntidadPublica::create([
        'codigo_institucional' => 'ENT-TEST',
        'nombre' => 'Entidad Pública de Pruebas',
        'ruc' => '1799999999001',
        'tipo_entidad' => 'Ministerio',
        'nivel_gobierno' => 'Central',
        'sector' => 'Planificación',
        'estado' => true,
    ]);
}

test('un usuario autenticado puede consultar los planes institucionales', function () {
    autenticarUsuarioParaPlanes();

    $this->get(route('planes.index'))
        ->assertOk()
        ->assertViewIs('planes.index')
        ->assertViewHas('planes');
});

test('un usuario autenticado puede abrir el formulario de creación de planes', function () {
    autenticarUsuarioParaPlanes();

    $this->get(route('planes.create'))
        ->assertOk()
        ->assertViewIs('planes.create')
        ->assertViewHasAll(['entidades', 'objetivosPnd', 'objetivosOds']);
});

test('se puede registrar un plan institucional válido', function () {
    autenticarUsuarioParaPlanes();
    $entidad = crearEntidadParaPlanes();

    $this->post(route('planes.store'), [
        'entidad_publica_id' => $entidad->id,
        'nombre' => 'Plan Estratégico Institucional 2026',
        'periodo' => '2026-2030',
        'descripcion' => 'Plan creado durante una prueba funcional.',
        'estado' => 'Borrador',
        'politica_publica' => 'Fortalecimiento institucional',
        'meta_nacional' => 'Mejorar la gestión pública',
        'responsable' => 'Responsable de planificación',
        'cargo_responsable' => 'Director',
        'correo_responsable' => 'responsable@sipeip.test',
        'unidad_administrativa' => 'Dirección de Planificación',
        'observaciones' => 'Registro de prueba',
        'objetivos_pnd' => [],
        'objetivos_ods' => [],
    ])
        ->assertRedirect(route('planes.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('planes_institucionales', [
        'entidad_publica_id' => $entidad->id,
        'nombre' => 'Plan Estratégico Institucional 2026',
        'periodo' => '2026-2030',
        'estado' => 'Borrador',
    ]);
});

test('no se puede registrar un plan sin los campos obligatorios', function () {
    autenticarUsuarioParaPlanes();

    $this->from(route('planes.create'))
        ->post(route('planes.store'), [])
        ->assertRedirect(route('planes.create'))
        ->assertSessionHasErrors([
            'entidad_publica_id',
            'nombre',
            'periodo',
            'estado',
        ]);

    expect(PlanInstitucional::count())->toBe(0);
});
