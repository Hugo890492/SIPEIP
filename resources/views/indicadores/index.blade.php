@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            Gestión de Metas e Indicadores Estratégicos
        </h2>

        <small class="text-muted">
            Relación entre indicadores, planes institucionales, PND, ODS y cumplimiento.
        </small>
    </div>

    <a
        href="{{ route('indicadores.create') }}"
        class="btn btn-primary">

        Nuevo Indicador
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Se encontraron errores:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- =============================================================== --}}
{{-- RESUMEN DEL MÓDULO --}}
{{-- =============================================================== --}}

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">
                Indicadores
            </div>

            <div class="card-body">
                <h3>{{ $totalIndicadores ?? 0 }}</h3>

                <small class="text-muted">
                    Total registrados
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">
                Cumplidos
            </div>

            <div class="card-body">
                <h3>{{ $cumplidos ?? 0 }}</h3>

                <small class="text-muted">
                    Meta alcanzada
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">
                En seguimiento
            </div>

            <div class="card-body">
                <h3>{{ $enSeguimiento ?? 0 }}</h3>

                <small class="text-muted">
                    Requieren control
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">
                Críticos
            </div>

            <div class="card-body">
                <h3>{{ $criticos ?? 0 }}</h3>

                <small class="text-muted">
                    Bajo cumplimiento
                </small>
            </div>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- FILTROS --}}
{{-- =============================================================== --}}

