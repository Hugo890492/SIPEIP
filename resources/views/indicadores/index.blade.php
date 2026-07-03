@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Indicadores</h2>
        <small class="text-muted">RF-04: metas, línea base, valor actual y cumplimiento.</small>
    </div>
    <a href="{{ route('indicadores.create') }}" class="btn btn-primary">Nuevo Indicador</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('indicadores.index') }}" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por código, indicador o responsable" value="{{ $buscar }}">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-dark">Buscar</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Listado de indicadores institucionales</strong>
    </div>

    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Indicador</th>
                    <th>Plan</th>
                    <th>Meta</th>
                    <th>Actual</th>
                    <th>Cumplimiento</th>
                    <th width="230">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($indicadores as $indicador)
                    <tr>
                        <td>{{ $indicador->codigo }}</td>
                        <td>{{ $indicador->nombre }}</td>
                        <td>{{ $indicador->plan->nombre ?? 'Sin plan' }}</td>
                        <td>{{ $indicador->meta }} {{ $indicador->unidad_medida }}</td>
                        <td>{{ $indicador->valor_actual }} {{ $indicador->unidad_medida }}</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar" style="width: {{ min($indicador->porcentajeCumplimiento(), 100) }}%;">
                                    {{ $indicador->porcentajeCumplimiento() }}%
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('indicadores.show', $indicador) }}" class="btn btn-sm btn-secondary">Ver</a>
                            <a href="{{ route('indicadores.edit', $indicador) }}" class="btn btn-sm btn-warning">Editar</a>

                            <form action="{{ route('indicadores.destroy', $indicador) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este indicador?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No existen indicadores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $indicadores->links() }}
    </div>
</div>

@endsection
