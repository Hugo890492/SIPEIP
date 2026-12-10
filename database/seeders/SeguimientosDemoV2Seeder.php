<?php

namespace Database\Seeders;

use App\Models\Obra;
use App\Models\Seguimiento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SeguimientosDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        $creados = 0;
        DB::transaction(function () use (&$creados) {
            foreach (DatosTrazablesV2::entidades() as $sector => $datos) {
                $entidad = DatosTrazablesV2::entidad($sector);
                $plan = DatosTrazablesV2::plan($sector);
                $ids = [];
                $codigos = [];
                foreach ($datos['proyectos'] as $i => $proyecto) {
                    $p = DatosTrazablesV2::proyecto($sector, $i + 1);
                    DatosTrazablesV2::verificarProyecto($p, $entidad, $plan);
                    $ids[] = $p->id;
                    $codigos[] = $p->codigo;
                }
                $obras = Obra::whereIn('proyecto_id', $ids)->where('codigo', 'like', 'OBR-V2-'.$sector.'-%')->get();
                $presupuesto = (float) $obras->sum('presupuesto');
                if ($presupuesto <= 0 || $obras->count() !== 4) {
                    throw new RuntimeException('Faltan las cuatro obras DEMO del sector '.$sector.'. Cargue primero SipeipDatosTrazablesSeeder.');
                }
                $fisico = $obras->sum(fn ($o) => (float) $o->presupuesto * (float) $o->porcentaje_avance) / $presupuesto;
                $financiero = 100 * (float) $obras->sum('monto_ejecutado') / $presupuesto;
                $base = $entidad->created_at->copy()->startOfDay();
                foreach ([[-30, 0.35, 'Bajo', 'En seguimiento', 'Baja'], [-15, 0.70, 'Medio', 'En seguimiento', 'Media'], [0, 1.0, 'Alto', 'Con retraso', 'Alta']] as [$dias, $factor, $riesgo, $estado, $alerta]) {
                    $fecha = $base->copy()->addDays($dias);
                    // No modificar ni duplicar un reporte existente para el mismo plan y fecha.
                    $registro = Seguimiento::firstOrCreate([
                        'plan_institucional_id' => $plan->id,
                        'fecha_reporte' => $fecha->toDateString(),
                    ], [
                        'avance_fisico' => round(max(0, min(100, $fisico * $factor)), 2),
                        'avance_financiero' => round(max(0, min(100, $financiero * $factor)), 2),
                        'riesgo' => $riesgo, 'estado' => $estado, 'nivel_alerta' => $alerta,
                        'periodo_evaluado' => 'Corte DEMO '.$fecha->format('d/m/Y'),
                        'resultado_obtenido' => 'Escenario de prueba de '.$datos['sector'].'; proyectos '.implode(', ', $codigos).'.',
                        'analisis_tecnico' => 'Ejemplo ilustrativo basado en las cuatro obras DEMO: promedio físico ponderado por presupuesto de obras y ejecución financiera sobre presupuesto de obras. Cortes anteriores simulados, no históricos reales ni consolidación oficial del plan.',
                        'causa_desviacion' => $riesgo === 'Alto' ? 'Retraso simulado en suministros.' : null,
                        'accion_correctiva' => $riesgo === 'Alto' ? 'Revisar cronograma y abastecimiento de obras (DEMO).' : null,
                        'fecha_compromiso' => $riesgo === 'Alto' ? $base->copy()->addDays(30)->toDateString() : null,
                        'responsable' => $plan->responsable ?: 'Dirección de Planificación (DEMO)',
                        'cargo_responsable' => $plan->cargo_responsable,
                        'correo_responsable' => $plan->correo_responsable,
                        'observaciones' => 'Registro ficticio para probar filtros y trazabilidad. No representa un reporte institucional oficial.',
                    ]);
                    $creados += (int) $registro->wasRecentlyCreated;
                }
            }
        });
        $this->command?->info('Seguimientos DEMO nuevos: '.$creados.' de hasta 15. Registros existentes conservados.');
    }
}
