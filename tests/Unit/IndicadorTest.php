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

test('clasifica correctamente un indicador cumplido', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 100,
    ]);

    expect($indicador->estadoCumplimiento())
        ->toBe('Cumplido');
});

test('clasifica correctamente un indicador critico', function () {
    $indicador = new Indicador([
        'meta' => 100,
        'valor_actual' => 40,
    ]);

    expect($indicador->estadoCumplimiento())
        ->toBe('Crítico');
});
