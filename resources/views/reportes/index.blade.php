@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="mb-0">Reportes Institucionales</h2>
    <small class="text-muted">Exportación consolidada de planes, indicadores, seguimientos y auditoría.</small>
</div>

<div class="row mb-4">
    @foreach([
        ['Entidades', $totalEntidades ?? 0], ['Planes', $totalPlanes ?? 0],
        ['Indicadores', $totalIndicadores ?? 0], ['Seguimientos', $totalSeguimientos ?? 0],
        ['Auditorías', $totalAuditorias ?? 0]
    ] as [$titulo, $valor])
        <div class="col"><div class="card h-100"><div class="card-header">{{ $titulo }}</div><div class="card-body"><h3>{{ $valor }}</h3></div></div></div>
    @endforeach
</div>

<div class="row">
    @foreach([
        ['Planes Institucionales','Reporte por entidad, periodo, PND, ODS y estado.','reportes.planes.pdf'],
        ['Indicadores Estratégicos','Metas, valores actuales, cumplimiento y alineación.','reportes.indicadores.pdf'],
        ['Seguimiento Institucional','Avance físico, financiero, riesgos y acciones correctivas.','reportes.seguimientos.pdf'],
        ['Auditoría','Trazabilidad de usuarios, acciones, módulos e IP.','reportes.auditorias.pdf']
    ] as [$titulo,$descripcion,$ruta])
        <div class="col-md-6 mb-3">
            <div class="card h-100"><div class="card-header"><strong>{{ $titulo }}</strong></div><div class="card-body"><p>{{ $descripcion }}</p><a href="{{ route($ruta) }}" class="btn btn-danger">Exportar PDF</a></div></div>
        </div>
    @endforeach
</div>
@endsection
