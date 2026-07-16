<?php

namespace App\Http\Controllers;

use App\Models\Indicador;
use App\Models\ObjetivoOds;
use App\Models\ObjetivoPnd;
use App\Models\PlanInstitucional;
use Illuminate\Http\Request;

class IndicadorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $tipo = $request->get('tipo_indicador');
        $pnd = $request->get('objetivo_pnd');
        $ods = $request->get('objetivo_ods');

        $query = Indicador::with([
            'plan',
            'plan.objetivosPnd',
            'plan.objetivosOds',
        ])
        ->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('nombre', 'like', "%{$buscar}%")
                    ->orWhere('responsable', 'like', "%{$buscar}%")
                    ->orWhere('objetivo_pnd', 'like', "%{$buscar}%")
                    ->orWhere('objetivo_ods', 'like', "%{$buscar}%")
                    ->orWhereHas('plan', function ($planQuery) use ($buscar) {
                        $planQuery->where('nombre', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('plan.objetivosPnd', function ($pndQuery) use ($buscar) {
                        $pndQuery->where(function ($subquery) use ($buscar) {
                            $subquery->where('codigo', 'like', "%{$buscar}%")
                                ->orWhere('nombre', 'like', "%{$buscar}%");
                        });
                    })
                    ->orWhereHas('plan.objetivosOds', function ($odsQuery) use ($buscar) {
                        $odsQuery->where(function ($subquery) use ($buscar) {
                            $subquery->where('codigo', 'like', "%{$buscar}%")
                                ->orWhere('nombre', 'like', "%{$buscar}%");
                        });
                    });
            });
        })
        ->when($tipo, function ($query, $tipo) {
            $query->where('tipo_indicador', $tipo);
        })
        ->when($pnd, function ($query, $pnd) {
            $query->whereHas('plan.objetivosPnd', function ($pndQuery) use ($pnd) {
                $pndQuery->where('objetivos_pnd.id', $pnd);
            });
        })
        ->when($ods, function ($query, $ods) {
            $query->whereHas('plan.objetivosOds', function ($odsQuery) use ($ods) {
                $odsQuery->where('objetivos_ods.id', $ods);
            });
        });

        $todosLosIndicadores = Indicador::all();

        $totalIndicadores = $todosLosIndicadores->count();

        $cumplidos = $todosLosIndicadores
            ->filter(function ($indicador) {
                return $indicador->estadoCumplimiento() === 'Cumplido';
            })
            ->count();

        $enSeguimiento = $todosLosIndicadores
            ->filter(function ($indicador) {
                return $indicador->estadoCumplimiento() === 'En seguimiento';
            })
            ->count();

        $criticos = $todosLosIndicadores
            ->filter(function ($indicador) {
                return $indicador->estadoCumplimiento() === 'Crítico';
            })
            ->count();

        $indicadores = $query
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $objetivosPnd = ObjetivoPnd::where('estado', true)
            ->orderBy('codigo')
            ->get();

        $objetivosOds = ObjetivoOds::where('estado', true)
            ->orderBy('codigo')
            ->get();

        return view('indicadores.index', compact(
            'indicadores',
            'buscar',
            'tipo',
            'pnd',
            'ods',
            'totalIndicadores',
            'cumplidos',
            'enSeguimiento',
            'criticos',
            'objetivosPnd',
            'objetivosOds'
        ));
    }

    public function create()
    {
        $planes = PlanInstitucional::with([
            'objetivosPnd',
            'objetivosOds',
        ])
        ->orderBy('nombre')
        ->get();

        return view('indicadores.create', compact('planes'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'plan_institucional_id' => [
                'required',
                'exists:planes_institucionales,id',
            ],
            'codigo' => [
                'required',
                'max:50',
                'unique:indicadores,codigo',
            ],
            'nombre' => [
                'required',
                'max:255',
            ],
            'objetivo_pnd' => [
                'nullable',
                'max:255',
            ],
            'objetivo_ods' => [
                'nullable',
                'max:255',
            ],
            'tipo_indicador' => [
                'nullable',
                'max:100',
            ],
            'linea_base' => [
                'required',
                'numeric',
                'min:0',
            ],
            'meta' => [
                'required',
                'numeric',
                'min:0',
            ],
            'valor_actual' => [
                'required',
                'numeric',
                'min:0',
            ],
            'unidad_medida' => [
                'nullable',
                'max:50',
            ],
            'periodicidad' => [
                'nullable',
                'max:50',
            ],
            'responsable' => [
                'nullable',
                'max:255',
            ],
            'estado' => [
                'required',
                'boolean',
            ],
        ]);

        Indicador::create($datos);

        return redirect()
            ->route('indicadores.index')
            ->with('success', 'Indicador registrado correctamente.');
    }

    public function show(Indicador $indicadore)
    {
        $indicadore->load([
            'plan',
            'plan.objetivosPnd',
            'plan.objetivosOds',
        ]);

        return view('indicadores.show', [
            'indicador' => $indicadore,
        ]);
    }

    public function edit(Indicador $indicadore)
    {
        $planes = PlanInstitucional::with([
            'objetivosPnd',
            'objetivosOds',
        ])
        ->orderBy('nombre')
        ->get();

        $indicadore->load([
            'plan',
            'plan.objetivosPnd',
            'plan.objetivosOds',
        ]);

        return view('indicadores.edit', [
            'indicador' => $indicadore,
            'planes' => $planes,
        ]);
    }

    public function update(Request $request, Indicador $indicadore)
    {
        $datos = $request->validate([
            'plan_institucional_id' => [
                'required',
                'exists:planes_institucionales,id',
            ],
            'codigo' => [
                'required',
                'max:50',
                'unique:indicadores,codigo,' . $indicadore->id,
            ],
            'nombre' => [
                'required',
                'max:255',
            ],
            'objetivo_pnd' => [
                'nullable',
                'max:255',
            ],
            'objetivo_ods' => [
                'nullable',
                'max:255',
            ],
            'tipo_indicador' => [
                'nullable',
                'max:100',
            ],
            'linea_base' => [
                'required',
                'numeric',
                'min:0',
            ],
            'meta' => [
                'required',
                'numeric',
                'min:0',
            ],
            'valor_actual' => [
                'required',
                'numeric',
                'min:0',
            ],
            'unidad_medida' => [
                'nullable',
                'max:50',
            ],
            'periodicidad' => [
                'nullable',
                'max:50',
            ],
            'responsable' => [
                'nullable',
                'max:255',
            ],
            'estado' => [
                'required',
                'boolean',
            ],
        ]);

        $indicadore->update($datos);

        return redirect()
            ->route('indicadores.index')
            ->with('success', 'Indicador actualizado correctamente.');
    }

    public function destroy(Indicador $indicadore)
    {
        $indicadore->delete();

        return redirect()
            ->route('indicadores.index')
            ->with('success', 'Indicador eliminado correctamente.');
    }
}
