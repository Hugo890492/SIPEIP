<?php

namespace Database\Seeders;

use App\Models\EntidadPublica;
use Illuminate\Database\Seeder;

class EntidadesDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        foreach (DatosTrazablesV2::entidades() as $sector => $d) {
            EntidadPublica::firstOrCreate(['codigo_institucional'=>'DEMO-V2-'.$sector], [
                'nombre'=>$d['nombre'], 'ruc'=>null, 'tipo_entidad'=>$d['tipo'],
                'nivel_gobierno'=>$d['nivel'], 'sector'=>$d['sector'], 'estado'=>true,
            ]);
        }
    }
}
