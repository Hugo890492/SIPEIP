@extends('layouts.app')

@section('content')

@php
    $objetivosPND = [
        'PND-01 Seguridad integral y paz ciudadana',
        'PND-02 Desarrollo social y reducción de desigualdades',
        'PND-03 Educación, salud y bienestar',
        'PND-04 Reactivación económica y empleo',
        'PND-05 Infraestructura, movilidad y conectividad',
        'PND-06 Transición ecológica y gestión ambiental',
        'PND-07 Desarrollo territorial y gestión de riesgos',
        'PND-08 Institucionalidad, transparencia y eficiencia pública',
        'PND-09 Planificación, inversión pública y sostenibilidad fiscal',
    ];

    $objetivosODS = [
        'ODS-01 Fin de la pobreza',
        'ODS-02 Hambre cero',
        'ODS-03 Salud y bienestar',
        'ODS-04 Educación de calidad',
        'ODS-05 Igualdad de género',
        'ODS-06 Agua limpia y saneamiento',
        'ODS-07 Energía asequible y no contaminante',
        'ODS-08 Trabajo decente y crecimiento económico',
        'ODS-09 Industria, innovación e infraestructura',
        'ODS-10 Reducción de las desigualdades',
        'ODS-11 Ciudades y comunidades sostenibles',
        'ODS-12 Producción y consumo responsables',
        'ODS-13 Acción por el clima',
        'ODS-14 Vida submarina',
        'ODS-15 Vida de ecosistemas terrestres',
        'ODS-16 Paz, justicia e instituciones sólidas',
        'ODS-17 Alianzas para lograr los objetivos',
    ];

    $tiposIndicador = [
        'Estratégico',
        'Gestión',
        'Resultado',
        'Impacto',
        'Operativo',
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Metas e Indicadores Estratégicos</h2>
        <small class="text-muted">
            Indicadores vinculados al PND, ODS y planes institucionales.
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

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">Indicadores</div>
            <div class="card-body">
                <h3>{{ $totalIndicadores ?? 0 }}</h3>
                <small>Total registrados</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-header">Cumplidos</div>
            <div class="card-body">
                <h3>{{ $cumplidos ?? 0 }}</h3>
                <small>Meta alcanzada</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-header">Seguimiento</div>
            <div class="card-body">
                <h3>{{ $enSeguimiento ?? 0 }}</h3>
                <small>Requieren control</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-header">Críticos</div>
            <div class="card-body">
                <h3>{{ $criticos ?? 0 }}</h3>
                <small>Bajo cumplimiento</small>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        Filtros de búsqueda
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('indicadores.index') }}">
            <div class="row g-2">
                <div class="col-md-4">
                    <label>Buscar</label>
                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Código, indicador o responsable"
                        value="{{ request('buscar', $buscar ?? '') }}">
                </div>

                <div class="col-md-2">
                    <label>Tipo</label>
                    <select name="tipo_indicador" class="form-select">
                        <option value="">Todos</option>
                        @foreach($tiposIndicador as $tipoItem)
                            <option value="{{ $tipoItem }}" {{ request('tipo_indicador') == $tipoItem ? 'selected' : '' }}>
                                {{ $tipoItem }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>PND</label>
                    <select name="objetivo_pnd" class="form-select">
                        <option value="">Todos</option>
                        @foreach($objetivosPND as $objetivo)
                            <option value="{{ $objetivo }}" {{ request('objetivo_pnd') == $objetivo ? 'selected' : '' }}>
                                {{ $objetivo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>ODS</label>
                    <select name="objetivo_ods" class="form-select">
                        <option value="">Todos</option>
                        @foreach($objetivosODS as $odsItem)
                            <option value="{{ $odsItem }}" {{ request('objetivo_ods') == $odsItem ? 'selected' : '' }}>
                                {{ $odsItem }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12 mt-3">
                    <button class="btn btn-dark">
                        Buscar
                    </button>

                    <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">
                        Limpiar
                    </a>
                </div>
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
                    @php
                        $cumplimiento = $indicador->porcentajeCumplimiento();
                        $estado = $indicador->estadoCumplimiento();
                        $color = $indicador->colorCumplimiento();
                    @endphp

                    <tr>
                        <td>{{ $indicador->codigo }}</td>

                        <td>
                            <strong>{{ $indicador->nombre }}</strong>

                            @if($indicador->tipo_indicador)
                                <br>
                                <span class="badge bg-secondary">
                                    {{ $indicador->tipo_indicador }}
                                </span>
                            @endif

                            @if($indicador->objetivo_pnd)
                                <br>
                                <small><strong>PND:</strong> {{ $indicador->objetivo_pnd }}</small>
                            @endif

                            @if($indicador->objetivo_ods)
                                <br>
                                <small><strong>ODS:</strong> {{ $indicador->objetivo_ods }}</small>
                            @endif
                        </td>

                        <td>{{ $indicador->plan->nombre ?? 'Sin plan' }}</td>

                        <td>{{ $indicador->meta }} {{ $indicador->unidad_medida }}</td>

                        <td>{{ $indicador->valor_actual }} {{ $indicador->unidad_medida }}</td>

                        <td>
                            <span class="badge bg-{{ $color }}">
                                {{ $estado }}
                            </span>

                            <div class="progress mt-2" style="height: 20px;">
                                <div
                                    class="progress-bar bg-{{ $color }}"
                                    style="width: {{ min($cumplimiento, 100) }}%;">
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
