<?php

namespace Database\Seeders;

use App\Models\Pai;
use Illuminate\Database\Seeder;

class PaiDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        foreach (DatosTrazablesV2::entidades() as $sector => $d) {
            $e = DatosTrazablesV2::entidad($sector);
            $plan = DatosTrazablesV2::plan($sector);
            $year = $e->created_at->year;
            $pai = Pai::firstOrCreate(['entidad_publica_id'=>$e->id, 'anio'=>$year], [
                'nombre'=>'PAI '.$year.' - '.$d['sector'].' (DEMO V2)',
            ]);
            foreach ($d['proyectos'] as $i => $fila) {
                $p = DatosTrazablesV2::proyecto($sector,$i+1);
                DatosTrazablesV2::verificarProyecto($p,$e,$plan);
                // No sobrescribir montos ya ajustados por el usuario.
                if (!$pai->proyectos()->where('proyectos.id',$p->id)->exists()) {
                    $pai->proyectos()->attach($p->id,['monto'=>round((float)$p->presupuesto*0.60,2)]);
                }
            }
        }
    }
}
