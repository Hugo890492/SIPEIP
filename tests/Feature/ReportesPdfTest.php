<?php

use App\Models\EntidadPublica;
use App\Models\Indicador;
use App\Models\PlanInstitucional;
use App\Models\User;

beforeEach(function () {
    $usuario = User::factory()->create([
        'estado' => true,
        'estado_cuenta' => 'Activo',
    ]);

    $this->actingAs($usuario);
});

test('un usuario autenticado puede consultar el módulo de reportes', function () {
    $this->get(route('reportes.index'))
        ->assertOk()
        ->assertViewIs('reportes.index')
        ->assertViewHasAll([
            'totalEntidades',
            'totalPlanes',
            'totalIndicadores',
            'totalSeguimientos',
            'totalAuditorias',
        ]);
});

test('se puede generar el reporte pdf de indicadores', function () {
    $entidad = EntidadPublica::create([
        'nombre' => 'Entidad para indicador',
        'estado' => true,
    ]);

    $plan = PlanInstitucional::create([
        'entidad_publica_id' => $entidad->id,
        'nombre' => 'Plan asociado al indicador',
        'periodo' => '2026-2030',
        'estado' => 'Aprobado',
    ]);

    $indicador = Indicador::forceCreate([
        'plan_institucional_id' => $plan->id,
        'codigo' => 'IND-001',
        'nombre' => 'Indicador funcional',
        'tipo_indicador' => 'Gestión',
        'linea_base' => 10,
        'meta' => 100,
        'valor_actual' => 50,
        'unidad_medida' => 'Porcentaje',
        'periodicidad' => 'Mensual',
        'responsable' => 'Unidad técnica',
        'estado' => true,
    ]);

    $indicador->planes()->attach($plan->id);

    $response = $this->get(route('reportes.indicadores.pdf'));

    $response->assertOk();

    expect($response->headers->get('content-type'))
        ->toContain('application/pdf')
        ->and($response->headers->get('content-disposition'))
        ->toContain('reporte_indicadores_estrategicos.pdf');
});
