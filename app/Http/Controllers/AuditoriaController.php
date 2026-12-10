<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;
class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $base=Auditoria::query();
        $modulos=\App\Services\OpcionesFiltros::valores(clone $base,'modulo');
        $acciones=\App\Services\OpcionesFiltros::valores(clone $base,'accion');
        $usuarios=\App\Models\User::whereIn('id',\App\Services\OpcionesFiltros::ids(clone $base,'user_id'))->orderBy('name')->pluck('name','id');
        $auditorias=$base->with('usuario')
            ->when($buscar,fn($q)=>$q->where(fn($s)=>$s->where('accion','like',"%{$buscar}%")->orWhere('modulo','like',"%{$buscar}%")->orWhere('descripcion','like',"%{$buscar}%")))
            ->when($request->filled('modulo'),fn($q)=>$q->where('modulo',$request->modulo))
            ->when($request->filled('accion'),fn($q)=>$q->where('accion',$request->accion))
            ->when($request->filled('user_id'),fn($q)=>$q->where('user_id',$request->user_id))
            ->latest('id')->paginate(15)->withQueryString();
        return view('auditoria.index',compact('auditorias','buscar','modulos','acciones','usuarios'));
    }
}
