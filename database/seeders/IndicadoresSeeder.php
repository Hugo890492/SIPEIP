<?php

namespace Database\Seeders;

use App\Models\Indicador;
use App\Models\ObjetivoOds;
use App\Models\ObjetivoPnd;
use App\Models\PlanInstitucional;
use Illuminate\Database\Seeder;

class IndicadoresSeeder extends Seeder
{
    public function run(): void
    {
        $indicadores = [
            [
                'codigo' => 'IND-EDU-001',
                'nombre' => 'Tasa de permanencia escolar',
                'tipo_indicador' => 'Impacto',
                'linea_base' => 80,
                'meta' => 95,
                'valor_actual' => 88,
                'unidad_medida' => '%',
                'periodicidad' => 'Anual',
                'responsable' => 'Dirección de Planificación Educativa',
                'estado' => true,

                'planes' => [
                    'Plan Estratégico Institucional de Educación',
                ],

                'pnd' => [
                    'PND-03',
                ],

                'ods' => [
                    'ODS-04',
                    'ODS-10',
                ],
            ],

            [
                'codigo' => 'IND-SAL-001',
                'nombre' => 'Cobertura de atención primaria de salud',
                'tipo_indicador' => 'Resultado',
                'linea_base' => 70,
                'meta' => 90,
                'valor_actual' => 82,
                'unidad_medida' => '%',
                'periodicidad' => 'Semestral',
                'responsable' => 'Coordinación Nacional de Salud',
                'estado' => true,

                'planes' => [
                    'Plan Estratégico Institucional de Salud Pública',
                ],

                'pnd' => [
                    'PND-03',
                ],

                'ods' => [
                    'ODS-03',
                ],
            ],

            [
                'codigo' => 'IND-FIN-001',
                'nombre' => 'Ejecución presupuestaria institucional',
                'tipo_indicador' => 'Gestión',
                'linea_base' => 65,
                'meta' => 95,
                'valor_actual' => 72,
                'unidad_medida' => '%',
                'periodicidad' => 'Trimestral',
                'responsable' => 'Dirección Financiera',
                'estado' => true,

                'planes' => [
                    'Plan de Fortalecimiento de Finanzas Públicas',
                    'Plan Nacional de Planificación Estratégica',
                ],

                'pnd' => [
                    'PND-08',
                    'PND-09',
                ],

                'ods' => [
                    'ODS-16',
                    'ODS-17',
                ],
            ],

            [
                'codigo' => 'IND-TRA-001',
                'nombre' => 'Kilómetros de infraestructura vial intervenida',
                'tipo_indicador' => 'Resultado',
                'linea_base' => 120,
                'meta' => 300,
                'valor_actual' => 210,
                'unidad_medida' => 'km',
                'periodicidad' => 'Trimestral',
                'responsable' => 'Subsecretaría de Infraestructura',
                'estado' => true,

                'planes' => [
                    'Plan Nacional de Infraestructura y Movilidad',
                ],

                'pnd' => [
                    'PND-05',
                ],

                'ods' => [
                    'ODS-09',
                    'ODS-11',
                ],
            ],

            [
                'codigo' => 'IND-AMB-001',
                'nombre' => 'Áreas protegidas con acciones de conservación',
                'tipo_indicador' => 'Impacto',
                'linea_base' => 45,
                'meta' => 80,
                'valor_actual' => 55,
                'unidad_medida' => '%',
                'periodicidad' => 'Anual',
                'responsable' => 'Dirección de Gestión Ambiental',
                'estado' => true,

                'planes' => [
                    'Plan de Gestión Ambiental Sostenible',
                ],

                'pnd' => [
                    'PND-06',
                    'PND-07',
                ],

                'ods' => [
                    'ODS-13',
                    'ODS-15',
                ],
            ],

            [
                'codigo' => 'IND-SOC-001',
                'nombre' => 'Cobertura de programas de protección social',
                'tipo_indicador' => 'Impacto',
                'linea_base' => 60,
                'meta' => 90,
                'valor_actual' => 84,
                'unidad_medida' => '%',
                'periodicidad' => 'Semestral',
                'responsable' => 'Coordinación de Inclusión Social',
                'estado' => true,

                'planes' => [
                    'Plan Nacional de Inclusión Social',
                ],

                'pnd' => [
                    'PND-02',
                ],

                'ods' => [
                    'ODS-01',
                    'ODS-10',
                ],
            ],

            [
                'codigo' => 'IND-AGR-001',
                'nombre' => 'Productividad agrícola sostenible incrementada',
                'tipo_indicador' => 'Resultado',
                'linea_base' => 50,
                'meta' => 85,
                'valor_actual' => 61,
                'unidad_medida' => '%',
                'periodicidad' => 'Anual',
                'responsable' => 'Dirección Agroproductiva',
                'estado' => true,

                'planes' => [
                    'Plan de Desarrollo Agroproductivo',
                ],

                'pnd' => [
                    'PND-04',
                    'PND-06',
                ],

                'ods' => [
                    'ODS-02',
                    'ODS-08',
                    'ODS-12',
                ],
            ],

            [
                'codigo' => 'IND-TIC-001',
                'nombre' => 'Servicios públicos digitalizados',
                'tipo_indicador' => 'Gestión',
                'linea_base' => 35,
                'meta' => 80,
                'valor_actual' => 68,
                'unidad_medida' => '%',
                'periodicidad' => 'Trimestral',
                'responsable' => 'Subsecretaría de Gobierno Digital',
                'estado' => true,

                'planes' => [
                    'Plan Ecuador Digital',
                    'Plan Nacional de Conectividad',
                ],

                'pnd' => [
                    'PND-05',
                    'PND-08',
                ],

                'ods' => [
                    'ODS-09',
                    'ODS-16',
                ],
            ],

            [
                'codigo' => 'IND-PLAN-001',
                'nombre' => 'Proyectos de inversión pública evaluados',
                'tipo_indicador' => 'Estratégico',
                'linea_base' => 55,
                'meta' => 100,
                'valor_actual' => 76,
                'unidad_medida' => '%',
                'periodicidad' => 'Trimestral',
                'responsable' => 'Dirección de Inversión Pública',
                'estado' => true,

                'planes' => [
                    'Plan Nacional de Planificación Estratégica',
                    'Plan de Fortalecimiento de Finanzas Públicas',
                ],

                'pnd' => [
                    'PND-08',
                    'PND-09',
                ],

                'ods' => [
                    'ODS-16',
                    'ODS-17',
                ],
            ],

            [
                'codigo' => 'IND-TRIB-001',
                'nombre' => 'Trámites tributarios digitalizados',
                'tipo_indicador' => 'Gestión',
                'linea_base' => 70,
                'meta' => 100,
                'valor_actual' => 95,
                'unidad_medida' => '%',
                'periodicidad' => 'Semestral',
                'responsable' => 'Dirección de Modernización Tributaria',
                'estado' => true,

                'planes' => [
                    'Plan de Modernización Tributaria',
                    'Plan Ecuador Digital',
                ],

                'pnd' => [
                    'PND-08',
                    'PND-09',
                ],

                'ods' => [
                    'ODS-09',
                    'ODS-16',
                ],
            ],
        ];

        foreach ($indicadores as $item) {
            $indicador = Indicador::updateOrCreate(
                [
                    'codigo' => $item['codigo'],
                ],
                [
                    'nombre' => $item['nombre'],
                    'tipo_indicador' => $item['tipo_indicador'],
                    'linea_base' => $item['linea_base'],
                    'meta' => $item['meta'],
                    'valor_actual' => $item['valor_actual'],
                    'unidad_medida' => $item['unidad_medida'],
                    'periodicidad' => $item['periodicidad'],
                    'responsable' => $item['responsable'],
                    'estado' => $item['estado'],
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Relacionar planes existentes
            |--------------------------------------------------------------------------
            */

            $planesIds = PlanInstitucional::whereIn(
                'nombre',
                $item['planes']
            )->pluck('id')->toArray();

            $indicador->planes()->sync($planesIds);

            /*
            |--------------------------------------------------------------------------
            | Relacionar objetivos PND
            |--------------------------------------------------------------------------
            */

            $pndIds = ObjetivoPnd::whereIn(
                'codigo',
                $item['pnd']
            )->pluck('id')->toArray();

            $indicador->objetivosPnd()->sync($pndIds);

            /*
            |--------------------------------------------------------------------------
            | Relacionar objetivos ODS
            |--------------------------------------------------------------------------
            */

            $odsIds = ObjetivoOds::whereIn(
                'codigo',
                $item['ods']
            )->pluck('id')->toArray();

            $indicador->objetivosOds()->sync($odsIds);
        }
    }
}
