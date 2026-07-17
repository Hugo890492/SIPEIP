<?php

use App\Models\Indicador;

test('calcula correctamente el porcentaje de cumplimiento', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 75,
    ]);

    expect($indicador->porcentajeCumplimiento())
        ->toBe(75.0);
});

test('devuelve cero cuando la meta es cero', function () {
    $indicador = new Indicador([
        'meta' => 0,
        'valor_actual' => 50,
    ]);

    expect($indicador->porcentajeCumplimiento())
        ->toBe(0.0);
});

test('devuelve cero cuando la meta es negativa', function () {
    $indicador = new Indicador([
        'meta' => -10,
        'valor_actual' => 50,
    ]);

    expect($indicador->porcentajeCumplimiento())
        ->toBe(0.0);
});

test('clasifica un indicador como cumplido', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 100,
    ]);

    expect($indicador->estadoCumplimiento())
        ->toBe('Cumplido');
});

test('clasifica un indicador como en progreso', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 90,
    ]);

    expect($indicador->estadoCumplimiento())
        ->toBe('En progreso');
});

test('clasifica un indicador como en seguimiento', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 70,
    ]);

    expect($indicador->estadoCumplimiento())
        ->toBe('En seguimiento');
});

test('clasifica un indicador como crítico', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 40,
    ]);

    expect($indicador->estadoCumplimiento())
        ->toBe('Crítico');
});

test('asigna el color correcto a un indicador cumplido', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 100,
    ]);

    expect($indicador->colorCumplimiento())
        ->toBe('success');
});

test('asigna el color correcto a un indicador crítico', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 20,
    ]);

    expect($indicador->colorCumplimiento())
        ->toBe('danger');
});
