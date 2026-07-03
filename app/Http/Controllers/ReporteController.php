<?php

namespace App\Http\Controllers;

use App\Models\PlanInstitucional;
use App\Models\Indicador;
use App\Models\Seguimiento;
use App\Models\Auditoria;
use App\Exports\PlanesExport;
use App\Exports\IndicadoresExport;
use App\Exports\SeguimientosExport;
use App\Exports\AuditoriasExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    public function planesPdf()
    {
        $planes = PlanInstitucional::with('entidad')->orderBy('id', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf.planes', compact('planes'))->setPaper('a4', 'landscape');
        return $pdf->download('reporte_planes_institucionales.pdf');
    }

    public function planesExcel()
    {
        return Excel::download(new PlanesExport, 'reporte_planes_institucionales.xlsx');
    }

    public function indicadoresPdf()
    {
        $indicadores = Indicador::with('plan')->orderBy('id', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf.indicadores', compact('indicadores'))->setPaper('a4', 'landscape');
        return $pdf->download('reporte_indicadores.pdf');
    }

    public function indicadoresExcel()
    {
        return Excel::download(new IndicadoresExport, 'reporte_indicadores.xlsx');
    }

    public function seguimientosPdf()
    {
        $seguimientos = Seguimiento::with('plan')->orderBy('id', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf.seguimientos', compact('seguimientos'))->setPaper('a4', 'landscape');
        return $pdf->download('reporte_seguimientos.pdf');
    }

    public function seguimientosExcel()
    {
        return Excel::download(new SeguimientosExport, 'reporte_seguimientos.xlsx');
    }

    public function auditoriasPdf()
    {
        $auditorias = Auditoria::with('usuario')->orderBy('id', 'desc')->get();
        $pdf = Pdf::loadView('reportes.pdf.auditorias', compact('auditorias'))->setPaper('a4', 'landscape');
        return $pdf->download('reporte_auditoria.pdf');
    }

    public function auditoriasExcel()
    {
        return Excel::download(new AuditoriasExport, 'reporte_auditoria.xlsx');
    }
}
