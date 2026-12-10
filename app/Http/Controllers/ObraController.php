<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Obra;
use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ObraController extends Controller
{
    private const ESTADOS = ['Programada', 'En ejecución', 'Suspendida', 'Finalizada'];

    private function autorizar(Request $request, string $permiso): void
    {
        \App\Services\AccesoV2::permiso($request->user(),'obras.' . $permiso);
    }

    private function esGlobal(Request $request): bool
    {
        return \App\Services\AccesoV2::global($request->user());
    }

    private function proyectosPermitidos(Request $request): Builder
    {
        $query = Proyecto::query();
        if (!$this->esGlobal($request)) {
            abort_unless($request->user()->entidad_publica_id, 403);
            $query->where('entidad_publica_id', $request->user()->entidad_publica_id);
        }
        return $query;
    }

    private function obrasPermitidas(Request $request): Builder
    {
        return Obra::query()->whereHas('proyecto', function ($query) use ($request) {
            if (!$this->esGlobal($request)) {
                abort_unless($request->user()->entidad_publica_id, 403);
                $query->where('entidad_publica_id', $request->user()->entidad_publica_id);
            }
        });
    }

    private function verificarObra(Request $request, Obra $obra): void
    {
        if (!$this->esGlobal($request)) {
            abort_unless(
                (int) $obra->proyecto?->entidad_publica_id === (int) $request->user()->entidad_publica_id,
                403
            );
        }
    }

    private function datos(Request $request, ?Obra $obra = null): array
    {
        return [
            'proyectos' => $this->proyectosPermitidos($request)->with('entidad')->orderBy('nombre')->get(),
            'estados' => self::ESTADOS,
            'obra' => $obra,
        ];
    }

    private function validar(Request $request, ?Obra $obra = null): array
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:50', Rule::unique('obras', 'codigo')->ignore($obra?->id)],
            'proyecto_id' => ['required', 'integer', Rule::exists('proyectos', 'id')],
            'nombre' => ['required', 'string', 'max:255'],
            'ubicacion' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'presupuesto' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'monto_ejecutado' => ['required', 'numeric', 'min:0', 'lte:presupuesto'],
            'porcentaje_avance' => ['required', 'numeric', 'between:0,100'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'estado' => ['required', Rule::in(self::ESTADOS)],
            'observaciones' => ['nullable', 'string'],
        ]);

        abort_unless(
            $this->proyectosPermitidos($request)->whereKey($data['proyecto_id'])->exists(),
            403,
            'No puede asociar una obra a un proyecto de otra entidad.'
        );

        return $data;
    }

    private function auditar(Request $request, string $accion, Obra $obra): void
    {
        Auditoria::create([
            'user_id' => $request->user()->id,
            'accion' => $accion,
            'modulo' => 'Obras',
            'descripcion' => "Obra {$obra->codigo}: {$obra->nombre}",
            'ip' => $request->ip(),
        ]);
    }

    public function index(Request $request)
    {
        $this->autorizar($request, 'ver');
        $base = $this->obrasPermitidas($request);
        $total = (clone $base)->count();
        $programadas = (clone $base)->where('estado', 'Programada')->count();
        $ejecucion = (clone $base)->where('estado', 'En ejecución')->count();
        $finalizadas = (clone $base)->where('estado', 'Finalizada')->count();

        $buscar = trim((string) $request->query('buscar', ''));
        $estado = $request->query('estado');
        $proyectoId = $request->query('proyecto_id');

        $obras = $base->with(['proyecto.entidad'])
            ->when($buscar !== '', fn ($q) => $q->where(function ($sub) use ($buscar) {
                $sub->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('nombre', 'like', "%{$buscar}%")
                    ->orWhere('ubicacion', 'like', "%{$buscar}%")
                    ->orWhereHas('proyecto', fn ($p) => $p->where('nombre', 'like', "%{$buscar}%"));
            }))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->when($proyectoId, fn ($q) => $q->where('proyecto_id', $proyectoId))
            ->orderByDesc('id');

        if ($request->filled('formato')) {
            return \App\Services\ExportacionInstitucional::consulta($request, 'obras', $obras);
        }
        $obras = $obras->paginate(10)->withQueryString();

        return view('obras.index', [
            'obras' => $obras, 'total' => $total, 'programadas' => $programadas,
            'ejecucion' => $ejecucion, 'finalizadas' => $finalizadas,
            'proyectos' => $this->proyectosPermitidos($request)->with('entidad')->orderBy('nombre')->get(),
            'estados' => self::ESTADOS,
        ]);
    }

    public function create(Request $request)
    {
        $this->autorizar($request, 'crear');
        return view('obras.create', $this->datos($request));
    }

    public function store(Request $request)
    {
        $this->autorizar($request, 'crear');
        $datos = $this->validar($request);
        DB::transaction(function () use ($request, $datos) {
            $obra = Obra::create($datos);
            $this->auditar($request, 'CREAR', $obra);
        });
        return redirect()->route('obras.index')->with('success', 'Obra registrada correctamente.');
    }

    public function show(Request $request, Obra $obra)
    {
        $this->autorizar($request, 'ver');
        $this->verificarObra($request, $obra);
        $obra->load('proyecto.entidad');
        if ($request->filled('formato')) {
            return \App\Services\ExportacionInstitucional::ficha($request, 'obras', $obra);
        }
        return view('obras.show', compact('obra'));
    }

    public function edit(Request $request, Obra $obra)
    {
        $this->autorizar($request, 'editar');
        $this->verificarObra($request, $obra);
        return view('obras.edit', $this->datos($request, $obra));
    }

    public function update(Request $request, Obra $obra)
    {
        $this->autorizar($request, 'editar');
        $this->verificarObra($request, $obra);
        abort_if($obra->estado === 'Finalizada', 403, 'La obra finalizada no puede editarse.');
        $datos = $this->validar($request, $obra);
        DB::transaction(function () use ($request, $obra, $datos) {
            $obra->update($datos);
            $this->auditar($request, 'ACTUALIZAR', $obra);
        });
        return redirect()->route('obras.index')->with('success', 'Obra actualizada correctamente.');
    }

    public function destroy(Request $request, Obra $obra)
    {
        $this->autorizar($request, 'eliminar');
        $this->verificarObra($request, $obra);
        abort_if($obra->estado !== 'Programada', 403, 'Solo se pueden eliminar obras programadas.');
        DB::transaction(function () use ($request, $obra) {
            $this->auditar($request, 'ELIMINAR', $obra);
            $obra->delete();
        });
        return redirect()->route('obras.index')->with('success', 'Obra eliminada correctamente.');
    }
}
