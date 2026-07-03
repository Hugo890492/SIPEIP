@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Reportes del SIPeIP</h2>
        <small class="text-muted">Exportación institucional en formato PDF y Excel.</small>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><strong>Planes Institucionales</strong></div>
            <div class="card-body">
                <p>Reporte de planes por entidad, periodo, estado y archivo asociado.</p>
                <a href="{{ route('reportes.planes.pdf') }}" class="btn btn-danger">Exportar PDF</a>
                <a href="{{ route('reportes.planes.excel') }}" class="btn btn-success">Exportar Excel</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><strong>Indicadores</strong></div>
            <div class="card-body">
                <p>Reporte de metas, línea base, valores actuales y cumplimiento.</p>
                <a href="{{ route('reportes.indicadores.pdf') }}" class="btn btn-danger">Exportar PDF</a>
                <a href="{{ route('reportes.indicadores.excel') }}" class="btn btn-success">Exportar Excel</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><strong>Seguimiento</strong></div>
            <div class="card-body">
                <p>Reporte de avances físicos, financieros, riesgos y estados.</p>
                <a href="{{ route('reportes.seguimientos.pdf') }}" class="btn btn-danger">Exportar PDF</a>
                <a href="{{ route('reportes.seguimientos.excel') }}" class="btn btn-success">Exportar Excel</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><strong>Auditoría</strong></div>
            <div class="card-body">
                <p>Reporte de trazabilidad de operaciones realizadas en el sistema.</p>
                <a href="{{ route('reportes.auditorias.pdf') }}" class="btn btn-danger">Exportar PDF</a>
                <a href="{{ route('reportes.auditorias.excel') }}" class="btn btn-success">Exportar Excel</a>
            </div>
        </div>
    </div>
</div>

@endsection
