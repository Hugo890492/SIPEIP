<?php

namespace Database\Seeders;

use App\Models\ObjetivoEstrategico;
use Illuminate\Database\Seeder;

class ObjetivosDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        foreach (DatosTrazablesV2::entidades() as $sector => $d) {
            $plan = DatosTrazablesV2::plan($sector);
            foreach (DatosTrazablesV2::objetivos($d) as $i => $fila) {
                [$pnd,$ods] = DatosTrazablesV2::referencias($fila);
                $oei = ObjetivoEstrategico::firstOrCreate([
                    'plan_institucional_id'=>$plan->id,'codigo'=>sprintf('OEI-%02d',$i+1),
                ], ['nombre'=>$fila[0], 'activo'=>true]);
                $oei->pnd()->syncWithoutDetaching([$pnd]);
                $oei->ods()->syncWithoutDetaching([$ods]);
            }
        }
    }
}