<div class="card mb-3">
    <div class="card-header">
        Filtros de consulta
    </div>

    <div class="card-body">
        <form
            method="GET"
            action="{{ route('indicadores.index') }}">

            <div class="row g-2">
                <div class="col-md-4">
                    <label for="buscar" class="form-label">
                        Buscar
                    </label>

                    <input
                        type="text"
                        name="buscar"
                        id="buscar"
                        class="form-control"
                        value="{{ request('buscar', $buscar ?? '') }}"
                        placeholder="Código, indicador, plan, entidad o responsable">
                </div>

                <div class="col-md-2">
                    <label for="tipo_indicador" class="form-label">
                        Tipo
                    </label>

                    <select
                        name="tipo_indicador"
                        id="tipo_indicador"
                        class="form-select">

                        <option value="">
                            Todos
                        </option>

                        @foreach([
                            'Estratégico',
                            'Gestión',
                            'Resultado',
                            'Impacto',
                            'Operativo'
                        ] as $tipoItem)

                            <option
                                value="{{ $tipoItem }}"
                                {{ request('tipo_indicador', $tipo ?? '') === $tipoItem ? 'selected' : '' }}>

                                {{ $tipoItem }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="objetivo_pnd" class="form-label">
                        Objetivo PND
                    </label>

                    <select
                        name="objetivo_pnd"
                        id="objetivo_pnd"
                        class="form-select">

                        <option value="">
                            Todos
                        </option>

                        @foreach($objetivosPnd as $objetivo)
                            <option
                                value="{{ $objetivo->id }}"
                                {{ (string) request('objetivo_pnd', $pnd ?? '') === (string) $objetivo->id ? 'selected' : '' }}>

                                {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="objetivo_ods" class="form-label">
                        Objetivo ODS
                    </label>

                    <select
                        name="objetivo_ods"
                        id="objetivo_ods"
                        class="form-select">

                        <option value="">
                            Todos
                        </option>

                        @foreach($objetivosOds as $objetivo)
                            <option
                                value="{{ $objetivo->id }}"
                                {{ (string) request('objetivo_ods', $ods ?? '') === (string) $objetivo->id ? 'selected' : '' }}>

                                {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12 mt-3">
                    <button
                        type="submit"
                        class="btn btn-dark">

                        Buscar
                    </button>

                    <a
                        href="{{ route('indicadores.index') }}"
                        class="btn btn-secondary">

                        Limpiar filtros
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- =============================================================== --}}
{{-- TABLA DE INDICADORES --}}
{{-- =============================================================== --}}

<div class="card">
    <div class="card-header">
        Listado de indicadores institucionales
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Indicador</th>
                        <th>Planes asociados</th>
                        <th>Objetivos PND</th>
                        <th>Objetivos ODS</th>
                        <th>Meta</th>
                        <th>Actual</th>
                        <th>Cumplimiento</th>
                        <th width="230">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($indicadores as $indicador)
                        @php
                            $cumplimiento = $indicador->porcentajeCumplimiento();
                            $estadoCumplimiento = $indicador->estadoCumplimiento();
                            $colorCumplimiento = $indicador->colorCumplimiento();
                        @endphp

                        <tr>
                            {{-- CÓDIGO --}}
                            <td>
                                <strong>
                                    {{ $indicador->codigo }}
                                </strong>
                            </td>

                            {{-- INDICADOR --}}
                            <td style="min-width: 230px;">
                                <strong>
                                    {{ $indicador->nombre }}
                                </strong>

                                @if(!empty($indicador->tipo_indicador))
                                    <br>

                                    <span class="badge bg-secondary mt-1">
                                        {{ $indicador->tipo_indicador }}
                                    </span>
                                @endif

                                @if(!empty($indicador->responsable))
                                    <br>

                                    <small class="text-muted">
                                        Responsable:
                                        {{ $indicador->responsable }}
                                    </small>
                                @endif
                            </td>

                            {{-- PLANES --}}
                            <td style="min-width: 260px;">
                                @forelse($indicador->planes as $plan)
                                    <div class="plan-asociado mb-2">
                                        <strong>
                                            {{ $plan->nombre }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $plan->entidad?->nombre ?? 'Sin entidad pública' }}
                                        </small>

                                        @if(!empty($plan->periodo))
                                            <br>

                                            <small class="text-muted">
                                                Periodo: {{ $plan->periodo }}
                                            </small>
                                        @endif
                                    </div>
                                @empty
                                    <span class="text-muted">
                                        Sin planes asociados
                                    </span>
                                @endforelse
                            </td>

                            {{-- PND --}}
                            <td style="min-width: 150px;">
                                @forelse($indicador->objetivosPnd as $objetivo)
                                    <span
                                        class="badge bg-secondary mb-1"
                                        title="{{ $objetivo->nombre }}">

                                        {{ $objetivo->codigo }}
                                    </span>
                                @empty
                                    <span class="text-muted">
                                        Sin PND
                                    </span>
                                @endforelse
                            </td>

                            {{-- ODS --}}
                            <td style="min-width: 150px;">
                                @forelse($indicador->objetivosOds as $objetivo)
                                    <span
                                        class="badge bg-success mb-1"
                                        title="{{ $objetivo->nombre }}">

                                        {{ $objetivo->codigo }}
                                    </span>
                                @empty
                                    <span class="text-muted">
                                        Sin ODS
                                    </span>
                                @endforelse
                            </td>

                            {{-- META --}}
                            <td>
                                {{ $indicador->meta }}

                                @if(!empty($indicador->unidad_medida))
                                    {{ $indicador->unidad_medida }}
                                @endif
                            </td>

                            {{-- ACTUAL --}}
                            <td>
                                {{ $indicador->valor_actual }}

                                @if(!empty($indicador->unidad_medida))
                                    {{ $indicador->unidad_medida }}
                                @endif
                            </td>

                            {{-- CUMPLIMIENTO --}}
                            <td style="min-width: 190px;">
                                <span class="badge bg-{{ $colorCumplimiento }}">
                                    {{ $estadoCumplimiento }}
                                </span>

                                <div
                                    class="progress mt-2"
                                    style="height: 20px;">

                                    <div
                                        class="progress-bar bg-{{ $colorCumplimiento }}"
                                        role="progressbar"
                                        style="width: {{ min($cumplimiento, 100) }}%;"
                                        aria-valuenow="{{ min($cumplimiento, 100) }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100">

                                        {{ $cumplimiento }}%
                                    </div>
                                </div>
                            </td>

                            {{-- ACCIONES --}}
                            <td>
                                <a
                                    href="{{ route('indicadores.show', $indicador) }}"
                                    class="btn btn-sm btn-secondary">

                                    Ver
                                </a>

                                <a
                                    href="{{ route('indicadores.edit', $indicador) }}"
                                    class="btn btn-sm btn-warning">

                                    Editar
                                </a>

                                <form
                                    action="{{ route('indicadores.destroy', $indicador) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Eliminar este indicador?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger">

                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="9"
                                class="text-center text-muted">

                                No existen indicadores registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($indicadores, 'links'))
            <div class="mt-3">
                {{ $indicadores->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<style>
    .plan-asociado {
        padding: 7px 8px;
        background: #e2e2e2;
        border: 1px solid #999;
    }

    .plan-asociado:last-child {
        margin-bottom: 0 !important;
    }

    .badge {
        white-space: normal;
        text-align: left;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }
</style>

@endsection
