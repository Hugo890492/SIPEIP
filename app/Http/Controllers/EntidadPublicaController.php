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
        $opcionesSector = \App\Services\OpcionesFiltros::valores(EntidadPublica::query(), 'sector');
        $opcionesNivel = \App\Services\OpcionesFiltros::valores(EntidadPublica::query(), 'nivel_gobierno');
        $opcionesTipo = \App\Services\OpcionesFiltros::valores(EntidadPublica::query(), 'tipo_entidad');
        $entidades = EntidadPublica::query()
            ->when($buscar, fn($q) => $q->where(fn($sub) => $sub->where('nombre','like',"%{$buscar}%")->orWhere('codigo_institucional','like',"%{$buscar}%")->orWhere('ruc','like',"%{$buscar}%")))
            ->when($sector, fn($q) => $q->where('sector',$sector))
            ->when($nivel, fn($q) => $q->where('nivel_gobierno',$nivel))
            ->when($request->filled('tipo_entidad'), fn($q) => $q->where('tipo_entidad',$request->tipo_entidad))
            ->when($request->filled('estado'), fn($q) => $q->where('estado',$request->estado))
            ->orderBy('nombre')->paginate(10)->withQueryString();
        return view('entidades.index', compact('entidades','buscar','sector','nivel','opcionesSector','opcionesNivel','opcionesTipo'));
    }

    private function catalogos(): array
    {
        return [
            'catalogos' => collect(['tipo_entidad','nivel_gobierno','sector'])->mapWithKeys(fn($c) => [$c => \App\Services\OpcionesFiltros::valores(EntidadPublica::query(),$c)])->all(),
        ];
    }

    public function create()
    {
        return view('entidades.create', $this->catalogos());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'ruc' => 'nullable|max:20',
            'sector' => 'nullable|string|max:100',
            'codigo_institucional' => 'nullable|string|max:50',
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
        return view('entidades.edit', ['entidad' => $entidade] + $this->catalogos());
    }

    public function update(Request $request, EntidadPublica $entidade)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'ruc' => 'nullable|max:20',
            'sector' => 'nullable|string|max:100',
            'codigo_institucional' => 'nullable|string|max:50',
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
