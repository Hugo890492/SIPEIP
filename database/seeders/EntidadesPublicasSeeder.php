<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EntidadPublica;

class EntidadesPublicasSeeder extends Seeder
{
    public function run(): void
    {
        $entidades = [
            ['codigo_institucional'=>'MINEDUC-001','nombre'=>'Ministerio de Educación','ruc'=>'1760001040001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Educación','estado'=>true],
            ['codigo_institucional'=>'MSP-001','nombre'=>'Ministerio de Salud Pública','ruc'=>'1760013210001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Salud','estado'=>true],
            ['codigo_institucional'=>'MEF-001','nombre'=>'Ministerio de Economía y Finanzas','ruc'=>'1760000540001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Economía y Finanzas','estado'=>true],
            ['codigo_institucional'=>'MTOP-001','nombre'=>'Ministerio de Transporte y Obras Públicas','ruc'=>'1760001710001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Transporte','estado'=>true],
            ['codigo_institucional'=>'MIDUVI-001','nombre'=>'Ministerio de Desarrollo Urbano y Vivienda','ruc'=>'1760002540001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Vivienda','estado'=>true],
            ['codigo_institucional'=>'MAATE-001','nombre'=>'Ministerio del Ambiente, Agua y Transición Ecológica','ruc'=>'1768192600001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Ambiente','estado'=>true],
            ['codigo_institucional'=>'MAG-001','nombre'=>'Ministerio de Agricultura y Ganadería','ruc'=>'1760001470001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Producción Agrícola','estado'=>true],
            ['codigo_institucional'=>'MDT-001','nombre'=>'Ministerio del Trabajo','ruc'=>'1768150940001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Trabajo','estado'=>true],
            ['codigo_institucional'=>'MINTEL-001','nombre'=>'Ministerio de Telecomunicaciones y Sociedad de la Información','ruc'=>'1768152560001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Telecomunicaciones','estado'=>true],
            ['codigo_institucional'=>'MIES-001','nombre'=>'Ministerio de Inclusión Económica y Social','ruc'=>'1760001200001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Desarrollo Social','estado'=>true],

            ['codigo_institucional'=>'MDG-001','nombre'=>'Ministerio de Gobierno','ruc'=>'1760000490001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Gobernabilidad','estado'=>true],
            ['codigo_institucional'=>'MDN-001','nombre'=>'Ministerio de Defensa Nacional','ruc'=>'1760000150001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Defensa','estado'=>true],
            ['codigo_institucional'=>'MININTERIOR-001','nombre'=>'Ministerio del Interior','ruc'=>'1768199310001','tipo_entidad'=>'Ministerio','nivel_gobierno'=>'Ejecutivo','sector'=>'Seguridad','estado'=>true],
            ['codigo_institucional'=>'SNP-001','nombre'=>'Secretaría Nacional de Planificación','ruc'=>'1768192240001','tipo_entidad'=>'Secretaría Nacional','nivel_gobierno'=>'Ejecutivo','sector'=>'Planificación Nacional','estado'=>true],
            ['codigo_institucional'=>'SERCOP-001','nombre'=>'Servicio Nacional de Contratación Pública','ruc'=>'1768168410001','tipo_entidad'=>'Servicio Público','nivel_gobierno'=>'Ejecutivo','sector'=>'Contratación Pública','estado'=>true],
            ['codigo_institucional'=>'SRI-001','nombre'=>'Servicio de Rentas Internas','ruc'=>'1760013210001','tipo_entidad'=>'Servicio Público','nivel_gobierno'=>'Ejecutivo','sector'=>'Tributación','estado'=>true],
            ['codigo_institucional'=>'SENAE-001','nombre'=>'Servicio Nacional de Aduana del Ecuador','ruc'=>'1760013480001','tipo_entidad'=>'Servicio Público','nivel_gobierno'=>'Ejecutivo','sector'=>'Aduanas','estado'=>true],
            ['codigo_institucional'=>'INEC-001','nombre'=>'Instituto Nacional de Estadística y Censos','ruc'=>'1768038270001','tipo_entidad'=>'Instituto Público','nivel_gobierno'=>'Ejecutivo','sector'=>'Estadística','estado'=>true],
            ['codigo_institucional'=>'REGCIVIL-001','nombre'=>'Dirección General de Registro Civil','ruc'=>'1768020980001','tipo_entidad'=>'Dirección Nacional','nivel_gobierno'=>'Ejecutivo','sector'=>'Identidad Ciudadana','estado'=>true],
            ['codigo_institucional'=>'ANT-001','nombre'=>'Agencia Nacional de Tránsito','ruc'=>'1768170320001','tipo_entidad'=>'Agencia Nacional','nivel_gobierno'=>'Ejecutivo','sector'=>'Transporte','estado'=>true],

            ['codigo_institucional'=>'ARCSA-001','nombre'=>'Agencia Nacional de Regulación, Control y Vigilancia Sanitaria','ruc'=>'1768169530001','tipo_entidad'=>'Agencia Nacional','nivel_gobierno'=>'Ejecutivo','sector'=>'Salud','estado'=>true],
            ['codigo_institucional'=>'ARCOTEL-001','nombre'=>'Agencia de Regulación y Control de Telecomunicaciones','ruc'=>'1768183820001','tipo_entidad'=>'Agencia Nacional','nivel_gobierno'=>'Ejecutivo','sector'=>'Telecomunicaciones','estado'=>true],
            ['codigo_institucional'=>'IESS-001','nombre'=>'Instituto Ecuatoriano de Seguridad Social','ruc'=>'1760004650001','tipo_entidad'=>'Instituto Público','nivel_gobierno'=>'Autónomo','sector'=>'Seguridad Social','estado'=>true],
            ['codigo_institucional'=>'BCE-001','nombre'=>'Banco Central del Ecuador','ruc'=>'1760002600001','tipo_entidad'=>'Entidad Financiera Pública','nivel_gobierno'=>'Autónomo','sector'=>'Finanzas Públicas','estado'=>true],
            ['codigo_institucional'=>'BDE-001','nombre'=>'Banco de Desarrollo del Ecuador','ruc'=>'1760002730001','tipo_entidad'=>'Banco Público','nivel_gobierno'=>'Ejecutivo','sector'=>'Financiamiento Público','estado'=>true],
            ['codigo_institucional'=>'CNT-EP-001','nombre'=>'Corporación Nacional de Telecomunicaciones CNT EP','ruc'=>'1768152560001','tipo_entidad'=>'Empresa Pública','nivel_gobierno'=>'Empresa Pública','sector'=>'Telecomunicaciones','estado'=>true],
            ['codigo_institucional'=>'CELEC-EP-001','nombre'=>'Corporación Eléctrica del Ecuador CELEC EP','ruc'=>'1768152800001','tipo_entidad'=>'Empresa Pública','nivel_gobierno'=>'Empresa Pública','sector'=>'Energía','estado'=>true],
            ['codigo_institucional'=>'PETROEC-001','nombre'=>'EP Petroecuador','ruc'=>'1768153530001','tipo_entidad'=>'Empresa Pública','nivel_gobierno'=>'Empresa Pública','sector'=>'Hidrocarburos','estado'=>true],
            ['codigo_institucional'=>'GAD-Q-001','nombre'=>'Gobierno Autónomo Descentralizado Municipio Quito','ruc'=>'1760003410001','tipo_entidad'=>'GAD Municipal','nivel_gobierno'=>'GAD','sector'=>'Administración Territorial','estado'=>true],
            ['codigo_institucional'=>'GAD-GYE-001','nombre'=>'Gobierno Autónomo Descentralizado Municipio Guayaquil','ruc'=>'0960000220001','tipo_entidad'=>'GAD Municipal','nivel_gobierno'=>'GAD','sector'=>'Administración Territorial','estado'=>true],

            ['codigo_institucional'=>'GAD-CUE-001','nombre'=>'Gobierno Autónomo Descentralizado Municipio Cuenca','ruc'=>'0160000270001','tipo_entidad'=>'GAD Municipal','nivel_gobierno'=>'GAD','sector'=>'Administración Territorial','estado'=>true],
            ['codigo_institucional'=>'PREF-PICH-001','nombre'=>'Gobierno Provincial de Pichincha','ruc'=>'1760003330001','tipo_entidad'=>'GAD Provincial','nivel_gobierno'=>'GAD','sector'=>'Desarrollo Provincial','estado'=>true],
            ['codigo_institucional'=>'PREF-GUAYAS-001','nombre'=>'Gobierno Provincial del Guayas','ruc'=>'0960000140001','tipo_entidad'=>'GAD Provincial','nivel_gobierno'=>'GAD','sector'=>'Desarrollo Provincial','estado'=>true],
            ['codigo_institucional'=>'UCE-001','nombre'=>'Universidad Central del Ecuador','ruc'=>'1760002170001','tipo_entidad'=>'Universidad Pública','nivel_gobierno'=>'Educación Superior','sector'=>'Educación Superior','estado'=>true],
            ['codigo_institucional'=>'EPN-001','nombre'=>'Escuela Politécnica Nacional','ruc'=>'1760005620001','tipo_entidad'=>'Universidad Pública','nivel_gobierno'=>'Educación Superior','sector'=>'Educación Superior','estado'=>true],
            ['codigo_institucional'=>'ESPE-001','nombre'=>'Universidad de las Fuerzas Armadas ESPE','ruc'=>'1768026650001','tipo_entidad'=>'Universidad Pública','nivel_gobierno'=>'Educación Superior','sector'=>'Educación Superior','estado'=>true],
            ['codigo_institucional'=>'SENESCYT-001','nombre'=>'Secretaría de Educación Superior, Ciencia, Tecnología e Innovación','ruc'=>'1768197620001','tipo_entidad'=>'Secretaría Nacional','nivel_gobierno'=>'Ejecutivo','sector'=>'Educación Superior','estado'=>true],
            ['codigo_institucional'=>'CNE-001','nombre'=>'Consejo Nacional Electoral','ruc'=>'1760005720001','tipo_entidad'=>'Organismo Electoral','nivel_gobierno'=>'Función Electoral','sector'=>'Democracia','estado'=>true],
            ['codigo_institucional'=>'CONTRALORIA-001','nombre'=>'Contraloría General del Estado','ruc'=>'1760001520001','tipo_entidad'=>'Organismo de Control','nivel_gobierno'=>'Control Estatal','sector'=>'Auditoría Pública','estado'=>true],
            ['codigo_institucional'=>'DEFENSORIA-001','nombre'=>'Defensoría del Pueblo','ruc'=>'1760013130001','tipo_entidad'=>'Organismo Público','nivel_gobierno'=>'Función Transparencia','sector'=>'Derechos Ciudadanos','estado'=>true],
        ];

        foreach ($entidades as $entidad) {
            EntidadPublica::updateOrCreate(
                ['codigo_institucional' => $entidad['codigo_institucional']],
                $entidad
            );
        }
    }
}
