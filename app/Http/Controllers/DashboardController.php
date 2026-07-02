<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use App\Models\EntidadPublica;
use App\Models\PlanInstitucional;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'usuarios' => User::count(),
            'roles' => Rol::count(),
            'entidades' => EntidadPublica::count(),
            'planes' => PlanInstitucional::count(),
        ]);
    }
}
