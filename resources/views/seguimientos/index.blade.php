@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Seguimiento Institucional</h2>
        <small class="text-muted">Monitoreo físico, financiero, riesgos y acciones correctivas.</small>
    </div>
    <a href="{{ route('seguimientos.create') }}" class="btn btn-primary">Nuevo Seguimiento</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card mb-3">
    <div class="card-header">Filtros</div>
    <div class="card-body">
        <form method="GET" action="{{ route('seguimientos.index') }}" class="row g-2">
            <div class="col-md-6">
                <label class="form-label" for="seg-buscar">Buscar</label>
                <input type="text" name="buscar" id="seg-buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Plan, entidad, responsable o periodo">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="seg-riesgo">Riesgo</label>
                <select name="riesgo" id="seg-riesgo" class="form-select" onchange="this.form.requestSubmit()">
                    <option value="">Todos</option>
                    @if(request()->filled('riesgo') && !$riesgosFiltro->has(request('riesgo')))
                        <option value="{{ request('riesgo') }}" selected>{{ request('riesgo') }} (0)</option>
                    @endif
                    @foreach($riesgosFiltro as $item => $cantidad)
                        <option value="{{ $item }}" @selected((string) request('riesgo') === (string) $item)>{{ $item }} ({{ $cantidad }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="seg-estado">Estado</label>
                <select name="estado" id="seg-estado" class="form-select" onchange="this.form.requestSubmit()">
                    <option value="">Todos</option>
                    @if(request()->filled('estado') && !$estadosFiltro->has(request('estado')))
                        <option value="{{ request('estado') }}" selected>{{ request('estado') }} (0)</option>
                    @endif
                    @foreach($estadosFiltro as $item => $cantidad)
                        <option value="{{ $item }}" @selected((string) request('estado') === (string) $item)>{{ $item }} ({{ $cantidad }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="seg-plan">Plan institucional</label>
                <select name="plan_institucional_id" id="seg-plan" class="form-select" onchange="this.form.requestSubmit()">
                    <option value="">Todos los planes</option>
                    @if(request()->filled('plan_institucional_id') && !$opcionesPlanes->has(request('plan_institucional_id')))
                        <option value="{{ request('plan_institucional_id') }}" selected>Plan no disponible (0)</option>
                    @endif
                    @foreach($opcionesPlanes as $id => $nombre)
                        <option value="{{ $id }}" @selected((string) $planId === (string) $id)>{{ $nombre }}</option>
                    @endforeach
                </select>
                <small class="text-muted">El número entre paréntesis indica el total de seguimientos del plan, sin aplicar los demás filtros.</small>
            </div>
            <div class="col-md-12 mt-3">
                <button type="submit" class="btn btn-dark">Buscar</button>
                <a href="{{ route('seguimientos.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Registros de seguimiento ({{ $seguimientos->total() }} de {{ $totalSeguimientos }})</div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Fecha</th><th>Entidad / Plan</th><th>PND / ODS</th><th>Físico</th><th>Financiero</th><th>Riesgo</th><th>Estado</th><th>Responsable</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($seguimientos as $seguimiento)
                    <tr>
                        <td>{{ optional($seguimiento->fecha_reporte)->format('d/m/Y') }}</td>
                        <td><strong>{{ $seguimiento->plan?->nombre ?? 'Sin plan' }}</strong><br><small>{{ $seguimiento->plan?->entidad?->nombre ?? 'Sin entidad' }}</small></td>
                        <td><small>PND: {{ $seguimiento->plan?->objetivosPnd?->pluck('codigo')->join(', ') ?: 'Sin PND' }}</small><br><small>ODS: {{ $seguimiento->plan?->objetivosOds?->pluck('codigo')->join(', ') ?: 'Sin ODS' }}</small></td>
                        <td>{{ $seguimiento->avance_fisico }}%</td>
                        <td>{{ $seguimiento->avance_financiero }}%</td>
                        <td>{{ $seguimiento->riesgo }}<br><small>{{ $seguimiento->nivel_alerta }}</small></td>
                        <td>{{ $seguimiento->estado }}</td>
                        <td>{{ $seguimiento->responsable ?: 'No asignado' }}</td>
                        <td>
                            <a href="{{ route('seguimientos.edit', $seguimiento) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('seguimientos.destroy', $seguimiento) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este seguimiento?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">
                        @if($totalSeguimientos === 0)
                            No existen seguimientos registrados en el sistema.
                            <a href="{{ route('seguimientos.create') }}">Registrar seguimiento</a>.
                        @elseif($hayFiltros)
                            No hay seguimientos que coincidan con los filtros seleccionados.
                            <a href="{{ route('seguimientos.index') }}">Limpiar filtros</a>.
                        @else
                            No hay registros en esta página. <a href="{{ route('seguimientos.index') }}">Volver al listado</a>.
                        @endif
                    </td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $seguimientos->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
