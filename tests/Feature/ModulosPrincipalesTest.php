<?php

test('las rutas del sistema existen', function () {

    expect(route('dashboard'))->toBeString();

    expect(route('usuarios.index'))->toBeString();

    expect(route('roles.index'))->toBeString();

    expect(route('entidades.index'))->toBeString();

    expect(route('planes.index'))->toBeString();

    expect(route('indicadores.index'))->toBeString();

    expect(route('seguimientos.index'))->toBeString();

    expect(route('auditoria.index'))->toBeString();

    expect(route('reportes.index'))->toBeString();

});
