<?php

namespace App\Http\Controllers;
use App\Services\AuditoriaService;

use App\Models\EntidadPublica;
use Illuminate\Http\Request;

class EntidadPublicaController extends Controller
{
    public function index()
    {
        $entidades = EntidadPublica::orderBy('id', 'desc')->paginate(10);
        return view('entidades.index', compact('entidades'));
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
