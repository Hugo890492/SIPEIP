<?php

namespace App\Http\Controllers;

use App\Models\PlanInstitucional;
use App\Models\EntidadPublica;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ObjetivoPnd;
use App\Models\ObjetivoOds;
class PlanInstitucionalController extends Controller
{
    public function index(Request $request)
{
    $buscar = $request->get('buscar');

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
                ->orWhereHas('entidad', function ($entidadQuery) use ($buscar) {
                    $entidadQuery->where(
                        'nombre',
                        'like',
                        "%{$buscar}%"
                    );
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
    ->orderBy('id', 'desc')
    ->paginate(10)
    ->withQueryString();

    return view('planes.index', compact(
        'planes',
        'buscar'
    ));
}

    public function store(Request $request)
{
    $datos = $request->validate([
        'entidad_publica_id' => 'required|exists:entidades_publicas,id',
        'nombre' => 'required|max:255',
        'periodo' => 'required|max:50',
        'descripcion' => 'nullable',
        'estado' => 'required|max:50',

        'objetivos_pnd' => 'nullable|array',
        'objetivos_pnd.*' => 'integer|exists:objetivos_pnd,id',

        'objetivos_ods' => 'nullable|array',
        'objetivos_ods.*' => 'integer|exists:objetivos_ods,id',

        'politica_publica' => 'nullable|max:255',
        'meta_nacional' => 'nullable|max:255',

        'responsable' => 'nullable|max:255',
        'cargo_responsable' => 'nullable|max:255',
        'correo_responsable' => 'nullable|email|max:255',
        'unidad_administrativa' => 'nullable|max:255',
        'observaciones' => 'nullable',

        'archivo' => 'nullable|file|mimes:pdf,xlsx|max:5120',
    ]);

    unset(
        $datos['objetivos_pnd'],
        $datos['objetivos_ods'],
        $datos['archivo']
    );

    if ($request->hasFile('archivo')) {
        $archivo = $request->file('archivo');
        $ruta = $archivo->store('planes', 'public');

        $datos['archivo_nombre'] = $archivo->getClientOriginalName();
        $datos['archivo_path'] = $ruta;
        $datos['archivo_tipo'] = $archivo->getClientOriginalExtension();
    }

    $plan = PlanInstitucional::create($datos);

    $plan->objetivosPnd()->sync(
        $request->input('objetivos_pnd', [])
    );

    $plan->objetivosOds()->sync(
        $request->input('objetivos_ods', [])
    );

    return redirect()
        ->route('planes.index')
        ->with('success', 'Plan institucional registrado correctamente.');
}

    public function show(PlanInstitucional $plane)
    {
        $plane->load('entidad');
        return view('planes.show', ['plan' => $plane]);
    }

    public function edit(PlanInstitucional $plane)
{
    $plane->load([
        'objetivosPnd',
        'objetivosOds',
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
public function update(
    Request $request,
    PlanInstitucional $plane
) {
    $datos = $request->validate([
        'entidad_publica_id' => 'required|exists:entidades_publicas,id',
        'nombre' => 'required|max:255',
        'periodo' => 'required|max:50',
        'descripcion' => 'nullable',
        'estado' => 'required|max:50',

        'objetivos_pnd' => 'nullable|array',
        'objetivos_pnd.*' => 'integer|exists:objetivos_pnd,id',

        'objetivos_ods' => 'nullable|array',
        'objetivos_ods.*' => 'integer|exists:objetivos_ods,id',

        'politica_publica' => 'nullable|max:255',
        'meta_nacional' => 'nullable|max:255',

        'responsable' => 'nullable|max:255',
        'cargo_responsable' => 'nullable|max:255',
        'correo_responsable' => 'nullable|email|max:255',
        'unidad_administrativa' => 'nullable|max:255',
        'observaciones' => 'nullable',

        'archivo' => 'nullable|file|mimes:pdf,xlsx|max:5120',
    ]);

    unset(
        $datos['objetivos_pnd'],
        $datos['objetivos_ods'],
        $datos['archivo']
    );

    if ($request->hasFile('archivo')) {
        if ($plane->archivo_path) {
            Storage::disk('public')->delete($plane->archivo_path);
        }

        $archivo = $request->file('archivo');
        $ruta = $archivo->store('planes', 'public');

        $datos['archivo_nombre'] = $archivo->getClientOriginalName();
        $datos['archivo_path'] = $ruta;
        $datos['archivo_tipo'] = $archivo->getClientOriginalExtension();
    }

    $plane->update($datos);

    $plane->objetivosPnd()->sync(
        $request->input('objetivos_pnd', [])
    );

    $plane->objetivosOds()->sync(
        $request->input('objetivos_ods', [])
    );

    return redirect()
        ->route('planes.index')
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
       }

