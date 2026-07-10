<?php

namespace App\Http\Controllers;

use App\Models\Indicador;
use App\Models\PlanInstitucional;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class IndicadorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $indicadores = Indicador::with('plan')
            ->when($buscar, function ($query, $buscar) {
                $query->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('nombre', 'like', "%{$buscar}%")
                    ->orWhere('responsable', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('indicadores.index', compact('indicadores', 'buscar'));
    }

    public function create()
    {
        $planes = PlanInstitucional::orderBy('nombre')->get();
        return view('indicadores.create', compact('planes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_institucional_id' => 'required|exists:planes_institucionales,id',
            'codigo' => 'required|max:50|unique:indicadores,codigo',
            'nombre' => 'required|max:255',
            'linea_base' => 'required|numeric|min:0',
            'meta' => 'required|numeric|min:0',
            'valor_actual' => 'required|numeric|min:0',
            'unidad_medida' => 'nullable|max:50',
            'periodicidad' => 'nullable|max:50',
            'responsable' => 'nullable|max:255',
            'objetivo_pnd' => 'nullable|max:255',
'objetivo_ods' => 'nullable|max:255',
            'estado' => 'required|boolean',
        ]);

        Indicador::create($request->all());

        return redirect()->route('indicadores.index')
            ->with('success', 'Indicador registrado correctamente.');
    }

    public function show(Indicador $indicadore)
    {
        $indicadore->load('plan');
        return view('indicadores.show', ['indicador' => $indicadore]);
    }

    public function edit(Indicador $indicadore)
    {
        $planes = PlanInstitucional::orderBy('nombre')->get();

        return view('indicadores.edit', [
            'indicador' => $indicadore,
            'planes' => $planes,
        ]);
    }

    public function update(Request $request, Indicador $indicadore)
    {
        $request->validate([
            'plan_institucional_id' => 'required|exists:planes_institucionales,id',
            'codigo' => 'required|max:50|unique:indicadores,codigo,' . $indicadore->id,
            'nombre' => 'required|max:255',
            'linea_base' => 'required|numeric|min:0',
            'meta' => 'required|numeric|min:0',
            'valor_actual' => 'required|numeric|min:0',
            'unidad_medida' => 'nullable|max:50',
            'periodicidad' => 'nullable|max:50',
            'responsable' => 'nullable|max:255',
            'estado' => 'required|boolean',
            'objetivo_pnd' => 'nullable|max:255',
            'objetivo_ods' => 'nullable|max:255',
        ]);

        $indicadore->update($request->all());

        return redirect()->route('indicadores.index')
            ->with('success', 'Indicador actualizado correctamente.');
    }

    public function destroy(Indicador $indicadore)
    {
        $indicadore->delete();

        return redirect()->route('indicadores.index')
            ->with('success', 'Indicador eliminado correctamente.');
    }
}
