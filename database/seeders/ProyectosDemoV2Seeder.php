<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProyectosDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        foreach (DatosTrazablesV2::entidades() as $sector => $d) {
            $e = DatosTrazablesV2::entidad($sector);
            $plan = DatosTrazablesV2::plan($sector);
            $base = $e->created_at->copy()->startOfDay();
            foreach ($d['proyectos'] as $i => [$nombre,$presupuesto,$beneficiarios,$ubicacion,$obras,$actividades]) {
                $p = Proyecto::firstOrCreate(['codigo'=>DatosTrazablesV2::codigoProyecto($sector,$i+1)], [
                    'nombre'=>$nombre.' (DEMO)', 'descripcion'=>'Proyecto ficticio de '.$d['sector'].'. '.$d['meta'],
                    'entidad_publica_id'=>$e->id, 'plan_institucional_id'=>$plan->id,
                    'responsable'=>'Planificador DEMO '.$sector, 'beneficiarios'=>$beneficiarios,
                    'actividades'=>implode('; ',$actividades), 'presupuesto'=>$presupuesto,
                    'fecha_inicio'=>$base->copy()->subDays(45)->toDateString(),
                    'fecha_fin'=>$base->copy()->addDays(180)->toDateString(), 'estado'=>'En ejecución',
                ]);
                DatosTrazablesV2::verificarProyecto($p,$e,$plan);
                $oei = DatosTrazablesV2::objetivo($sector,$i+1);
                if (!$oei->activo) throw new RuntimeException('OEI inactivo: '.$sector.' / '.$oei->codigo);
                $p->objetivos()->syncWithoutDetaching([$oei->id]);
                // OEI-03 pertenece al mismo plan, pero no se vincula a estos proyectos.
            }
        }
    }
}
