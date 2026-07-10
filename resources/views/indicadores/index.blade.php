@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Indicadores</h2>
        <small class="text-muted">
            RF-04: metas, línea base, PND, ODS, valor actual y cumplimiento.
        </small>
    </div>

    <a href="{{ route('indicadores.create') }}" class="btn btn-primary">
        Nuevo Indicador
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card mb-3">
    <div class="card-header">
        Consulta de indicadores
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('indicadores.index') }}" class="row g-2">
            <div class="col-md-10">
                <input
                    type="text"
                    name="buscar"
                    class="form-control"
                    placeholder="Buscar por código, indicador, responsable, PND u ODS"
                    value="{{ request('buscar', $buscar ?? '') }}">
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-dark">
                    Buscar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Listado de indicadores institucionales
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
                        <td>
                            {{ $indicador->codigo }}
                        </td>

                        <td>
                            <strong>{{ $indicador->nombre }}</strong>

                            @if(!empty($indicador->objetivo_pnd))
                                <br>
                                <small>
                                    <strong>PND:</strong> {{ $indicador->objetivo_pnd }}
                                </small>
                            @endif

                            @if(!empty($indicador->objetivo_ods))
                                <br>
                                <small>
                                    <strong>ODS:</strong> {{ $indicador->objetivo_ods }}
                                </small>
                            @endif
                        </td>

                        <td>
                            {{ $indicador->plan->nombre ?? 'Sin plan' }}
                        </td>

                        <td>
                            {{ $indicador->meta }}
                            {{ $indicador->unidad_medida }}
                        </td>

                        <td>
                            {{ $indicador->valor_actual }}
                            {{ $indicador->unidad_medida }}
                        </td>

                        <td>
                            @php
                                $cumplimiento = $indicador->porcentajeCumplimiento();
                            @endphp

                            <div class="progress" style="height: 20px;">
                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    style="width: {{ min($cumplimiento, 100) }}%;"
                                    aria-valuenow="{{ min($cumplimiento, 100) }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    {{ $cumplimiento }}%
                                </div>
                            </div>
                        </td>

                        <td>
                            <a href="{{ route('indicadores.show', $indicador) }}" class="btn btn-sm btn-secondary">
                                Ver
                            </a>

                            <a href="{{ route('indicadores.edit', $indicador) }}" class="btn btn-sm btn-warning">
                                Editar
                            </a>

                            <form
                                action="{{ route('indicadores.destroy', $indicador) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('¿Eliminar este indicador?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No existen indicadores registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(method_exists($indicadores, 'links'))
            {{ $indicadores->links() }}
        @endif
    </div>
</div>

@endsection
