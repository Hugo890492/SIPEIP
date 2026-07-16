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
                <label class="form-label">Buscar</label>
                <input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Plan, entidad, responsable o periodo">
            </div>
            <div class="col-md-3">
                <label class="form-label">Riesgo</label>
                <select name="riesgo" class="form-select">
                    <option value="">Todos</option>
                    @foreach(['Bajo','Medio','Alto','Crítico'] as $item)
                        <option value="{{ $item }}" {{ request('riesgo') === $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    @foreach(['En ejecución','En revisión','Retrasado','Cumplido'] as $item)
                        <option value="{{ $item }}" {{ request('estado') === $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 mt-3">
                <button class="btn btn-dark">Buscar</button>
                <a href="{{ route('seguimientos.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Registros de seguimiento</div>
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
                    <tr><td colspan="9" class="text-center text-muted">No existen seguimientos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $seguimientos->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
