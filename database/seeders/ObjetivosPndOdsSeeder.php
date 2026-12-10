<?php

namespace Database\Seeders;

use App\Models\ObjetivoOds;
use App\Models\ObjetivoPnd;
use Illuminate\Database\Seeder;

class ObjetivosPndOdsSeeder extends Seeder
{
    public function run(): void
    {
        $objetivosPnd = [
            ['codigo' => 'PND-01', 'nombre' => 'Seguridad integral y paz ciudadana'],
            ['codigo' => 'PND-02', 'nombre' => 'Desarrollo social y reducción de desigualdades'],
            ['codigo' => 'PND-03', 'nombre' => 'Educación, salud y bienestar'],
            ['codigo' => 'PND-04', 'nombre' => 'Reactivación económica y empleo'],
            ['codigo' => 'PND-05', 'nombre' => 'Infraestructura, movilidad y conectividad'],
            ['codigo' => 'PND-06', 'nombre' => 'Transición ecológica y gestión ambiental'],
            ['codigo' => 'PND-07', 'nombre' => 'Desarrollo territorial y gestión de riesgos'],
            ['codigo' => 'PND-08', 'nombre' => 'Institucionalidad, transparencia y eficiencia pública'],
            ['codigo' => 'PND-09', 'nombre' => 'Planificación, inversión pública y sostenibilidad fiscal'],
        ];

        $objetivosOds = [
            ['codigo' => 'ODS-01', 'nombre' => 'Fin de la pobreza'],
            ['codigo' => 'ODS-02', 'nombre' => 'Hambre cero'],
            ['codigo' => 'ODS-03', 'nombre' => 'Salud y bienestar'],
            ['codigo' => 'ODS-04', 'nombre' => 'Educación de calidad'],
            ['codigo' => 'ODS-05', 'nombre' => 'Igualdad de género'],
            ['codigo' => 'ODS-06', 'nombre' => 'Agua limpia y saneamiento'],
            ['codigo' => 'ODS-07', 'nombre' => 'Energía asequible y no contaminante'],
            ['codigo' => 'ODS-08', 'nombre' => 'Trabajo decente y crecimiento económico'],
            ['codigo' => 'ODS-09', 'nombre' => 'Industria, innovación e infraestructura'],
            ['codigo' => 'ODS-10', 'nombre' => 'Reducción de las desigualdades'],
            ['codigo' => 'ODS-11', 'nombre' => 'Ciudades y comunidades sostenibles'],
            ['codigo' => 'ODS-12', 'nombre' => 'Producción y consumo responsables'],
            ['codigo' => 'ODS-13', 'nombre' => 'Acción por el clima'],
            ['codigo' => 'ODS-14', 'nombre' => 'Vida submarina'],
            ['codigo' => 'ODS-15', 'nombre' => 'Vida de ecosistemas terrestres'],
            ['codigo' => 'ODS-16', 'nombre' => 'Paz, justicia e instituciones sólidas'],
            ['codigo' => 'ODS-17', 'nombre' => 'Alianzas para lograr los objetivos'],
        ];

        foreach ($objetivosPnd as $objetivo) {
            ObjetivoPnd::updateOrCreate(
                ['codigo' => $objetivo['codigo']],
                [
                    'nombre' => $objetivo['nombre'],
                    'estado' => true,
                ]
            );
        }

        foreach ($objetivosOds as $objetivo) {
            ObjetivoOds::updateOrCreate(
                ['codigo' => $objetivo['codigo']],
                [
                    'nombre' => $objetivo['nombre'],
                    'estado' => true,
                ]
            );
        }
    }
}
