<?php

namespace Database\Seeders;

use App\Models\PlanInstitucional;
use Illuminate\Database\Seeder;

class PlanesDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        foreach (DatosTrazablesV2::entidades() as $sector => $d) {
            $e = DatosTrazablesV2::entidad($sector);
            $year = $e->created_at->year;
            $plan = PlanInstitucional::firstOrCreate([
                'entidad_publica_id'=>$e->id, 'nombre'=>$d['plan'].' (DEMO V2)',
            ], [
                'periodo'=>($year-1).'-'.($year+3), 'descripcion'=>$d['meta'], 'estado'=>'Aprobado',
                'politica_publica'=>'Fortalecimiento de servicios públicos (escenario ficticio)',
                'meta_nacional'=>$d['meta'], 'responsable'=>'Dirección de Planificación (DEMO)',
                'cargo_responsable'=>'Responsable de Planificación Institucional',
                'correo_responsable'=>'planificacion.'.strtolower($sector).'@sipeip.example.test',
                'unidad_administrativa'=>$d['ua'], 'observaciones'=>'Datos de demostración; no corresponden a un plan oficial.',
            ]);
            foreach (DatosTrazablesV2::objetivos($d) as $fila) {
                [$pnd,$ods] = DatosTrazablesV2::referencias($fila);
                $plan->objetivosPnd()->syncWithoutDetaching([$pnd]);
                $plan->objetivosOds()->syncWithoutDetaching([$ods]);
            }
        }
    }
}
