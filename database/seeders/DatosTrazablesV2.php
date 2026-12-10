<?php

namespace Database\Seeders;

use App\Models\{EntidadPublica, PlanInstitucional, ObjetivoEstrategico, ObjetivoPnd, ObjetivoOds, Proyecto};
use RuntimeException;

/** Datos ficticios, separados de los registros DEMO originales de SIPeIP_v2. */
final class DatosTrazablesV2
{
    public static function verificarEntorno(): void
    {
        if (!app()->environment('local') || config('mail.default') !== 'log' ||
            \Illuminate\Support\Facades\DB::connection()->getDatabaseName() !== 'sipeip_v2') {
            throw new RuntimeException('Carga exclusiva para APP_ENV=local, MAIL_MAILER=log y base sipeip_v2.');
        }
    }

    public static function entidades(): array
    {
        // Cada proyecto incluye su OEI, presupuesto total y dos obras.
        // Los códigos PND son referencias del catálogo académico existente, no citas oficiales.
        return [
            'EDU' => [
                'nombre'=>'Instituto Público de Infraestructura Educativa (DEMO)', 'sector'=>'Educación',
                'tipo'=>'Instituto público', 'nivel'=>'Nacional', 'ua'=>'UA Infraestructura Educativa',
                'plan'=>'Plan de cobertura y calidad educativa rural',
                'meta'=>'Mejorar el acceso a infraestructura educativa y recursos de aprendizaje.',
                'objetivos'=>[
                    ['Ampliar la cobertura de espacios educativos rurales','PND-02','ODS-04'],
                    ['Mejorar los ambientes de aprendizaje y conectividad','PND-05','ODS-09'],
                ],
                'proyectos'=>[
                    ['Construcción de aulas rurales', 1200000, '1200 estudiantes', 'Pichincha (ubicación ilustrativa)', ['Construcción de bloque de aulas','Adecuación de servicios sanitarios'], ['Levantamiento técnico de terrenos','Revisión de diseños arquitectónicos','Fiscalización de obra civil']],
                    ['Modernización de laboratorios escolares', 480000, '800 estudiantes', 'Cotopaxi (ubicación ilustrativa)', ['Adecuación de laboratorio de ciencias','Instalación de red y acometidas eléctricas'], ['Inventario de equipos','Revisión de especificaciones','Supervisión de instalación']],
                ],
            ],
            'SAL' => [
                'nombre'=>'Agencia Pública de Servicios de Salud (DEMO)', 'sector'=>'Salud',
                'tipo'=>'Agencia pública', 'nivel'=>'Nacional', 'ua'=>'UA Infraestructura Sanitaria',
                'plan'=>'Plan de fortalecimiento de atención primaria',
                'meta'=>'Ampliar la capacidad de atención y mejorar la continuidad de los servicios de salud.',
                'objetivos'=>[
                    ['Incrementar la capacidad de atención primaria','PND-03','ODS-03'],
                    ['Mejorar la infraestructura de apoyo diagnóstico','PND-05','ODS-03'],
                ],
                'proyectos'=>[
                    ['Ampliación de centros de salud comunitarios', 1600000, '18000 habitantes', 'Manabí (ubicación ilustrativa)', ['Ampliación de consultorios','Construcción de área de atención comunitaria'], ['Diagnóstico de capacidad instalada','Revisión de estudios sanitarios','Control de avance de consultorios']],
                    ['Mejoramiento de servicios de diagnóstico', 720000, '12000 usuarios', 'Los Ríos (ubicación ilustrativa)', ['Adecuación de salas de diagnóstico','Mejoramiento de instalaciones eléctricas'], ['Evaluación de necesidades diagnósticas','Validación de planos técnicos','Supervisión de adecuaciones']],
                ],
            ],
            'AGU' => [
                'nombre'=>'Gobierno Autónomo Descentralizado Valle Verde (DEMO)', 'sector'=>'Agua y saneamiento',
                'tipo'=>'GAD municipal', 'nivel'=>'Cantonal', 'ua'=>'UA Agua Potable y Saneamiento',
                'plan'=>'Plan territorial de agua y saneamiento',
                'meta'=>'Incrementar la cobertura de agua segura y reducir los riesgos sanitarios.',
                'objetivos'=>[
                    ['Ampliar la cobertura de agua potable','PND-05','ODS-06'],
                    ['Mejorar el tratamiento de aguas residuales','PND-06','ODS-06'],
                ],
                'proyectos'=>[
                    ['Ampliación de redes de agua potable', 950000, '3500 hogares', 'Valle Verde (localidad ficticia)', ['Construcción de reservorio de agua','Instalación de redes de distribución'], ['Actualización de catastro de usuarios','Revisión de diseños hidráulicos','Control de instalación de tuberías']],
                    ['Construcción de sistema de saneamiento', 680000, '2400 hogares', 'Valle Verde (localidad ficticia)', ['Construcción de colectores sanitarios','Adecuación de planta de tratamiento'], ['Levantamiento de puntos de descarga','Revisión de estudios ambientales','Fiscalización de colectores']],
                ],
            ],
            'VIA' => [
                'nombre'=>'Gobierno Autónomo Descentralizado Sierra Clara (DEMO)', 'sector'=>'Vialidad y movilidad',
                'tipo'=>'GAD provincial', 'nivel'=>'Provincial', 'ua'=>'UA Obras Viales',
                'plan'=>'Plan de conectividad territorial y movilidad',
                'meta'=>'Mejorar la conectividad entre comunidades y la seguridad de los desplazamientos.',
                'objetivos'=>[
                    ['Rehabilitar vías rurales prioritarias','PND-05','ODS-09'],
                    ['Fortalecer la movilidad segura y resiliente','PND-07','ODS-11'],
                ],
                'proyectos'=>[
                    ['Rehabilitación de corredores rurales', 2100000, '20000 habitantes', 'Sierra Clara (localidad ficticia)', ['Rehabilitación de calzada rural','Construcción de obras de drenaje'], ['Inventario de tramos críticos','Revisión de estudios de pavimento','Inspección de avances viales']],
                    ['Mejoramiento de pasos peatonales y puentes', 840000, '9500 habitantes', 'Sierra Clara (localidad ficticia)', ['Construcción de puente comunitario','Adecuación de accesos peatonales'], ['Inspección de pasos existentes','Revisión de diseños estructurales','Supervisión de accesos y señalización']],
                ],
            ],
            'AMB' => [
                'nombre'=>'Instituto Público de Gestión Ambiental (DEMO)', 'sector'=>'Ambiente',
                'tipo'=>'Instituto público', 'nivel'=>'Nacional', 'ua'=>'UA Gestión Ambiental',
                'plan'=>'Plan de restauración y gestión ambiental',
                'meta'=>'Recuperar ecosistemas y mejorar la gestión de residuos.',
                'objetivos'=>[
                    ['Fortalecer la restauración de ecosistemas','PND-06','ODS-15'],
                    ['Mejorar la valorización de residuos sólidos','PND-06','ODS-12'],
                ],
                'proyectos'=>[
                    ['Restauración de corredores ecológicos', 560000, '600 hectáreas de intervención', 'Imbabura (ubicación ilustrativa)', ['Construcción de vivero forestal','Adecuación de infraestructura de riego'], ['Identificación de áreas prioritarias','Revisión de diseños de vivero','Supervisión de instalación de riego']],
                    ['Implementación de centros de reciclaje', 890000, '15000 habitantes', 'Azuay (ubicación ilustrativa)', ['Construcción de centro de clasificación','Adecuación de zona de acopio'], ['Diagnóstico de residuos recuperables','Validación de diseño de acopio','Inspección de obras de clasificación']],
                ],
            ],
        ];
    }

