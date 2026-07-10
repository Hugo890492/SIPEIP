<?php

namespace App\Http\Controllers;

use App\Models\PlanInstitucional;
use App\Models\EntidadPublica;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlanInstitucionalController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $estado = $request->get('estado');

        $planes = PlanInstitucional::with('entidad')
            ->when($buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('periodo', 'like', "%{$buscar}%");
            })
            ->when($estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('planes.index', compact('planes', 'buscar', 'estado'));
    }

    public function create()
    {
        $entidades = EntidadPublica::where('estado', true)->get();
        return view('planes.create', compact('entidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entidad_publica_id' => 'required|exists:entidades_publicas,id',
            'nombre' => 'required|max:255',
            'periodo' => 'required|max:20',
            'descripcion' => 'nullable',
            'estado' => 'required|max:50',
            'archivo' => 'nullable|file|mimes:pdf,xlsx|max:5120',
            'objetivo_pnd' => 'nullable|max:255',
            'objetivo_ods' => 'nullable|max:255',
            'politica_publica' => 'nullable|max:255',
            'meta_nacional' => 'nullable|max:255',
            'responsable' => 'nullable|max:255',
            'cargo_responsable' => 'nullable|max:255',
            'correo_responsable' => 'nullable|email|max:255',
            'unidad_administrativa' => 'nullable|max:255',
            'observaciones' => 'nullable',
        ]);

        $data = $request->except('archivo');

        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');
            $path = $archivo->store('planes', 'public');

            $data['archivo_nombre'] = $archivo->getClientOriginalName();
            $data['archivo_path'] = $path;
            $data['archivo_tipo'] = $archivo->getClientOriginalExtension();
        }

        $plan = PlanInstitucional::create($data);

        AuditoriaService::registrar(
            'CREAR',
            'Planes Institucionales',
            'Se registró el plan: ' . $plan->nombre
        );

        return redirect()->route('planes.index')
            ->with('success', 'Plan institucional registrado correctamente.');
    }

    public function show(PlanInstitucional $plane)
    {
        $plane->load('entidad');
        return view('planes.show', ['plan' => $plane]);
    }

    public function edit(PlanInstitucional $plane)
    {
        $entidades = EntidadPublica::where('estado', true)->get();

        return view('planes.edit', [
            'plan' => $plane,
            'entidades' => $entidades,
        ]);
    }

    public function update(Request $request, PlanInstitucional $plane)
    {
        $request->validate([
            'entidad_publica_id' => 'required|exists:entidades_publicas,id',
            'nombre' => 'required|max:255',
            'periodo' => 'required|max:20',
            'descripcion' => 'nullable',
            'estado' => 'required|max:50',
            'archivo' => 'nullable|file|mimes:pdf,xlsx|max:5120',
            'objetivo_pnd' => 'nullable|max:255',
            'objetivo_ods' => 'nullable|max:255',
            'politica_publica' => 'nullable|max:255',
            'meta_nacional' => 'nullable|max:255',
            'responsable' => 'nullable|max:255',
            'cargo_responsable' => 'nullable|max:255',
            'correo_responsable' => 'nullable|email|max:255',
            'unidad_administrativa' => 'nullable|max:255',
            'observaciones' => 'nullable',
        ]);

        $data = $request->except('archivo');

        if ($request->hasFile('archivo')) {
            if ($plane->archivo_path && Storage::disk('public')->exists($plane->archivo_path)) {
                Storage::disk('public')->delete($plane->archivo_path);
            }

            $archivo = $request->file('archivo');
            $path = $archivo->store('planes', 'public');

            $data['archivo_nombre'] = $archivo->getClientOriginalName();
            $data['archivo_path'] = $path;
            $data['archivo_tipo'] = $archivo->getClientOriginalExtension();
        }

        $plane->update($data);

        AuditoriaService::registrar(
            'ACTUALIZAR',
            'Planes Institucionales',
            'Se actualizó el plan: ' . $plane->nombre
        );

        return redirect()->route('planes.index')
            ->with('success', 'Plan institucional actualizado correctamente.');
    }

    public function destroy(PlanInstitucional $plane)
    {
        $nombrePlan = $plane->nombre;

        if ($plane->archivo_path && Storage::disk('public')->exists($plane->archivo_path)) {
            Storage::disk('public')->delete($plane->archivo_path);
        }

        $plane->delete();

        AuditoriaService::registrar(
            'ELIMINAR',
            'Planes Institucionales',
            'Se eliminó el plan: ' . $nombrePlan
        );

        return redirect()->route('planes.index')
            ->with('success', 'Plan institucional eliminado correctamente.');
    }
}
