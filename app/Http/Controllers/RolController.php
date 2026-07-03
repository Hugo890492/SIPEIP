<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class RolController extends Controller
{
    public function index()
    {
        $roles = Rol::orderBy('id', 'desc')->paginate(10);
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100|unique:roles,nombre',
            'descripcion' => 'nullable',
            'estado' => 'required|boolean',
        ]);

        Rol::create($request->only('nombre', 'descripcion', 'estado'));

        return redirect()->route('roles.index')
            ->with('success', 'Rol registrado correctamente');
    }

    public function edit(Rol $role)
    {
        return view('roles.edit', ['rol' => $role]);
    }

    public function update(Request $request, Rol $role)
    {
        $request->validate([
            'nombre' => 'required|max:100|unique:roles,nombre,' . $role->id,
            'descripcion' => 'nullable',
            'estado' => 'required|boolean',
        ]);

        $role->update($request->only('nombre', 'descripcion', 'estado'));

        return redirect()->route('roles.index')
            ->with('success', 'Rol actualizado correctamente');
    }

    public function destroy(Rol $role)
    {
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Rol eliminado correctamente');
    }
}
