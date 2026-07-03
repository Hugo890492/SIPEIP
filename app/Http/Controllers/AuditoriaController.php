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

        $auditorias = Auditoria::with('usuario')
            ->when($buscar, function ($query, $buscar) {
                $query->where('accion', 'like', "%{$buscar}%")
                    ->orWhere('modulo', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('auditoria.index', compact('auditorias', 'buscar'));
    }
}
