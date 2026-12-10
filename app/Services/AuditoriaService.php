<?php

namespace App\Services;

use App\Models\Auditoria;

class AuditoriaService
{
    public static function registrar(
        string $accion,
        string $modulo,
        string $descripcion
    ): void {
        Auditoria::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'modulo' => $modulo,
            'descripcion' => $descripcion,
            'ip' => request()->ip(),
        ]);
    }
}
