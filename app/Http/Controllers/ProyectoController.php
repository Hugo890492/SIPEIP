<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\EntidadPublica;
use App\Models\ObjetivoOds;
use App\Models\ObjetivoPnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProyectoController extends Controller
{
    private const ESTADOS = [
        'En formulación', 'En revisión', 'Aprobado', 'En ejecución', 'Finalizado', 'Observado',
    ];

    private function permiso(Request $request, string $accion): void
    {
        \App\Services\AccesoV2::permiso($request->user(),'proyectos.' . $accion);
    }

    private function puedeConsultarTodas(Request $request): bool
    {
        return \App\Services\AccesoV2::global($request->user());
    }

    private function consultaVisible(Request $request): Builder
    {
        $consulta = Proyecto::query();
        if (!$this->puedeConsultarTodas($request)) {
            // Sin entidad asignada no se puede consultar proyectos institucionales.
            abort_if(!$request->user()->entidad_publica_id, 403);
            $consulta->where('entidad_publica_id', $request->user()->entidad_publica_id);
        }
        return $consulta;
    }

    private function comprobarProyecto(Request $request, Proyecto $proyecto): void
    {
        if (!$this->puedeConsultarTodas($request)) {
            abort_unless(
                (int) $proyecto->entidad_publica_id === (int) $request->user()->entidad_publica_id,
                403
            );
        }
    }

    private function datosFormulario(Request $request): array
    {
        $entidades = EntidadPublica::where('estado', true)->orderBy('nombre');
        $planes = PlanInstitucional::with('entidad')->orderBy('nombre');

        if (!$this->puedeConsultarTodas($request)) {
            $id = $request->user()->entidad_publica_id;
            abort_if(!$id, 403);
            $entidades->whereKey($id);
            $planes->where('entidad_publica_id', $id);
        }

        return [
            'entidades' => $entidades->get(),
            'planes' => $planes->get(),
            'estados' => self::ESTADOS,
        ];
    }

    private function validar(Request $request, ?Proyecto $proyecto = null): array
    {
        $datos = $request->validate([
            'codigo' => [
                'required', 'string', 'max:50',
                Rule::unique('proyectos', 'codigo')->ignore($proyecto?->id),
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'entidad_publica_id' => ['required', 'integer', Rule::exists('entidades_publicas', 'id')],
            'plan_institucional_id' => [
                'required', 'integer', Rule::exists('planes_institucionales', 'id')
                    ->where('entidad_publica_id', $request->input('entidad_publica_id')),
            ],
            'responsable' => ['nullable', 'string', 'max:255'],
            'beneficiarios' => ['nullable', 'string'],
            'actividades' => ['nullable', 'string'],
            'presupuesto' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'estado' => ['required', Rule::in(self::ESTADOS)],
        ], [
            'plan_institucional_id.exists' => 'El plan institucional debe pertenecer a la entidad seleccionada.',
        ]);

        if (!$this->puedeConsultarTodas($request)) {
            abort_unless(
                (int) $datos['entidad_publica_id'] === (int) $request->user()->entidad_publica_id,
                403
            );
        }

        return $datos;
    }

    private function auditar(Request $request, string $accion, Proyecto $proyecto): void
    {
        Auditoria::create([
            'user_id' => $request->user()->id,
            'accion' => $accion,
            'modulo' => 'Proyectos',
            'descripcion' => "Proyecto {$proyecto->codigo}: {$proyecto->nombre}",
            'ip' => $request->ip(),
        ]);
    }

    public function index(Request $request)
    {
        $this->permiso($request, 'ver');

        $base = $this->consultaVisible($request);
        $totalProyectos = (clone $base)->count();
        $enFormulacion = (clone $base)->where('estado', 'En formulación')->count();
        $enRevision = (clone $base)->where('estado', 'En revisión')->count();
        $enEjecucion = (clone $base)->where('estado', 'En ejecución')->count();

        $buscar = trim((string) $request->query('buscar', ''));
        $estado = $request->query('estado');
        $entidad = $request->query('entidad_publica_id');
        $pnd = $request->query('objetivo_pnd');
        $ods = $request->query('objetivo_ods');

        $proyectos = $base->with(['entidad', 'plan.objetivosPnd', 'plan.objetivosOds'])
            ->when($buscar, fn ($q) => $q->where(function ($sub) use ($buscar) {
                $sub->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('nombre', 'like', "%{$buscar}%")
                    ->orWhere('responsable', 'like', "%{$buscar}%")
                    ->orWhereHas('plan', fn ($p) => $p->where('nombre', 'like', "%{$buscar}%"))
                    ->orWhereHas('entidad', fn ($e) => $e->where('nombre', 'like', "%{$buscar}%"));
            }))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->when($entidad, fn ($q) => $q->where('entidad_publica_id', $entidad))
            ->when($request->filled('plan_institucional_id'),fn($q)=>$q->where('plan_institucional_id',$request->plan_institucional_id))
            ->when($pnd, fn ($q) => $q->whereHas('plan.objetivosPnd', fn ($s) => $s->whereKey($pnd)))
            ->when($ods, fn ($q) => $q->whereHas('plan.objetivosOds', fn ($s) => $s->whereKey($ods)))
            ->latest('id')
            ;

        if ($request->filled('formato')) {
            return \App\Services\ExportacionInstitucional::consulta($request, 'proyectos', $proyectos);
        }
        $proyectos = $proyectos->paginate(10)->withQueryString();

        return view('proyectos.index', array_merge($this->datosFormulario($request), [
            'proyectos' => $proyectos,
            'totalProyectos' => $totalProyectos,
            'enFormulacion' => $enFormulacion,
            'enRevision' => $enRevision,
            'enEjecucion' => $enEjecucion,
            'objetivosPnd' => ObjetivoPnd::orderBy('codigo')->get(),
            'objetivosOds' => ObjetivoOds::orderBy('codigo')->get(),
        ]));
    }

    public function create(Request $request)
    {
        $this->permiso($request, 'crear');
        return view('proyectos.create', $this->datosFormulario($request));
    }

    public function store(Request $request)
    {
        $this->permiso($request, 'crear');
        $datos = $this->validar($request);
        DB::transaction(function () use ($request, $datos) {
            $proyecto = Proyecto::create($datos);
            $this->auditar($request, 'CREAR', $proyecto);
        });
        return redirect()->route('proyectos.index')->with('success', 'Proyecto registrado correctamente.');
    }

    public function show(Request $request, Proyecto $proyecto)
    {
        $this->permiso($request, 'ver');
        $this->comprobarProyecto($request, $proyecto);
        $proyecto->load(['entidad', 'plan.objetivosPnd', 'plan.objetivosOds']);
        $proyecto->load('objetivos.pnd','objetivos.ods');
        if ($request->filled('formato')) {
            return \App\Services\ExportacionInstitucional::ficha($request, 'proyectos', $proyecto);
        }
        $oeisDisponibles = \App\Models\ObjetivoEstrategico::where('plan_institucional_id',$proyecto->plan_institucional_id)->where('activo',true)->get();
        return view('proyectos.show', compact('proyecto','oeisDisponibles'));
    }

    public function edit(Request $request, Proyecto $proyecto)
    {
        $this->permiso($request, 'editar');
        $this->comprobarProyecto($request, $proyecto);
        return view('proyectos.edit', array_merge($this->datosFormulario($request), compact('proyecto')));
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $this->permiso($request, 'editar');
        $this->comprobarProyecto($request, $proyecto);
        $datos = $this->validar($request, $proyecto);
        DB::transaction(function () use ($request, $proyecto, $datos) {
            if ($proyecto->objetivos()->exists() || $proyecto->foda()->exists() || \App\Models\Obra::where('proyecto_id',$proyecto->id)->exists() || \App\Models\ActividadPoa::where('proyecto_id',$proyecto->id)->exists()) { abort_if((int)$datos['plan_institucional_id'] !== (int)$proyecto->plan_institucional_id || (int)$datos['entidad_publica_id'] !== (int)$proyecto->entidad_publica_id,422,'No se puede cambiar la entidad o plan con registros vinculados.'); }
            $proyecto->update($datos);
            $this->auditar($request, 'ACTUALIZAR', $proyecto);
        });
        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Request $request, Proyecto $proyecto)
    {
        $this->permiso($request, 'eliminar');
        $this->comprobarProyecto($request, $proyecto);
        // Evitar eliminar proyectos aprobados o en ejecución; requieren trámite institucional.
        abort_if(in_array($proyecto->estado, ['Aprobado', 'En ejecución', 'Finalizado'], true), 403,
            'No puede eliminarse un proyecto aprobado, en ejecución o finalizado.');
        DB::transaction(function () use ($request, $proyecto) {
            $this->auditar($request, 'ELIMINAR', $proyecto);
            abort_if($proyecto->foda()->exists() || \App\Models\Obra::where('proyecto_id',$proyecto->id)->exists() || \App\Models\ActividadPoa::where('proyecto_id',$proyecto->id)->exists() || \Illuminate\Support\Facades\DB::table('pai_proyecto')->where('proyecto_id',$proyecto->id)->exists(),422,'El proyecto tiene registros vinculados.');
            $proyecto->delete();
        });
        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente.');
    }
}
