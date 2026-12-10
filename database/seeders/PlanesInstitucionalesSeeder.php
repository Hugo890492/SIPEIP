<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlanInstitucional;
use App\Models\EntidadPublica;

class PlanesInstitucionalesSeeder extends Seeder
{
    public function run(): void
    {
        $planes = [
            [
                'codigo_entidad' => 'MINEDUC-001',
                'nombre' => 'Plan Estratégico Institucional de Educación',
                'periodo' => '2025-2029',
                'descripcion' => 'Fortalecer la calidad, acceso y permanencia educativa en el sistema nacional.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'MSP-001',
                'nombre' => 'Plan Estratégico Institucional de Salud Pública',
                'periodo' => '2025-2029',
                'descripcion' => 'Incrementar la cobertura y calidad de los servicios sanitarios.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'MEF-001',
                'nombre' => 'Plan de Fortalecimiento de Finanzas Públicas',
                'periodo' => '2025-2029',
                'descripcion' => 'Mejorar la sostenibilidad fiscal y la eficiencia presupuestaria.',
                'estado' => 'En revisión',
            ],
            [
                'codigo_entidad' => 'MTOP-001',
                'nombre' => 'Plan Nacional de Infraestructura y Movilidad',
                'periodo' => '2025-2029',
                'descripcion' => 'Fortalecer la infraestructura vial, logística y conectividad nacional.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'MAATE-001',
                'nombre' => 'Plan de Gestión Ambiental Sostenible',
                'periodo' => '2025-2029',
                'descripcion' => 'Promover la conservación ambiental, gestión del agua y transición ecológica.',
                'estado' => 'Borrador',
            ],
            [
                'codigo_entidad' => 'MIES-001',
                'nombre' => 'Plan Nacional de Inclusión Social',
                'periodo' => '2025-2029',
                'descripcion' => 'Reducir brechas sociales y fortalecer la protección social.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'MAG-001',
                'nombre' => 'Plan de Desarrollo Agroproductivo',
                'periodo' => '2025-2029',
                'descripcion' => 'Incrementar la productividad agrícola sostenible y la seguridad alimentaria.',
                'estado' => 'En revisión',
            ],
            [
                'codigo_entidad' => 'MINTEL-001',
                'nombre' => 'Plan Ecuador Digital',
                'periodo' => '2025-2029',
                'descripcion' => 'Impulsar la transformación digital pública y la conectividad nacional.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'SNP-001',
                'nombre' => 'Plan Nacional de Planificación Estratégica',
                'periodo' => '2025-2029',
                'descripcion' => 'Fortalecer la planificación nacional, la inversión pública y el seguimiento institucional.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'SRI-001',
                'nombre' => 'Plan de Modernización Tributaria',
                'periodo' => '2025-2029',
                'descripcion' => 'Optimizar la gestión tributaria y fortalecer la recaudación eficiente.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'IESS-001',
                'nombre' => 'Plan de Fortalecimiento de Seguridad Social',
                'periodo' => '2025-2029',
                'descripcion' => 'Mejorar la cobertura, calidad y sostenibilidad de los servicios de seguridad social.',
                'estado' => 'En revisión',
            ],
            [
                'codigo_entidad' => 'CNT-EP-001',
                'nombre' => 'Plan Nacional de Conectividad',
                'periodo' => '2025-2029',
                'descripcion' => 'Ampliar el acceso a servicios tecnológicos y telecomunicaciones.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'CELEC-EP-001',
                'nombre' => 'Plan de Sostenibilidad Energética',
                'periodo' => '2025-2029',
                'descripcion' => 'Garantizar disponibilidad energética eficiente, segura y sostenible.',
                'estado' => 'Borrador',
            ],
            [
                'codigo_entidad' => 'GAD-Q-001',
                'nombre' => 'Plan Metropolitano de Desarrollo Quito',
                'periodo' => '2025-2029',
                'descripcion' => 'Mejorar el desarrollo territorial, movilidad urbana y gestión municipal.',
                'estado' => 'Aprobado',
            ],
            [
                'codigo_entidad' => 'UCE-001',
                'nombre' => 'Plan de Excelencia Académica Superior',
                'periodo' => '2025-2029',
                'descripcion' => 'Mejorar la investigación, innovación y formación profesional superior.',
                'estado' => 'Aprobado',
            ],
        ];

        foreach ($planes as $plan) {
            $entidad = EntidadPublica::where(
                'codigo_institucional',
                $plan['codigo_entidad']
            )->first();

            if ($entidad) {
                PlanInstitucional::updateOrCreate(
                    [
                        'nombre' => $plan['nombre'],
                        'periodo' => $plan['periodo'],
                    ],
                    [
                        'entidad_publica_id' => $entidad->id,
                        'descripcion' => $plan['descripcion'],
                        'estado' => $plan['estado'],
                    ]
                );
            }
        }
    }
}
