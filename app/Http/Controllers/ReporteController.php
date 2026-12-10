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
    public function index(\Illuminate\Http\Request $request)
    {
        if ($request->filled('formato')) {
            \App\Services\AccesoV2::permiso($request->user(), 'reportes.exportar');
            abort_unless(\App\Services\AccesoV2::global($request->user()), 403);
            $tipo = $request->validate(['tipo'=>'required|in:planes,proyectos,obras,indicadores,seguimientos,auditorias'])['tipo'];
            $request->validate(['entidad_publica_id'=>'nullable|integer|min:1','modulo'=>'nullable|string|max:100']);
            $entidad = $request->query('entidad_publica_id');
            $consulta = match ($tipo) {
                'planes' => PlanInstitucional::query()->when($entidad, fn($q)=>$q->where('entidad_publica_id',$entidad)),
                'proyectos' => \App\Models\Proyecto::query()->when($entidad, fn($q)=>$q->where('entidad_publica_id',$entidad)),
                'obras' => \App\Models\Obra::query()->whereHas('proyecto',fn($q)=>$q->when($entidad,fn($p)=>$p->where('entidad_publica_id',$entidad))),
                'indicadores' => Indicador::query()->when($entidad,fn($q)=>$q->whereHas('planes',fn($p)=>$p->where('entidad_publica_id',$entidad))),
                'seguimientos' => Seguimiento::query()->when($entidad,fn($q)=>$q->whereHas('plan',fn($p)=>$p->where('entidad_publica_id',$entidad))),
                'auditorias' => Auditoria::query()->when($request->filled('modulo'),fn($q)=>$q->where('modulo',$request->query('modulo'))),
            };
            return \App\Services\ExportacionInstitucional::consulta($request,$tipo,$consulta->orderByDesc('id'),true);
        }
        return view('reportes.index', [
            'totalEntidades' => EntidadPublica::count(),
            'opcionesEntidades'=>EntidadPublica::orderBy('nombre')->pluck('nombre','id'),
            'opcionesModulos'=>\App\Services\OpcionesFiltros::valores(Auditoria::query(),'modulo'),
            'totalProyectos' => \App\Models\Proyecto::count(),
            'totalObras' => \App\Models\Obra::count(),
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
        ]) ->when(request()->filled('entidad_publica_id'),fn($q)=>$q->where('entidad_publica_id',request('entidad_publica_id')))->orderBy('nombre')->get();

        return Pdf::loadView('reportes.pdf.planes', compact('planes'))
            ->setPaper('a4', 'landscape')
            ->download('reporte_planes_institucionales.pdf');
    }

    public function indicadoresPdf()
                {
                    $indicadores = Indicador::with([
                        'planes' => fn($q)=>$q->when(request()->filled('entidad_publica_id'),fn($p)=>$p->where('entidad_publica_id',request('entidad_publica_id')))->with('entidad'),
                        'objetivosPnd',
                        'objetivosOds',
                    ])
                    ->when(request()->filled('entidad_publica_id'),fn($q)=>$q->whereHas('planes',fn($p)=>$p->where('entidad_publica_id',request('entidad_publica_id'))))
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
        'plan.entidad',
        'plan.indicadores',
        'plan.objetivosPnd',
        'plan.objetivosOds',
    ])
        ->when(request()->filled('entidad_publica_id'),fn($q)=>$q->whereHas('plan',fn($p)=>$p->where('entidad_publica_id',request('entidad_publica_id'))))
        ->orderByDesc('fecha_reporte')
        ->get();

    return Pdf::loadView(
        'reportes.pdf.seguimientos',
        compact('seguimientos')
    )
        ->setPaper('a4', 'landscape')
        ->download('reporte_seguimiento_institucional.pdf');
}

    public function auditoriasPdf()
    {
        $auditorias = Auditoria::with('usuario')->when(request()->filled('modulo'),fn($q)=>$q->where('modulo',request('modulo')))->orderByDesc('created_at')->get();

        return Pdf::loadView('reportes.pdf.auditorias', compact('auditorias'))
            ->setPaper('a4', 'landscape')
            ->download('reporte_auditoria.pdf');
    }
}
