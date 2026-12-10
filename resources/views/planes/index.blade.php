@extends('layouts.app')

@section('content')
@include('exportaciones.botones', ['modulo'=>'planes'])

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Planes Institucionales</h2>

        <small class="text-muted">
            RF-03: Registro, consulta, edición, carga documental y control de estado.
        </small>
    </div>

    <a href="{{ route('planes.create') }}" class="btn btn-primary">
        Nuevo Plan Institucional
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card mb-3">
    <div class="card-header">
        Filtros de consulta
    </div>

    <div class="card-body">
        <form
            method="GET"
            action="{{ route('planes.index') }}"
            class="row g-2">

            <div class="col-md-6">
                <label for="buscar" class="form-label">
                    Buscar
                </label>

                <input
                    type="text"
                    name="buscar"
                    id="buscar"
                    class="form-control"
                    placeholder="Buscar por nombre, periodo, entidad, responsable, PND u ODS"
                    value="{{ request('buscar', $buscar ?? '') }}">
            </div>

            <div class="col-md-4">
                <label for="estado" class="form-label">
                    Estado
                </label>

                <select
                    name="estado"
                    id="estado"
                    class="form-select">

                    <option value="">
                        Todos los estados
                    </option>

                    <option
                        value="Borrador"
                        {{ request('estado', $estado ?? '') === 'Borrador' ? 'selected' : '' }}>

                        Borrador
                    </option>

                    <option
                        value="En revisión"
                        {{ request('estado', $estado ?? '') === 'En revisión' ? 'selected' : '' }}>

                        En revisión
                    </option>

                    <option
                        value="Aprobado"
                        {{ request('estado', $estado ?? '') === 'Aprobado' ? 'selected' : '' }}>

                        Aprobado
                    </option>

                    <option
                        value="Observado"
                        {{ request('estado', $estado ?? '') === 'Observado' ? 'selected' : '' }}>

                        Observado
                    </option>

                    <option
                        value="Rechazado"
                        {{ request('estado', $estado ?? '') === 'Rechazado' ? 'selected' : '' }}>

                        Rechazado
                    </option>
                </select>
            </div>

@include('partials.filtro_select',['campo'=>'entidad_publica_id','etiqueta'=>'Entidad pública','opciones'=>$opcionesEntidades,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'periodo','etiqueta'=>'Período','opciones'=>$opcionesPeriodos,'todos'=>'Todos','clase'=>'col-md-3'])
            <div class="col-md-2 d-grid">
                <label class="form-label">&nbsp;</label>

                <button
                    type="submit"
                    class="btn btn-dark">

                    Filtrar
                </button>
            </div>

            <div class="col-md-12 mt-3">
                <a
                    href="{{ route('planes.index') }}"
                    class="btn btn-secondary">

                    Limpiar filtros
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Listado de planes institucionales
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Plan institucional</th>
                        <th>Entidad pública</th>
                        <th>Periodo</th>
                        <th>PND</th>
                        <th>ODS</th>
                        <th>Indicadores</th>
                        <th>Seguimientos</th>
                        <th>Estado</th>
                        <th width="290">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($planes as $plan)
                        @php
                            $colorEstado = match($plan->estado) {
                                'Aprobado' => 'success',
                                'En revisión' => 'primary',
                                'Observado' => 'warning',
                                'Rechazado' => 'danger',
                                default => 'secondary',
                            };
                        @endphp

                        <tr>
                            <td style="min-width: 230px;">
                                <strong>
                                    {{ $plan->nombre }}
                                </strong>

                                @if(!empty($plan->descripcion))
                                    <br>

                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($plan->descripcion, 90) }}
                                    </small>
                                @endif
                            </td>

                            <td style="min-width: 210px;">
                                <strong>
                                    {{ $plan->entidad?->nombre ?? 'Sin entidad asignada' }}
                                </strong>

                                @if(!empty($plan->entidad?->codigo_institucional))
                                    <br>

                                    <small class="text-muted">
                                        Código:
                                        {{ $plan->entidad->codigo_institucional }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                {{ $plan->periodo }}
                            </td>

                            <td style="min-width: 130px;">
                                @forelse($plan->objetivosPnd as $objetivo)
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

                            <td style="min-width: 130px;">
                                @forelse($plan->objetivosOds as $objetivo)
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

                            <td class="text-center">
                                {{ $plan->indicadores->count() }}
                            </td>

                            <td class="text-center">
                                {{ $plan->seguimientos->count() }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $colorEstado }}">
                                    {{ $plan->estado }}
                                </span>
                            </td>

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

                                @if(Route::has('planes.pdf'))
                                    <a
                                        href="{{ route('planes.pdf', $plan) }}"
                                        class="btn btn-sm btn-danger">

                                        PDF
                                    </a>
                                @endif

                                <form
                                    action="{{ route('planes.destroy', $plan) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Está seguro de eliminar este plan institucional?')">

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

                                No existen planes institucionales registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($planes, 'links'))
            <div class="mt-3">
                {{ $planes->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<style>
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
