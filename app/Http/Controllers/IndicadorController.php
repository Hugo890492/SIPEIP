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
    'planes.entidad',
    'objetivosPnd',
    'objetivosOds',
])
->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('nombre', 'like', "%{$buscar}%")
                    ->orWhere('responsable', 'like', "%{$buscar}%")

                    ->orWhereHas('planes', function ($planQuery) use ($buscar) {
                        $planQuery->where('nombre', 'like', "%{$buscar}%");
                    })

                    ->orWhereHas('planes.entidad', function ($entidadQuery) use ($buscar) {
                        $entidadQuery->where('nombre', 'like', "%{$buscar}%");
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
        ->when($tipo, function ($query, $tipo) {
            $query->where('tipo_indicador', $tipo);
        })
        ->when($pnd, function ($query, $pnd) {
            $query->whereHas('objetivosPnd', function ($pndQuery) use ($pnd) {
                $pndQuery->where('objetivos_pnd.id', $pnd);
            });
        })
        ->when($ods, function ($query, $ods) {
            $query->whereHas('objetivosOds', function ($odsQuery) use ($ods) {
                $odsQuery->where('objetivos_ods.id', $ods);
            });
        });

        $todos = Indicador::all();
        $totalIndicadores = $todos->count();
        $cumplidos = $todos->filter(fn ($i) => $i->estadoCumplimiento() === 'Cumplido')->count();
        $enSeguimiento = $todos->filter(fn ($i) => $i->estadoCumplimiento() === 'En seguimiento')->count();
        $criticos = $todos->filter(fn ($i) => $i->estadoCumplimiento() === 'Crítico')->count();

        $query->when($request->filled('plan_institucional_id'),fn($q)=>$q->whereHas('planes',fn($p)=>$p->whereKey($request->plan_institucional_id)));
        $indicadores = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $objetivosPnd = ObjetivoPnd::where('estado', true)->orderBy('codigo')->get();
        $objetivosOds = ObjetivoOds::where('estado', true)->orderBy('codigo')->get();

        return view('indicadores.index', compact(
            'indicadores', 'buscar', 'tipo', 'pnd', 'ods',
            'totalIndicadores', 'cumplidos', 'enSeguimiento', 'criticos',
            'objetivosPnd', 'objetivosOds'
        ) + ['opcionesPlanes'=>PlanInstitucional::orderBy('nombre')->pluck('nombre','id'),'tiposFiltro'=>array_values(array_unique(array_merge(['Estratégico','Gestión','Resultado','Impacto','Operativo'],array_values(\App\Services\OpcionesFiltros::valores(Indicador::query(),'tipo_indicador')))))]);
    }

    public function create()
            {
            $planes = PlanInstitucional::with([
                'entidad',
                'objetivosPnd',
                'objetivosOds',
            ])
            ->orderBy('nombre')
            ->get();

            $objetivosPnd = ObjetivoPnd::where('estado', true)
                ->orderBy('codigo')
                ->get();

            $objetivosOds = ObjetivoOds::where('estado', true)
                ->orderBy('codigo')
                ->get();

            return view('indicadores.create', compact(
                'planes',
                'objetivosPnd',
                'objetivosOds'
            ));
        }

    public function store(Request $request)
{
    $datos = $request->validate([
        'codigo' => 'required|max:50|unique:indicadores,codigo',
        'nombre' => 'required|max:255',
        'tipo_indicador' => 'nullable|max:100',
        'linea_base' => 'required|numeric|min:0',
        'meta' => 'required|numeric|min:0',
        'valor_actual' => 'required|numeric|min:0',
        'unidad_medida' => 'nullable|max:50',
        'periodicidad' => 'nullable|max:50',
        'responsable' => 'nullable|max:255',
        'estado' => 'required|boolean',

        'planes' => 'nullable|array',
        'planes.*' => 'integer|exists:planes_institucionales,id',

        'objetivos_pnd' => 'nullable|array',
        'objetivos_pnd.*' => 'integer|exists:objetivos_pnd,id',

        'objetivos_ods' => 'nullable|array',
        'objetivos_ods.*' => 'integer|exists:objetivos_ods,id',
    ]);

    unset(
        $datos['planes'],
        $datos['objetivos_pnd'],
        $datos['objetivos_ods']
    );

    $indicador = Indicador::create($datos);

    $indicador->planes()->sync(
        $request->input('planes', [])
    );

    $indicador->objetivosPnd()->sync(
        $request->input('objetivos_pnd', [])
    );

    $indicador->objetivosOds()->sync(
        $request->input('objetivos_ods', [])
    );

    return redirect()
        ->route('indicadores.index')
        ->with('success', 'Indicador registrado correctamente.');
}

    public function show(Indicador $indicadore)
{
    $indicadore->load([
        'planes.entidad',
        'objetivosPnd',
        'objetivosOds',
    ]);

    return view('indicadores.show', [
        'indicador' => $indicadore,
    ]);
}

    public function edit(Indicador $indicadore)
{
    $indicadore->load([
        'planes.entidad',
        'objetivosPnd',
        'objetivosOds',
    ]);

    $planes = PlanInstitucional::with([
        'entidad',
        'objetivosPnd',
        'objetivosOds',
    ])
    ->orderBy('nombre')
    ->get();

    $objetivosPnd = ObjetivoPnd::where('estado', true)
        ->orderBy('codigo')
        ->get();

    $objetivosOds = ObjetivoOds::where('estado', true)
        ->orderBy('codigo')
        ->get();

    return view('indicadores.edit', [
        'indicador' => $indicadore,
        'planes' => $planes,
        'objetivosPnd' => $objetivosPnd,
        'objetivosOds' => $objetivosOds,
    ]);
}

    public function update(Request $request, Indicador $indicadore)
{
    $datos = $request->validate([
        'codigo' => 'required|max:50|unique:indicadores,codigo,' . $indicadore->id,
        'nombre' => 'required|max:255',
        'tipo_indicador' => 'nullable|max:100',
        'linea_base' => 'required|numeric|min:0',
        'meta' => 'required|numeric|min:0',
        'valor_actual' => 'required|numeric|min:0',
        'unidad_medida' => 'nullable|max:50',
        'periodicidad' => 'nullable|max:50',
        'responsable' => 'nullable|max:255',
        'estado' => 'required|boolean',

        'planes' => 'nullable|array',
        'planes.*' => 'integer|exists:planes_institucionales,id',

        'objetivos_pnd' => 'nullable|array',
        'objetivos_pnd.*' => 'integer|exists:objetivos_pnd,id',

        'objetivos_ods' => 'nullable|array',
        'objetivos_ods.*' => 'integer|exists:objetivos_ods,id',
    ]);

    unset(
        $datos['planes'],
        $datos['objetivos_pnd'],
        $datos['objetivos_ods']
    );

    $indicadore->update($datos);

    $indicadore->planes()->sync(
        $request->input('planes', [])
    );

    $indicadore->objetivosPnd()->sync(
        $request->input('objetivos_pnd', [])
    );

    $indicadore->objetivosOds()->sync(
        $request->input('objetivos_ods', [])
    );

    return redirect()
        ->route('indicadores.index')
        ->with('success', 'Indicador actualizado correctamente.');
}

    public function destroy(Indicador $indicadore)
    {
        $indicadore->delete();
        return redirect()->route('indicadores.index')
            ->with('success', 'Indicador eliminado correctamente.');
    }

    private function validar(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'plan_institucional_id' => 'required|exists:planes_institucionales,id',
            'codigo' => 'required|max:50|unique:indicadores,codigo' . ($id ? ',' . $id : ''),
            'nombre' => 'required|max:255',
            'tipo_indicador' => 'nullable|max:100',
            'linea_base' => 'required|numeric|min:0',
            'meta' => 'required|numeric|min:0',
            'valor_actual' => 'required|numeric|min:0',
            'unidad_medida' => 'nullable|max:50',
            'periodicidad' => 'nullable|max:50',
            'responsable' => 'nullable|max:255',
            'estado' => 'required|boolean',
        ]);
    }
}
