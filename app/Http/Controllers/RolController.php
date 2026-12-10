<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class RolController extends Controller
{
    public function index(Request $request)
    {
        $roles = Rol::query()->when($request->filled('estado'),fn($q)=>$q->where('estado',$request->estado))->when($request->filled('rol_id'),fn($q)=>$q->whereKey($request->rol_id))->orderByDesc('id')->paginate(10)->withQueryString();
        return view('roles.index', ['roles'=>$roles,'opcionesRoles'=>Rol::orderBy('nombre')->pluck('nombre','id')]);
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
            'permisos' => 'nullable|array',
            'permisos.*' => ['string', \Illuminate\Validation\Rule::in(\App\Services\PermisosV2::todos())],
        ]);

        Rol::create($request->only('nombre', 'descripcion', 'estado') + ['permisos'=>$request->input('permisos',[])]);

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
            'permisos' => 'nullable|array',
            'permisos.*' => ['string', \Illuminate\Validation\Rule::in(\App\Services\PermisosV2::todos())],
        ]);

        $role->update($request->only('nombre', 'descripcion', 'estado') + ['permisos'=>$request->input('permisos',[])]);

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
