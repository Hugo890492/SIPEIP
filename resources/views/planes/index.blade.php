@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Planes Institucionales</h2>
        <small class="text-muted">RF-03: Registro, consulta, edición, carga documental y control de estado.</small>
    </div>
    <td>
    <a
        href="{{ route('planes.show', $plan) }}"
        class="btn btn-sm btn-secondary">

        Ver
    </a>

    <a
        href="{{ route('planes.edit', $plan) }}"
        class="btn btn-sm btn-warning">

        Editar
    </a>

    <a
        href="{{ route('planes.pdf', $plan) }}"
        class="btn btn-sm btn-danger">

        PDF
    </a>
</td>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('planes.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o periodo" value="{{ $buscar ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="Borrador" {{ ($estado ?? '') == 'Borrador' ? 'selected' : '' }}>>Borrador</option>
                    <option value="En revisión" {{ ($estado ?? '') == 'En revisión' ? 'selected' : '' }}>En revisión</option>
                    <option value="Aprobado" {{ ($estado ?? '') == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                    <option value="Observado" {{ ($estado ?? '') == 'Observado' ? 'selected' : '' }}>Observado</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-dark">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Listado de planes institucionales</strong>
    </div>

    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Entidad</th>
                    <th>Nombre</th>
                    <th>Periodo</th>
                    <th>Estado</th>
                    <th>Archivo</th>
                    <th width="230">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($planes as $plan)
                    <tr>
                        <td>{{ $plan->id }}</td>
                        <td>{{ $plan->entidad->nombre ?? 'Sin entidad' }}</td>
                        <td>{{ $plan->nombre }}</td>
                        <td>{{ $plan->periodo }}</td>
                        <td>
                            @if($plan->estado == 'Aprobado')
                                <span class="badge bg-success">{{ $plan->estado }}</span>
                            @elseif($plan->estado == 'En revisión')
                                <span class="badge bg-warning text-dark">{{ $plan->estado }}</span>
                            @elseif($plan->estado == 'Observado')
                                <span class="badge bg-danger">{{ $plan->estado }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $plan->estado }}</span>
                            @endif
                        </td>
                        <td>
                            @if($plan->archivo_path)
                                <a href="{{ asset('storage/' . $plan->archivo_path) }}" target="_blank" class="btn btn-sm btn-info">
                                    Ver {{ strtoupper($plan->archivo_tipo) }}
                                </a>
                            @else
                                <span class="text-muted">Sin archivo</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('planes.show', $plan) }}" class="btn btn-sm btn-secondary">Ver</a>
                            <a href="{{ route('planes.edit', $plan) }}" class="btn btn-sm btn-warning">Editar</a>

                            <form action="{{ route('planes.destroy', $plan) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este plan institucional?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No existen planes institucionales registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(method_exists($planes, 'links'))
    <div class="mt-3 pagination-sm">
        {{ $planes->links('pagination::bootstrap-5') }}
    </div>
@endif
    </div>
</div>

@endsection
