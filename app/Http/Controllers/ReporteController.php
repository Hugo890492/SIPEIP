<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\EntidadPublica;
use App\Models\Indicador;
use App\Models\PlanInstitucional;
use App\Models\Seguimiento;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index', [
            'totalEntidades' => EntidadPublica::count(),
            'totalPlanes' => PlanInstitucional::count(),
            'totalIndicadores' => Indicador::count(),
            'totalSeguimientos' => Seguimiento::count(),
            'totalAuditorias' => Auditoria::count(),
        ]);
    }

    public function planesPdf()
    {
        $planes = PlanInstitucional::with([
            'entidad', 'objetivosPnd', 'objetivosOds', 'indicadores', 'seguimientos'
        ])->orderBy('nombre')->get();

        return Pdf::loadView('reportes.pdf.planes', compact('planes'))
            ->setPaper('a4', 'landscape')
            ->download('reporte_planes_institucionales.pdf');
    }

    public function indicadoresPdf()
                {
                    $indicadores = Indicador::with([
                        'planes.entidad',
                        'objetivosPnd',
                        'objetivosOds',
                    ])
                    ->orderBy('codigo')
                    ->get();

                    return Pdf::loadView(
                        'reportes.pdf.indicadores',
                        compact('indicadores')
                    )
                    ->setPaper('a4', 'landscape')
                    ->download('reporte_indicadores_estrategicos.pdf');
                }

    public function seguimientosPdf()
    {
        $seguimientos = Seguimiento::with([
            'planes.entidad', 'planes.indicadores', 'planes.objetivosPnd', 'planes.objetivosOds'
        ])->orderByDesc('fecha_reporte')->get();

        return Pdf::loadView('reportes.pdf.seguimientos', compact('seguimientos'))
            ->setPaper('a4', 'landscape')
            ->download('reporte_seguimiento_institucional.pdf');
    }

    public function auditoriasPdf()
    {
        $auditorias = Auditoria::with('usuario')->orderByDesc('created_at')->get();

        return Pdf::loadView('reportes.pdf.auditorias', compact('auditorias'))
            ->setPaper('a4', 'landscape')
            ->download('reporte_auditoria.pdf');
    }
}
