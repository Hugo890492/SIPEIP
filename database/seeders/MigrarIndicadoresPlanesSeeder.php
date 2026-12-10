<?php

namespace Database\Seeders;

use App\Models\Indicador;
use Illuminate\Database\Seeder;

class MigrarIndicadoresPlanesSeeder extends Seeder
{
    public function run(): void
    {
        Indicador::query()
            ->whereNotNull('plan_institucional_id')
            ->each(function (Indicador $indicador) {
                $indicador->planes()->syncWithoutDetaching([
                    $indicador->planes_institucional_id,
                ]);
            });
    }
}
