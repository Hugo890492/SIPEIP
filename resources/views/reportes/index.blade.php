@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="mb-0">Reportes Institucionales</h2>
    <small class="text-muted">Exportación consolidada de planes, proyectos, obras, indicadores, seguimientos y auditoría.</small>
</div>

<div class="row mb-4">
    @foreach([
        ['Entidades', $totalEntidades ?? 0], ['Planes', $totalPlanes ?? 0],
        ['Proyectos', $totalProyectos ?? 0], ['Obras', $totalObras ?? 0],
        ['Indicadores', $totalIndicadores ?? 0], ['Seguimientos', $totalSeguimientos ?? 0],
        ['Auditorías', $totalAuditorias ?? 0]
    ] as [$titulo, $valor])
        <div class="col"><div class="card h-100"><div class="card-header">{{ $titulo }}</div><div class="card-body"><h3>{{ $valor }}</h3></div></div></div>
    @endforeach
</div>

<div class="row">
    @foreach([
        ['Planes Institucionales','Reporte por entidad, periodo, PND, ODS y estado.','planes'],
        ['Proyectos de Inversión','Proyectos por entidad, plan, presupuesto y estado.','proyectos'],
        ['Obras de Infraestructura','Obras por entidad, proyecto y avance físico y financiero.','obras'],
        ['Indicadores Estratégicos','Metas, valores actuales, cumplimiento y alineación.','indicadores'],
        ['Seguimiento Institucional','Avance físico, financiero, riesgos y acciones correctivas.','seguimientos'],
        ['Auditoría','Trazabilidad de usuarios, acciones, módulos e IP.','auditorias']
    ] as [$titulo,$descripcion,$ruta])
        <div class="col-md-6 mb-3">
            <div class="card h-100"><div class="card-header"><strong>{{ $titulo }}</strong></div><div class="card-body"><p>{{ $descripcion }}</p><form method="get" action="{{ route('reportes.index') }}" class="mb-0">
                    <input type="hidden" name="tipo" value="{{ $ruta }}">
                    @if($ruta==='auditorias')
                        <label class="form-label">Módulo<select class="form-select" name="modulo"><option value="">Todos</option>@foreach($opcionesModulos as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></label>
                    @else
                        <label class="form-label d-block">Entidad pública<select class="form-select" name="entidad_publica_id"><option value="">Todas</option>@foreach($opcionesEntidades as $id=>$nombre)<option value="{{ $id }}">{{ $nombre }}</option>@endforeach</select></label>
                    @endif
                    @if(auth()->user()->tienePermiso('reportes.exportar'))
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <button class="btn btn-danger" type="submit" name="formato" value="pdf">Descargar PDF</button>
                        <button class="btn btn-success" type="submit" name="formato" value="xlsx">Exportar Excel</button>
                        <button class="btn btn-secondary" type="submit" name="formato" value="imprimir" formtarget="_blank">Imprimir</button>
                    </div>
                    @if(in_array($ruta,['planes','indicadores','seguimientos','auditorias'],true))
                        <button class="btn btn-outline-secondary btn-sm mt-2" type="submit" formaction="{{ route('reportes.'.$ruta.'.pdf') }}">PDF detallado (formato anterior)</button>
                    @endif
                    @endif
                </form></div></div>
        </div>
    @endforeach
</div>
@endsection
