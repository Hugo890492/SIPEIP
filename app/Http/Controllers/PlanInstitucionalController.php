<?php

namespace App\Http\Controllers;

use App\Models\EntidadPublica;
use App\Models\ObjetivoOds;
use App\Models\ObjetivoPnd;
use App\Models\PlanInstitucional;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PlanInstitucionalController extends Controller
{
    /**
     * Mostrar el listado de planes institucionales.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $estado = $request->get('estado');

        $planes = PlanInstitucional::with([
            'entidad',
            'objetivosPnd',
            'objetivosOds',
            'indicadores',
            'seguimientos',
        ])
        ->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('periodo', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%")
                    ->orWhere('responsable', 'like', "%{$buscar}%")
                    ->orWhereHas('entidad', function ($entidadQuery) use ($buscar) {
                        $entidadQuery->where(function ($subquery) use ($buscar) {
                            $subquery
                                ->where('nombre', 'like', "%{$buscar}%")
                                ->orWhere(
                                    'codigo_institucional',
                                    'like',
                                    "%{$buscar}%"
                                );
                        });
                    })
                    ->orWhereHas('objetivosPnd', function ($pndQuery) use ($buscar) {
                        $pndQuery->where(function ($subquery) use ($buscar) {
                            $subquery
                                ->where('codigo', 'like', "%{$buscar}%")
                                ->orWhere('nombre', 'like', "%{$buscar}%");
                        });
                    })
                    ->orWhereHas('objetivosOds', function ($odsQuery) use ($buscar) {
                        $odsQuery->where(function ($subquery) use ($buscar) {
                            $subquery
                                ->where('codigo', 'like', "%{$buscar}%")
                                ->orWhere('nombre', 'like', "%{$buscar}%");
                        });
                    });
            });
        })
        ->when($estado, function ($query, $estado) {
            $query->where('estado', $estado);
        })
        ->when($request->filled('entidad_publica_id'),fn($q)=>$q->where('entidad_publica_id',$request->entidad_publica_id))
        ->when($request->filled('periodo'),fn($q)=>$q->where('periodo',$request->periodo))
        ->orderByDesc('id')
        ;

        if ($request->filled('formato')) {
            return \App\Services\ExportacionInstitucional::consulta($request, 'planes', $planes);
        }
        $planes = $planes->paginate(10)->withQueryString();

        return view('planes.index', compact(
            'planes',
            'buscar',
            'estado'
        ) + ['opcionesEntidades'=>EntidadPublica::orderBy('nombre')->pluck('nombre','id'),'opcionesPeriodos'=>\App\Services\OpcionesFiltros::valores(PlanInstitucional::query(),'periodo')]);
    }
    /**
 * Descargar el expediente completo del plan institucional en PDF.
 */
public function descargarPdf(PlanInstitucional $plane)
{
    $plane->load([
        'entidad',
        'objetivosPnd',
        'objetivosOds',
        'indicadores.objetivosPnd',
        'indicadores.objetivosOds',
        'seguimientos',
    ]);

    $totalIndicadores = $plane->indicadores->count();
    $totalSeguimientos = $plane->seguimientos->count();

    $cumplimientoPromedio = $totalIndicadores > 0
        ? round(
            $plane->indicadores->avg(function ($indicador) {
                return $indicador->porcentajeCumplimiento();
            }),
            2
        )
        : 0;

    $avanceFisicoPromedio = round(
        $plane->seguimientos->avg('avance_fisico') ?? 0,
        2
    );

    $avanceFinancieroPromedio = round(
        $plane->seguimientos->avg('avance_financiero') ?? 0,
        2
    );

    $nombreArchivo = 'plan_institucional_'
        . str($plane->nombre)->slug('_')
        . '.pdf';

    $pdf = Pdf::loadView('planes.pdf', [
        'plan' => $plane,
        'totalIndicadores' => $totalIndicadores,
        'totalSeguimientos' => $totalSeguimientos,
        'cumplimientoPromedio' => $cumplimientoPromedio,
        'avanceFisicoPromedio' => $avanceFisicoPromedio,
        'avanceFinancieroPromedio' => $avanceFinancieroPromedio,
    ]);

    $pdf->setPaper('a4', 'portrait');

    return $pdf->download($nombreArchivo);
}

    /**
     * Mostrar el formulario de creación.
     */
    public function create()
    {
        $entidades = EntidadPublica::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $objetivosPnd = ObjetivoPnd::where('estado', true)
            ->orderBy('codigo')
            ->get();

        $objetivosOds = ObjetivoOds::where('estado', true)
            ->orderBy('codigo')
            ->get();

        return view('planes.create', compact(
            'entidades',
            'objetivosPnd',
            'objetivosOds'
        ));
    }

    /**
     * Guardar un nuevo plan institucional.
     */
    public function store(Request $request)
    {
        $datos = $this->validarPlan($request);

        DB::transaction(function () use ($request, $datos) {
            unset(
                $datos['objetivos_pnd'],
                $datos['objetivos_ods'],
                $datos['archivo']
            );

            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                $ruta = $archivo->store('planes', 'public');

                $datos['archivo_nombre'] =
                    $archivo->getClientOriginalName();

                $datos['archivo_path'] = $ruta;

                $datos['archivo_tipo'] =
                    $archivo->getClientOriginalExtension();
            }

            $plan = PlanInstitucional::create($datos);

            $plan->objetivosPnd()->sync(
                $request->input('objetivos_pnd', [])
            );

            $plan->objetivosOds()->sync(
                $request->input('objetivos_ods', [])
            );

            if (class_exists(AuditoriaService::class)) {
                AuditoriaService::registrar(
                    'CREAR',
                    'Planes Institucionales',
                    'Se registró el plan institucional: ' . $plan->nombre
                );
            }
        });

        return redirect()
            ->route('planes.index')
            ->with(
                'success',
                'Plan institucional registrado correctamente.'
            );
    }

    /**
     * Mostrar el detalle de un plan.
     */
    public function show(Request $request, PlanInstitucional $plane)
    {
        $plane->load([
            'entidad',
            'objetivosPnd',
            'objetivosOds',
            'indicadores.objetivosPnd',
            'indicadores.objetivosOds',
            'seguimientos',
        ]);

        if ($request->filled('formato')) {
            return \App\Services\ExportacionInstitucional::ficha($request, 'planes', $plane);
        }
        return view('planes.show', [
            'plan' => $plane,
        ]);
    }
    public function pdf(PlanInstitucional $plane)
{
    $plane->load([
        'entidad',
        'objetivosPnd',
        'objetivosOds',
        'indicadores',
        'seguimientos',
    ]);

    $totalIndicadores = $plane->indicadores->count();

    $cumplimientoPromedio = $totalIndicadores > 0
        ? round(
            $plane->indicadores
                ->avg(fn ($indicador) => $indicador->porcentajeCumplimiento()),
            2
        )
        : 0;

    $totalSeguimientos = $plane->seguimientos->count();

    $avanceFisicoPromedio = $totalSeguimientos > 0
        ? round($plane->seguimientos->avg('avance_fisico'), 2)
        : 0;

    $avanceFinancieroPromedio = $totalSeguimientos > 0
        ? round($plane->seguimientos->avg('avance_financiero'), 2)
        : 0;

    $plan = $plane;

    return Pdf::loadView('planes.pdf', compact(
        'plan',
        'totalIndicadores',
        'cumplimientoPromedio',
        'totalSeguimientos',
        'avanceFisicoPromedio',
        'avanceFinancieroPromedio'
    ))
        ->setPaper('a4', 'portrait')
        ->download(
            'plan_institucional_' . $plan->id . '.pdf'
        );
}
    /**
     * Mostrar el formulario de edición.
     */
    public function edit(PlanInstitucional $plane)
    {
        $plane->load([
            'entidad',
            'objetivosPnd',
            'objetivosOds',
            'indicadores',
        ]);

        $entidades = EntidadPublica::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $objetivosPnd = ObjetivoPnd::where('estado', true)
            ->orderBy('codigo')
            ->get();

        $objetivosOds = ObjetivoOds::where('estado', true)
            ->orderBy('codigo')
            ->get();

        return view('planes.edit', [
            'plan' => $plane,
            'entidades' => $entidades,
            'objetivosPnd' => $objetivosPnd,
            'objetivosOds' => $objetivosOds,
        ]);
    }

    /**
     * Actualizar un plan institucional.
     */
    public function update(
        Request $request,
        PlanInstitucional $plane
    ) {
        $datos = $this->validarPlan($request);

        DB::transaction(function () use ($request, $plane, $datos) {
            unset(
                $datos['objetivos_pnd'],
                $datos['objetivos_ods'],
                $datos['archivo']
            );

            /*
            |--------------------------------------------------------------------------
            | Reemplazar archivo cuando se cargue uno nuevo
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('archivo')) {
                if (
                    !empty($plane->archivo_path)
                    && Storage::disk('public')->exists($plane->archivo_path)
                ) {
                    Storage::disk('public')->delete(
                        $plane->archivo_path
                    );
                }

                $archivo = $request->file('archivo');
                $ruta = $archivo->store('planes', 'public');

                $datos['archivo_nombre'] =
                    $archivo->getClientOriginalName();

                $datos['archivo_path'] = $ruta;

                $datos['archivo_tipo'] =
                    $archivo->getClientOriginalExtension();
            }

            /*
            |--------------------------------------------------------------------------
            | Actualizar datos generales
            |--------------------------------------------------------------------------
            */

            abort_if((int)$datos['entidad_publica_id'] !== (int)$plane->entidad_publica_id && (\App\Models\Proyecto::where('plan_institucional_id',$plane->id)->exists() || \App\Models\ObjetivoEstrategico::where('plan_institucional_id',$plane->id)->exists() || \App\Models\ActividadPoa::where('plan_institucional_id',$plane->id)->exists()),422,'No puede cambiar la entidad de un plan con registros vinculados.');
            $plane->update($datos);

            /*
            |--------------------------------------------------------------------------
            | Actualizar relaciones PND y ODS del plan
            |--------------------------------------------------------------------------
            */

            $plane->objetivosPnd()->sync(
                $request->input('objetivos_pnd', [])
            );

            $plane->objetivosOds()->sync(
                $request->input('objetivos_ods', [])
            );

            /*
            |--------------------------------------------------------------------------
            | Sincronizar objetivos de los indicadores asociados
            |--------------------------------------------------------------------------
            | Cada indicador hereda la unión de PND y ODS pertenecientes a
            | todos los planes institucionales con los que está relacionado.
            */

            $plane->load('indicadores');

            foreach ($plane->indicadores as $indicador) {
                $indicador->sincronizarObjetivosDesdePlanes();
            }

            if (class_exists(AuditoriaService::class)) {
                AuditoriaService::registrar(
                    'ACTUALIZAR',
                    'Planes Institucionales',
                    'Se actualizó el plan institucional: ' . $plane->nombre
                );
            }
        });

        return redirect()
            ->route('planes.index')
            ->with(
                'success',
                'Plan institucional e indicadores asociados actualizados correctamente.'
            );
    }

    /**
     * Eliminar un plan institucional.
     */
    public function destroy(PlanInstitucional $plane)
    {
        DB::transaction(function () use ($plane) {
            /*
            |--------------------------------------------------------------------------
            | Conservar los indicadores relacionados antes de desvincularlos
            |--------------------------------------------------------------------------
            */

            $indicadores = $plane->indicadores()->get();

            /*
            |--------------------------------------------------------------------------
            | Eliminar archivo físico
            |--------------------------------------------------------------------------
            */

            if (
                !empty($plane->archivo_path)
                && Storage::disk('public')->exists($plane->archivo_path)
            ) {
                Storage::disk('public')->delete(
                    $plane->archivo_path
                );
            }

            $nombrePlan = $plane->nombre;

            /*
            |--------------------------------------------------------------------------
            | Desvincular relaciones muchos a muchos
            |--------------------------------------------------------------------------
            */

            $plane->objetivosPnd()->detach();
            $plane->objetivosOds()->detach();
            $plane->indicadores()->detach();

            /*
            |--------------------------------------------------------------------------
            | Eliminar plan
            |--------------------------------------------------------------------------
            */

            $plane->delete();

            /*
            |--------------------------------------------------------------------------
            | Recalcular objetivos de indicadores que permanecen vinculados
            | a otros planes
            |--------------------------------------------------------------------------
            */

            foreach ($indicadores as $indicador) {
                $indicador->sincronizarObjetivosDesdePlanes();
            }

            if (class_exists(AuditoriaService::class)) {
                AuditoriaService::registrar(
                    'ELIMINAR',
                    'Planes Institucionales',
                    'Se eliminó el plan institucional: ' . $nombrePlan
                );
            }
        });

        return redirect()
            ->route('planes.index')
            ->with(
                'success',
                'Plan institucional eliminado correctamente.'
            );
    }

    /**
     * Validaciones para creación y actualización.
     */
    private function validarPlan(Request $request): array
    {
        return $request->validate([
            /*
            |--------------------------------------------------------------------------
            | Información general
            |--------------------------------------------------------------------------
            */

            'entidad_publica_id' => [
                'required',
                'exists:entidades_publicas,id',
            ],

            'nombre' => [
                'required',
                'string',
                'max:255',
            ],

            'periodo' => [
                'required',
                'string',
                'max:50',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'estado' => [
                'required',
                'string',
                'max:50',
                'in:Borrador,En revisión,Observado,Aprobado,Rechazado',
            ],

            /*
            |--------------------------------------------------------------------------
            | Alineación estratégica
            |--------------------------------------------------------------------------
            */

            'objetivos_pnd' => [
                'nullable',
                'array',
            ],

            'objetivos_pnd.*' => [
                'integer',
                'exists:objetivos_pnd,id',
            ],

            'objetivos_ods' => [
                'nullable',
                'array',
            ],

            'objetivos_ods.*' => [
                'integer',
                'exists:objetivos_ods,id',
            ],

            'politica_publica' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_nacional' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Responsables
            |--------------------------------------------------------------------------
            */

            'responsable' => [
                'nullable',
                'string',
                'max:255',
            ],

            'cargo_responsable' => [
                'nullable',
                'string',
                'max:255',
            ],

            'correo_responsable' => [
                'nullable',
                'email',
                'max:255',
            ],

            'unidad_administrativa' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Revisión y documentación
            |--------------------------------------------------------------------------
            */

            'observaciones' => [
                'nullable',
                'string',
            ],

            'archivo' => [
                'nullable',
                'file',
                'mimes:pdf,xlsx',
                'max:5120',
            ],
        ]);
    }
}
