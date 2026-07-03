<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use App\Models\EntidadPublica;
use App\Models\PlanInstitucional;
use App\Models\Indicador;
use App\Models\Seguimiento;
use App\Models\Auditoria;
use App\Services\AuditoriaService;
class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'usuarios' => User::count(),
            'roles' => Rol::count(),
            'entidades' => EntidadPublica::count(),
            'planes' => PlanInstitucional::count(),
            'indicadores' => Indicador::count(),
            'seguimientos' => Seguimiento::count(),
            'auditorias' => Auditoria::count(),

            'ultimosPlanes' => PlanInstitucional::with('entidad')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get(),

            'ultimosIndicadores' => Indicador::with('plan')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get(),

            'ultimosSeguimientos' => Seguimiento::with('plan')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get(),
        ]);
    }
}
