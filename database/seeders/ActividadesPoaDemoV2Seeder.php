<?php

namespace Database\Seeders;

use App\Models\{ActividadPoa, Rol, User};
use App\Services\{AccesoV2, PermisosV2};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ActividadesPoaDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        DatosTrazablesV2::verificarEntorno();
        DB::transaction(function () {
            $credenciales = [];
            $roles = [];
            foreach (['Técnico de Planificación','Autoridad Validante'] as $nombre) {
                $roles[$nombre] = Rol::firstOrCreate(['nombre'=>$nombre], [
                    'descripcion'=>'Perfil de SIPeIP_v2', 'estado'=>true, 'permisos'=>PermisosV2::perfiles()[$nombre],
                ]);
            }
            foreach (DatosTrazablesV2::entidades() as $sector => $d) {
                $e = DatosTrazablesV2::entidad($sector);
                $plan = DatosTrazablesV2::plan($sector);
                $usuarios = [];
                foreach (['planificador'=>'Técnico de Planificación','aprobador'=>'Autoridad Validante'] as $key=>$rol) {
                    $email = $key.'.'.strtolower($sector).'@sipeip.example.test';
                    $u = User::where('email',$email)->first();
                    if (!$u) {
                        $clave = Str::password(18);
                        $u = User::create([
                            'name'=>ucfirst($key).' DEMO '.$sector, 'email'=>$email, 'password'=>$clave,
                            'rol_id'=>$roles[$rol]->id,'entidad_publica_id'=>$e->id,
                            'unidad_administrativa'=>$d['ua'],'cargo'=>$rol,'estado'=>true,'estado_cuenta'=>'Activo',
                            'observaciones_administrativas'=>'Cuenta ficticia para demostración local.',
                        ]);
                        $credenciales[] = [$email,$clave];
                    }
                    if ((int)$u->entidad_publica_id !== (int)$e->id || $u->unidad_administrativa !== $d['ua'] ||
                        (int)$u->rol_id !== (int)$roles[$rol]->id || !$u->tienePermiso('poa.ver') ||
                        !($key==='planificador' ? AccesoV2::planificador($u) : AccesoV2::aprobador($u))) {
                        throw new RuntimeException('Cuenta demo o rol incompatible: '.$email.'. No se cambiarán permisos ni contraseñas existentes.');
                    }
                    $usuarios[$key]=$u;
                }
                $base = $e->created_at->copy()->startOfDay();
                foreach ($d['proyectos'] as $i=>[$nombre,$presupuesto,$beneficiarios,$ubicacion,$obras,$actividades]) {
                    $p = DatosTrazablesV2::proyecto($sector,$i+1);
                    DatosTrazablesV2::verificarProyecto($p,$e,$plan);
                    foreach ($actividades as $j=>$nombreActividad) {
                        $estado = ['Borrador','En Revisión','En Ejecución'][$j];
                        $dias = $j===0 ? 60 : ($j===1 ? 45 : 30);
                        // Casos temporales EV-03, EV-04 y EV-05 en Educación.
                        if ($sector==='EDU' && $j===2) $dias = $i===0 ? 5 : -1;
                        $revision = $j===0 ? null : ($j===2 || ($sector==='EDU' && $i===0) ? $base->copy()->subDays(10) : $base->copy());
                        $inicio = $base->copy()->subDays(15);
                        $fin = $base->copy()->addDays($dias);
                        if (!$p->fecha_inicio || !$p->fecha_fin || $inicio->lt($p->fecha_inicio) || $fin->gt($p->fecha_fin)) {
                            throw new RuntimeException('Fechas demo fuera del plazo del proyecto '.$p->codigo.'.');
                        }
                        $a = ActividadPoa::firstOrCreate(['codigo'=>sprintf('POA-V2-%s-%02d-%02d',$sector,$i+1,$j+1)], [
                            'nombre'=>$nombreActividad.' (DEMO)','descripcion'=>'Actividad ficticia para '.$p->nombre,
                            'entidad_publica_id'=>$e->id,'unidad_administrativa'=>$d['ua'],
                            'plan_institucional_id'=>$plan->id,'proyecto_id'=>$p->id,
                            'responsable_id'=>$usuarios['planificador']->id,
                            'fecha_inicio'=>$inicio->toDateString(),'fecha_fin'=>$fin->toDateString(),
                            'presupuesto'=>round((float)$p->presupuesto*[0.01,0.015,0.025][$j],2),
                            'estado'=>$estado,'revision_desde'=>$revision,'ciclo_revision'=>$j===0?0:1,'version_plazo'=>1,
                            'observaciones'=>'Registro de demostración, no corresponde a una ejecución real.',
                        ]);
                        if ((int)$a->proyecto_id!==(int)$p->id || (int)$a->plan_institucional_id!==(int)$plan->id ||
                            (int)$a->entidad_publica_id!==(int)$e->id || $a->unidad_administrativa!==$d['ua'] ||
                            (int)$a->responsable_id!==(int)$usuarios['planificador']->id) throw new RuntimeException('Conflicto de trazabilidad en '.$a->codigo);
                        // Historial ficticio solo para actividades recién creadas, sin fabricar auditoría de operaciones reales.
                        if ($a->wasRecentlyCreated && $j>0) {
                            $a->historial()->create(['usuario_id'=>$usuarios['planificador']->id,'origen'=>'Borrador',
                                'destino'=>'En Revisión','observacion'=>'Transición simulada por seeder DEMO V2.',
                                'created_at'=>$revision,'updated_at'=>$revision]);
                            if ($j===2) {
                                $fecha = $revision->copy()->addDays(2);
                                $a->historial()->create(['usuario_id'=>$usuarios['aprobador']->id,'origen'=>'En Revisión',
                                    'destino'=>'Aprobada','observacion'=>'Aprobación simulada por seeder DEMO V2.',
                                    'created_at'=>$fecha,'updated_at'=>$fecha]);
                                $fecha = $fecha->copy()->addDay();
                                $a->historial()->create(['usuario_id'=>$usuarios['planificador']->id,'origen'=>'Aprobada',
                                    'destino'=>'En Ejecución','observacion'=>'Inicio simulado por seeder DEMO V2.',
                                    'created_at'=>$fecha,'updated_at'=>$fecha]);
                            }
                        }
                    }
                }
            }
            // Mostrar credenciales únicamente después de confirmar toda la transacción.
            DB::afterCommit(function () use ($credenciales) {
                $this->command?->info('Cuentas nuevas (guarde las claves; no se volverán a mostrar):');
                foreach ($credenciales as [$email,$clave]) $this->command?->line($email.' | '.$clave);
                if (!$credenciales) $this->command?->line('Las cuentas demo ya existen; contraseñas intactas.');
            });
        });
    }
}
