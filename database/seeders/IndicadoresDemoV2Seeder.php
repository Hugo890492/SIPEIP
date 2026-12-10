<?php

namespace Database\Seeders;

use App\Models\{ActividadPoa, Indicador, Obra, Pai};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Schema};
use RuntimeException;

/** Indicadores académicos basados en los registros DEMO V2 existentes. */
class IndicadoresDemoV2Seeder extends Seeder
{
    public function run(): void
    {
        if (!class_exists(DatosTrazablesV2::class)) {
            throw new RuntimeException('Primero instale los seeders de trazabilidad de SIPeIP_v2.');
        }
        DatosTrazablesV2::verificarEntorno();
        $legado = Schema::hasColumn('indicadores', 'plan_institucional_id');
        $creados = 0;
        $existentes = 0;

        DB::transaction(function () use ($legado, &$creados, &$existentes) {
            foreach (DatosTrazablesV2::entidades() as $sector => $datos) {
                $entidad = DatosTrazablesV2::entidad($sector);
                $plan = DatosTrazablesV2::plan($sector);
                $proyectos = collect();
                $obras = collect();
                $filas = [];
                foreach ($datos['proyectos'] as $i => $fila) {
                    $p = DatosTrazablesV2::proyecto($sector, $i + 1);
                    DatosTrazablesV2::verificarProyecto($p, $entidad, $plan);
                    $proyectos->push($p);
                    $partes = Obra::where('proyecto_id', $p->id)
                        ->where('codigo', 'like', sprintf('OBR-V2-%s-%02d-%%', $sector, $i + 1))->get();
                    if ($partes->isEmpty() || $partes->sum('presupuesto') <= 0) {
                        throw new RuntimeException('No hay obras demo con presupuesto para '.$p->codigo);
                    }
                    $obras = $obras->concat($partes);
                    $avance = $partes->sum(fn ($o) => (float)$o->presupuesto * (float)$o->porcentaje_avance)
                        / $partes->sum('presupuesto');
                    $filas[] = [sprintf('FIS-%02d', $i + 1),
                        'Avance físico ponderado de obras - '.$p->codigo.' - '.$p->nombre,
                        'Resultado', round($avance, 2), 'Mensual'];
                }
                $presupuesto = (float)$obras->sum('presupuesto');
                $filas[] = ['FIN', 'Ejecución financiera de obras DEMO V2', 'Gestión',
                    round(100 * (float)$obras->sum('monto_ejecutado') / $presupuesto, 2), 'Mensual'];

                $actividades = ActividadPoa::where('entidad_publica_id', $entidad->id)
                    ->where('plan_institucional_id', $plan->id)
                    ->whereIn('proyecto_id', $proyectos->pluck('id')->all())
                    ->where('codigo', 'like', 'POA-V2-'.$sector.'-%')->get();
                if ($actividades->isEmpty()) {
                    throw new RuntimeException('No existen actividades POA demo para '.$sector);
                }
                $enviadas = $actividades->whereIn('estado', ['En Revisión', 'Aprobada', 'Observada',
                    'Rechazada', 'En Ejecución', 'Reprogramada', 'Finalizada', 'Cerrada'])->count();
                $filas[] = ['POA', 'Actividades POA DEMO V2 que ingresaron al flujo de revisión',
                    'Operativo', round(100 * $enviadas / $actividades->count(), 2), 'Mensual'];

                $anio = $entidad->created_at->year;
                $pai = Pai::where('entidad_publica_id', $entidad->id)->where('anio', $anio)->firstOrFail();
                $programados = $pai->proyectos()->whereIn('proyectos.id', $proyectos->pluck('id')->all())
                    ->wherePivot('monto', '>', 0)->count();
                $filas[] = ['PAI', 'Proyectos DEMO V2 con monto programado en PAI '.$anio,
                    'Estratégico', round(100 * $programados / $proyectos->count(), 2), 'Anual'];

                foreach ($filas as [$sufijo, $nombre, $tipo, $actual, $periodicidad]) {
                    $codigo = 'IND-V2-'.$sector.'-'.$sufijo;
                    // No alterar valores, relaciones o responsables editados por el usuario.
                    if (Indicador::where('codigo', $codigo)->exists()) {
                        $existentes++;
                        continue;
                    }
                    $indicador = new Indicador([
                        'codigo' => $codigo,
                        'nombre' => mb_substr($nombre.' (DEMO)', 0, 255),
                        'tipo_indicador' => $tipo,
                        'linea_base' => 0, // Línea base hipotética al inicio del escenario demo.
                        'meta' => 100,
                        'valor_actual' => $actual,
                        'unidad_medida' => '%',
                        'periodicidad' => $periodicidad,
                        'responsable' => $datos['ua'],
                        'estado' => true,
                    ]);
                    // La migración original exige esta FK; el modelo actual no la incluye en fillable.
                    if ($legado) $indicador->forceFill(['plan_institucional_id' => $plan->id]);
                    $indicador->save();
                    $indicador->planes()->attach($plan->id);
                    $indicador->sincronizarObjetivosDesdePlanes();
                    $creados++;
                }
            }
        });
        $this->command?->info("Indicadores DEMO V2 creados: {$creados}; existentes conservados: {$existentes}.");
    }
}
