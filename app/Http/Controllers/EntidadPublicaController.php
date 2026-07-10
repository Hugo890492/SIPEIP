<?php

namespace App\Http\Controllers;
use App\Services\AuditoriaService;

use App\Models\EntidadPublica;
use Illuminate\Http\Request;

class EntidadPublicaController extends Controller
{
    public function index(Request $request)
{
    $buscar = $request->get('buscar');
    $sector = $request->get('sector');
    $nivel = $request->get('nivel_gobierno');

    $entidades = collect();

    if ($buscar || $sector || $nivel) {
        $entidades = EntidadPublica::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('codigo_institucional', 'like', "%{$buscar}%")
                    ->orWhere('ruc', 'like', "%{$buscar}%");
            })
            ->when($sector, function ($query, $sector) {
                $query->where('sector', $sector);
            })
            ->when($nivel, function ($query, $nivel) {
                $query->where('nivel_gobierno', $nivel);
            })
            ->orderBy('nombre')
            ->paginate(10);
    }

    return view('entidades.index', compact('entidades', 'buscar', 'sector', 'nivel'));
}

    public function create()
    {
        return view('entidades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'ruc' => 'nullable|max:20',
            'tipo_entidad' => 'nullable|max:100',
            'nivel_gobierno' => 'nullable|max:100',
            'estado' => 'required|boolean',
        ]);

        EntidadPublica::create($request->all());

        return redirect()->route('entidades.index')
            ->with('success', 'Entidad pública registrada correctamente');
    }

    public function edit(EntidadPublica $entidade)
    {
        return view('entidades.edit', ['entidad' => $entidade]);
    }

    public function update(Request $request, EntidadPublica $entidade)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'ruc' => 'nullable|max:20',
            'tipo_entidad' => 'nullable|max:100',
            'nivel_gobierno' => 'nullable|max:100',
            'estado' => 'required|boolean',
        ]);

        $entidade->update($request->all());

        return redirect()->route('entidades.index')
            ->with('success', 'Entidad pública actualizada correctamente');
    }

    public function destroy(EntidadPublica $entidade)
    {
        $entidade->delete();

        return redirect()->route('entidades.index')
            ->with('success', 'Entidad pública eliminada correctamente');
    }
}
