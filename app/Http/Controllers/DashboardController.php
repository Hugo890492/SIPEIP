<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\EntidadPublica;
use App\Models\Indicador;
use App\Models\PlanInstitucional;
use App\Models\Rol;
use App\Models\Seguimiento;
use App\Models\User;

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

            'ultimosPlanes' => PlanInstitucional::with([
                    'entidad',
                    'objetivosPnd',
                    'objetivosOds',
                ])
                ->orderByDesc('id')
                ->take(5)
                ->get(),

            'ultimosIndicadores' => Indicador::with([
                    'planes.entidad',
                    'objetivosPnd',
                    'objetivosOds',
                ])
                ->orderByDesc('id')
                ->take(5)
                ->get(),

            'ultimosSeguimientos' => Seguimiento::with([
                    'plan.entidad',
                ])
                ->orderByDesc('id')
                ->take(5)
                ->get(),
        ]);
    }
}
