<?php
namespace App\Services;

class OpcionesFiltros
{
    public static function valores($consulta, string $columna): array
    {
        return $consulta->reorder()->whereNotNull($columna)->where($columna, '<>', '')
            ->distinct()->orderBy($columna)->pluck($columna)
            ->mapWithKeys(fn($v) => [(string) $v => (string) $v])->all();
    }

    public static function ids($consulta, string $columna): array
    {
        return $consulta->reorder()->whereNotNull($columna)->distinct()->pluck($columna)->all();
    }
}
