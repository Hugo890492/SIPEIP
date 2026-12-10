<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seguimiento;
use App\Models\PlanInstitucional;

class SeguimientosSeeder extends Seeder
{
    public function run(): void
    {
        $seguimientos = [
            [
                'plan' => 'Plan Estratégico Institucional de Educación',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 72,
                'avance_financiero' => 68,
                'riesgo' => 'Medio',
                'estado' => 'En ejecución',
                'observaciones' => 'Avance adecuado, aunque existen retrasos en zonas rurales.',
            ],
            [
                'plan' => 'Plan Estratégico Institucional de Salud Pública',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 81,
                'avance_financiero' => 76,
                'riesgo' => 'Bajo',
                'estado' => 'En ejecución',
                'observaciones' => 'Cobertura de atención primaria en crecimiento.',
            ],
            [
                'plan' => 'Plan de Fortalecimiento de Finanzas Públicas',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 60,
                'avance_financiero' => 55,
                'riesgo' => 'Medio',
                'estado' => 'En revisión',
                'observaciones' => 'Se requiere fortalecer ejecución presupuestaria.',
            ],
            [
                'plan' => 'Plan Nacional de Infraestructura y Movilidad',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 70,
                'avance_financiero' => 63,
                'riesgo' => 'Medio',
                'estado' => 'En ejecución',
                'observaciones' => 'Proyectos viales con avance parcial.',
            ],
            [
                'plan' => 'Plan de Gestión Ambiental Sostenible',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 48,
                'avance_financiero' => 42,
                'riesgo' => 'Alto',
                'estado' => 'Retrasado',
                'observaciones' => 'Bajo avance por retrasos en contratación.',
            ],
            [
                'plan' => 'Plan Nacional de Inclusión Social',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 88,
                'avance_financiero' => 84,
                'riesgo' => 'Bajo',
                'estado' => 'En ejecución',
                'observaciones' => 'Programas sociales ejecutándose conforme a cronograma.',
            ],
            [
                'plan' => 'Plan Ecuador Digital',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 76,
                'avance_financiero' => 70,
                'riesgo' => 'Bajo',
                'estado' => 'En ejecución',
                'observaciones' => 'Digitalización institucional en avance.',
            ],
            [
                'plan' => 'Plan Nacional de Planificación Estratégica',
                'fecha_reporte' => '2026-07-01',
                'avance_fisico' => 67,
                'avance_financiero' => 62,
                'riesgo' => 'Medio',
                'estado' => 'En ejecución',
                'observaciones' => 'Seguimiento de inversión pública en proceso.',
            ],
        ];

        foreach ($seguimientos as $item) {
            $plan = PlanInstitucional::where('nombre', $item['plan'])->first();

            if ($plan) {
                Seguimiento::updateOrCreate(
                    [
                        'plan_institucional_id' => $plan->id,
                        'fecha_reporte' => $item['fecha_reporte'],
                    ],
                    [
                        'avance_fisico' => $item['avance_fisico'],
                        'avance_financiero' => $item['avance_financiero'],
                        'riesgo' => $item['riesgo'],
                        'estado' => $item['estado'],
                        'observaciones' => $item['observaciones'],
                    ]
                );
            }
        }
    }
}
