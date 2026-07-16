@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            Detalle del Indicador Estratégico
        </h2>

        <small class="text-muted">
            Información completa del indicador, su alineación estratégica y cumplimiento.
        </small>
    </div>

    <div>
        <a href="{{ route('indicadores.edit',$indicador) }}" class="btn btn-warning">
            Editar
        </a>

        <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">
            Volver
        </a>
    </div>
</div>


{{-- ======================================================= --}}
{{-- IDENTIFICACIÓN --}}
{{-- ======================================================= --}}

<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>1. Identificación del indicador</strong>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3">
                <strong>Código</strong>
                <p>{{ $indicador->codigo }}</p>
            </div>

            <div class="col-md-6">
                <strong>Nombre</strong>
                <p>{{ $indicador->nombre }}</p>
            </div>

            <div class="col-md-3">
                <strong>Tipo</strong>
                <p>{{ $indicador->tipo_indicador }}</p>
            </div>

        </div>

    </div>
</div>



{{-- ======================================================= --}}
{{-- PLANES --}}
{{-- ======================================================= --}}

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>2. Planes institucionales relacionados</strong>
    </div>

    <div class="card-body">

        @forelse($indicador->planes as $plan)

            <div class="border rounded p-3 mb-3 bg-light">

                <h5 class="mb-2">
                    {{ $plan->nombre }}
                </h5>

                <table class="table table-sm mb-0">

                    <tr>
                        <th width="220">Entidad pública</th>
                        <td>{{ $plan->entidad->nombre ?? 'Sin entidad' }}</td>
                    </tr>

                    <tr>
                        <th>Periodo</th>
                        <td>{{ $plan->periodo }}</td>
                    </tr>

                    <tr>
                        <th>Estado</th>
                        <td>{{ $plan->estado }}</td>
                    </tr>

                </table>

            </div>

        @empty

            <div class="alert alert-warning mb-0">

                Este indicador no posee planes institucionales asociados.

            </div>

        @endforelse

    </div>

</div>



{{-- ======================================================= --}}
{{-- PND --}}
{{-- ======================================================= --}}

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>3. Objetivos del Plan Nacional de Desarrollo</strong>

    </div>

    <div class="card-body">

        @forelse($indicador->objetivosPnd as $objetivo)

            <div class="border rounded p-3 mb-3">

                <strong>{{ $objetivo->codigo }}</strong>

                <br>

                {{ $objetivo->nombre }}

            </div>

        @empty

            <div class="alert alert-secondary mb-0">

                No existen objetivos PND asociados.

            </div>

        @endforelse

    </div>

</div>



{{-- ======================================================= --}}
{{-- ODS --}}
{{-- ======================================================= --}}

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>4. Objetivos de Desarrollo Sostenible</strong>

    </div>

    <div class="card-body">

        @forelse($indicador->objetivosOds as $objetivo)

            <div class="border rounded p-3 mb-3">

                <strong>{{ $objetivo->codigo }}</strong>

                <br>

                {{ $objetivo->nombre }}

            </div>

        @empty

            <div class="alert alert-secondary mb-0">

                No existen objetivos ODS asociados.

            </div>

        @endforelse

    </div>

</div>



{{-- ======================================================= --}}
{{-- MEDICIÓN --}}
{{-- ======================================================= --}}

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>5. Medición del indicador</strong>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3">

                <strong>Línea base</strong>

                <p>

                    {{ $indicador->linea_base }}

                    {{ $indicador->unidad_medida }}

                </p>

            </div>

            <div class="col-md-3">

                <strong>Meta</strong>

                <p>

                    {{ $indicador->meta }}

                    {{ $indicador->unidad_medida }}

                </p>

            </div>

            <div class="col-md-3">

                <strong>Valor actual</strong>

                <p>

                    {{ $indicador->valor_actual }}

                    {{ $indicador->unidad_medida }}

                </p>

            </div>

            <div class="col-md-3">

                <strong>Periodicidad</strong>

                <p>{{ $indicador->periodicidad }}</p>

            </div>

        </div>

    </div>

</div>



{{-- ======================================================= --}}
{{-- CUMPLIMIENTO --}}
{{-- ======================================================= --}}

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>6. Estado de cumplimiento</strong>

    </div>

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-4">

                <h3>

                    {{ $indicador->porcentajeCumplimiento() }} %

                </h3>

                <span class="badge bg-{{ $indicador->colorCumplimiento() }}">

                    {{ $indicador->estadoCumplimiento() }}

                </span>

            </div>

            <div class="col-md-8">

                <div class="progress" style="height:35px;">

                    <div
                        class="progress-bar bg-{{ $indicador->colorCumplimiento() }}"
                        role="progressbar"
                        style="width: {{ min($indicador->porcentajeCumplimiento(),100) }}%;">

                        {{ $indicador->porcentajeCumplimiento() }} %

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



{{-- ======================================================= --}}
{{-- RESPONSABLE --}}
{{-- ======================================================= --}}

<div class="card shadow-sm">

    <div class="card-header">

        <strong>7. Responsable</strong>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>

                <th width="250">

                    Responsable

                </th>

                <td>

                    {{ $indicador->responsable }}

                </td>

            </tr>

            <tr>

                <th>

                    Estado del registro

                </th>

                <td>

                    @if($indicador->estado)

                        <span class="badge bg-success">

                            Activo

                        </span>

                    @else

                        <span class="badge bg-danger">

                            Inactivo

                        </span>

                    @endif

                </td>

            </tr>

            <tr>

                <th>

                    Fecha de creación

                </th>

                <td>

                    {{ $indicador->created_at?->format('d/m/Y H:i') }}

                </td>

            </tr>

            <tr>

                <th>

                    Última actualización

                </th>

                <td>

                    {{ $indicador->updated_at?->format('d/m/Y H:i') }}

                </td>

            </tr>

        </table>

    </div>

</div>

@endsection
