@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Auditoría del Sistema</h2>
        <small class="text-muted">RF-07: trazabilidad y monitoreo de acciones del SIPeIP.</small>
    </div>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('auditoria.index') }}" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por acción, módulo o descripción" value="{{ $buscar }}">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-dark">Buscar</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Módulo</th>
                    <th>Descripción</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditorias as $auditoria)
                    <tr>
                        <td>{{ $auditoria->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $auditoria->usuario->name ?? 'Sistema' }}</td>
                        <td>{{ $auditoria->accion }}</td>
                        <td>{{ $auditoria->modulo }}</td>
                        <td>{{ $auditoria->descripcion }}</td>
                        <td>{{ $auditoria->ip }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No existen eventos de auditoría registrados.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $auditorias->links() }}
    </div>
</div>

@endsection
