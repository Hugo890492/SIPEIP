<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SipeipDatosTrazablesSeeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        DB::transaction(function () {
            $this->call([
                EntidadesDemoV2Seeder::class,
                PlanesDemoV2Seeder::class,
                ObjetivosDemoV2Seeder::class,
                ProyectosDemoV2Seeder::class,
                ObrasDemoV2Seeder::class,
                PaiDemoV2Seeder::class,
                ActividadesPoaDemoV2Seeder::class,
            ]);
        });
        $this->command?->info('Carga DEMO V2 completada. No se eliminó ningún registro.');
    }
}
