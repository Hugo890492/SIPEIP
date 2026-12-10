<?php

namespace Database\Seeders;

use App\Models\Obra;
use Illuminate\Database\Seeder;
use RuntimeException;

class ObrasDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        foreach (DatosTrazablesV2::entidades() as $sector => $d) {
            $e = DatosTrazablesV2::entidad($sector);
            $plan = DatosTrazablesV2::plan($sector);
            foreach ($d['proyectos'] as $i => [$nombre,$presupuesto,$beneficiarios,$ubicacion,$obras,$actividades]) {
                $p = DatosTrazablesV2::proyecto($sector,$i+1);
                DatosTrazablesV2::verificarProyecto($p,$e,$plan);
                foreach ($obras as $j => $obra) {
                    $monto = round((float)$p->presupuesto * ($j===0 ? 0.45 : 0.35),2);
                    $avance = $j===0 ? 35 + 5*$i : 0;
                    $w = Obra::firstOrCreate(['codigo'=>sprintf('OBR-V2-%s-%02d-%02d',$sector,$i+1,$j+1)], [
                        'proyecto_id'=>$p->id,'nombre'=>$obra.' (DEMO)','ubicacion'=>$ubicacion,
                        'descripcion'=>'Componente físico del proyecto '.$p->codigo,
                        'presupuesto'=>$monto,'monto_ejecutado'=>round($monto*$avance/100*0.9,2),
                        'porcentaje_avance'=>$avance, 'fecha_inicio'=>$p->fecha_inicio->toDateString(),
                        'fecha_fin'=>$p->fecha_fin->toDateString(), 'estado'=>$avance>0?'En ejecución':'Programada',
                        'observaciones'=>'Avances y valores referenciales, únicamente para demostración.',
                    ]);
                    if ((int)$w->proyecto_id !== (int)$p->id) throw new RuntimeException('Conflicto en '.$w->codigo);
                }
            }
        }
    }
}