    public static function entidad(string $sector): EntidadPublica
    {
        return EntidadPublica::where('codigo_institucional', 'DEMO-V2-'.$sector)->firstOrFail();
    }

    public static function plan(string $sector): PlanInstitucional
    {
        return PlanInstitucional::where('entidad_publica_id', self::entidad($sector)->id)
            ->where('nombre', self::entidades()[$sector]['plan'].' (DEMO V2)')->firstOrFail();
    }

    public static function objetivo(string $sector, int $n): ObjetivoEstrategico
    {
        return ObjetivoEstrategico::where('plan_institucional_id', self::plan($sector)->id)
            ->where('codigo', sprintf('OEI-%02d', $n))->firstOrFail();
    }

    public static function codigoProyecto(string $sector, int $n): string
    {
        return sprintf('PRY-V2-%s-%02d', $sector, $n);
    }

    public static function proyecto(string $sector, int $n): Proyecto
    {
        return Proyecto::where('codigo', self::codigoProyecto($sector,$n))->firstOrFail();
    }

    public static function verificarProyecto(Proyecto $p, EntidadPublica $e, PlanInstitucional $plan): void
    {
        if ((int)$p->entidad_publica_id !== (int)$e->id || (int)$p->plan_institucional_id !== (int)$plan->id) {
            throw new RuntimeException('Conflicto de trazabilidad en '.$p->codigo.'; no se modificarán sus relaciones.');
        }
    }

    public static function referencias(array $fila): array
    {
        // Reutilizar el catálogo sin cambiar nombres ni activar registros existentes.
        $nombresPnd = [
            'PND-02'=>'Desarrollo social y reducción de desigualdades',
            'PND-03'=>'Educación, salud y bienestar',
            'PND-05'=>'Infraestructura, movilidad y conectividad',
            'PND-06'=>'Transición ecológica y gestión ambiental',
            'PND-07'=>'Desarrollo territorial y gestión de riesgos',
            'PND-09'=>'Planificación, inversión pública y sostenibilidad fiscal',
        ];
        $nombresOds = ['ODS-03'=>'Salud y bienestar','ODS-04'=>'Educación de calidad',
            'ODS-06'=>'Agua limpia y saneamiento','ODS-09'=>'Industria, innovación e infraestructura',
            'ODS-11'=>'Ciudades y comunidades sostenibles','ODS-12'=>'Producción y consumo responsables',
            'ODS-15'=>'Vida de ecosistemas terrestres','ODS-16'=>'Paz, justicia e instituciones sólidas'];
        [, $pnd, $ods] = $fila;
        $p = ObjetivoPnd::firstOrCreate(['codigo'=>$pnd], ['nombre'=>$nombresPnd[$pnd], 'estado'=>true,
            'descripcion'=>'Referencia del catálogo académico de SIPeIP; no constituye una denominación oficial verificada.']);
        $o = ObjetivoOds::firstOrCreate(['codigo'=>$ods], ['nombre'=>$nombresOds[$ods], 'estado'=>true]);
        if (!$p->estado || !$o->estado) throw new RuntimeException('Referencia PND/ODS inactiva: '.$pnd.' / '.$ods);
        return [$p->id, $o->id];
    }

    public static function objetivos(array $datos): array
    {
        return [...$datos['objetivos'], ['Fortalecer la gestión administrativa y financiera institucional','PND-09','ODS-16']];
    }
}
