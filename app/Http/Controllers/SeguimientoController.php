<?php

namespace App\Http\Controllers;

use App\Models\Seguimiento;
use App\Models\PlanInstitucional;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class SeguimientoController extends Controller
{
    public function index()
    {
        $seguimientos = Seguimiento::with('plan')->orderBy('id', 'desc')->paginate(10);
        return view('seguimientos.index', compact('seguimientos'));
    }

    public function create()
    {
        $planes = PlanInstitucional::orderBy('nombre')->get();
        return view('seguimientos.create', compact('planes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_institucional_id' => 'required|exists:planes_institucionales,id',
            'fecha_reporte' => 'required|date',
            'avance_fisico' => 'required|numeric|min:0|max:100',
            'avance_financiero' => 'required|numeric|min:0|max:100',
            'observaciones' => 'nullable',
            'riesgo' => 'required|max:50',
            'estado' => 'required|max:50',
            'periodo_evaluado'=>'nullable',
            'resultado_obtenido'=>'nullable',
            'analisis_tecnico'=>'nullable',

            'nivel_alerta'=>'nullable',
            'causa_desviacion'=>'nullable',

            'accion_correctiva'=>'nullable',
            'fecha_compromiso'=>'nullable|date',

            'responsable'=>'nullable',
            'cargo_responsable'=>'nullable',
            'correo_responsable'=>'nullable|email',
        ]);

        Seguimiento::create($request->all());

        return redirect()->route('seguimientos.index')
            ->with('success', 'Seguimiento registrado correctamente.');
    }

    public function edit(Seguimiento $seguimiento)
    {
        $planes = PlanInstitucional::orderBy('nombre')->get();

        return view('seguimientos.edit', compact('seguimiento', 'planes'));
    }

    public function update(Request $request, Seguimiento $seguimiento)
    {
        $request->validate([
            'plan_institucional_id' => 'required|exists:planes_institucionales,id',
            'fecha_reporte' => 'required|date',
            'avance_fisico' => 'required|numeric|min:0|max:100',
            'avance_financiero' => 'required|numeric|min:0|max:100',
            'observaciones' => 'nullable',
            'riesgo' => 'required|max:50',
            'estado' => 'required|max:50',
            'periodo_evaluado'=>'nullable',
            'resultado_obtenido'=>'nullable',
            'analisis_tecnico'=>'nullable',

            'nivel_alerta'=>'nullable',
            'causa_desviacion'=>'nullable',

            'accion_correctiva'=>'nullable',
            'fecha_compromiso'=>'nullable|date',

            'responsable'=>'nullable',
            'cargo_responsable'=>'nullable',
            'correo_responsable'=>'nullable|email',
        ]);

        $seguimiento->update($request->all());

        return redirect()->route('seguimientos.index')
            ->with('success', 'Seguimiento actualizado correctamente.');
    }

    public function destroy(Seguimiento $seguimiento)
    {
        $seguimiento->delete();

        return redirect()->route('seguimientos.index')
            ->with('success', 'Seguimiento eliminado correctamente.');
    }
}
