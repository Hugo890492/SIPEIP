<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('id','desc')->paginate(10);

        return view('usuarios.index',compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);

        return redirect()->route('usuarios.index')
            ->with('success','Usuario registrado correctamente');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit',compact('usuario'));
    }

    public function update(Request $request,User $usuario)
    {
        $usuario->update([
            'name'=>$request->name,
            'email'=>$request->email
        ]);

        return redirect()->route('usuarios.index');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();

        return redirect()->route('usuarios.index');
    }
}
