<?php

namespace App\Http\Controllers;

use App\Models\PlanInstitucional;
use App\Models\Seguimiento;
use Illuminate\Http\Request;

class SeguimientoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $riesgo = $request->get('riesgo');
        $estado = $request->get('estado');

        $seguimientos = Seguimiento::with([
            'plan.entidad',
            'plan.indicadores',
            'plan.objetivosPnd',
            'plan.objetivosOds',
        ])
        ->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('responsable', 'like', "%{$buscar}%")
                    ->orWhere('periodo_evaluado', 'like', "%{$buscar}%")
                    ->orWhere('observaciones', 'like', "%{$buscar}%")
                    ->orWhereHas('plan', fn ($plan) => $plan->where('nombre', 'like', "%{$buscar}%"))
                    ->orWhereHas('plan.entidad', fn ($entidad) => $entidad->where('nombre', 'like', "%{$buscar}%"));
            });
        })
        ->when($riesgo, fn ($query, $riesgo) => $query->where('riesgo', $riesgo))
        ->when($estado, fn ($query, $estado) => $query->where('estado', $estado))
        ->orderByDesc('fecha_reporte')
        ->paginate(10)
        ->withQueryString();

        return view('seguimientos.index', compact('seguimientos', 'buscar', 'riesgo', 'estado'));
    }

    public function create()
    {
        $planes = PlanInstitucional::with(['entidad', 'objetivosPnd', 'objetivosOds'])
            ->orderBy('nombre')->get();
        return view('seguimientos.create', compact('planes'));
    }

    public function store(Request $request)
    {
        Seguimiento::create($this->validar($request));
        return redirect()->route('seguimientos.index')
            ->with('success', 'Seguimiento registrado correctamente.');
    }

    public function show(Seguimiento $seguimiento)
    {
        $seguimiento->load(['plan.entidad', 'plan.indicadores', 'plan.objetivosPnd', 'plan.objetivosOds']);
        return view('seguimientos.show', compact('seguimiento'));
    }

    public function edit(Seguimiento $seguimiento)
    {
        $planes = PlanInstitucional::with(['entidad', 'objetivosPnd', 'objetivosOds'])
            ->orderBy('nombre')->get();
        $seguimiento->load(['plan.entidad', 'plan.indicadores', 'plan.objetivosPnd', 'plan.objetivosOds']);
        return view('seguimientos.edit', compact('seguimiento', 'planes'));
    }

    public function update(Request $request, Seguimiento $seguimiento)
    {
        $seguimiento->update($this->validar($request));
        return redirect()->route('seguimientos.index')
            ->with('success', 'Seguimiento actualizado correctamente.');
    }

    public function destroy(Seguimiento $seguimiento)
    {
        $seguimiento->delete();
        return redirect()->route('seguimientos.index')
            ->with('success', 'Seguimiento eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'plan_institucional_id' => 'required|exists:planes_institucionales,id',
            'fecha_reporte' => 'required|date',
            'avance_fisico' => 'required|numeric|min:0|max:100',
            'avance_financiero' => 'required|numeric|min:0|max:100',
            'riesgo' => 'required|max:50',
            'estado' => 'required|max:50',
            'observaciones' => 'nullable',
            'periodo_evaluado' => 'nullable|max:100',
            'resultado_obtenido' => 'nullable',
            'analisis_tecnico' => 'nullable',
            'nivel_alerta' => 'nullable|max:50',
            'causa_desviacion' => 'nullable',
            'accion_correctiva' => 'nullable',
            'fecha_compromiso' => 'nullable|date',
            'responsable' => 'nullable|max:255',
            'cargo_responsable' => 'nullable|max:255',
            'correo_responsable' => 'nullable|email|max:255',
        ]);
    }
}
