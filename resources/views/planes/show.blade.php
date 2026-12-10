@extends('layouts.app')

@section('content')
@include('exportaciones.botones', ['modulo'=>'planes', 'registro'=>$plan])

@php
    $totalIndicadores = $plan->indicadores?->count() ?? 0;
    $totalSeguimientos = $plan->seguimientos?->count() ?? 0;

    $cumplimientoPromedio = 0;

    if ($totalIndicadores > 0) {
        $cumplimientoPromedio = round(
            $plan->indicadores->avg(function ($indicador) {
                return $indicador->porcentajeCumplimiento();
            }),
            2
        );
    }

    $avanceFisicoPromedio = round(
        $plan->seguimientos?->avg('avance_fisico') ?? 0,
        2
    );

    $avanceFinancieroPromedio = round(
        $plan->seguimientos?->avg('avance_financiero') ?? 0,
        2
    );

    $colorEstado = match($plan->estado) {
        'Aprobado' => 'success',
        'En revisión' => 'primary',
        'Observado' => 'warning',
        'Rechazado' => 'danger',
        default => 'secondary',
    };
@endphp

{{-- =============================================================== --}}
{{-- ENCABEZADO INSTITUCIONAL --}}
{{-- =============================================================== --}}

<div class="encabezado-institucional mb-4">
    <div class="row align-items-center">
        <div class="col-md-2 text-center">
            <img
                src="{{ asset('img/logo-gobierno.png') }}"
                alt="Gobierno del Ecuador"
                class="logo-institucional">
        </div>

        <div class="col-md-8 text-center">
            <div class="institucion-principal">
                SECRETARÍA NACIONAL DE PLANIFICACIÓN
            </div>

            <h2 class="mb-1">
                Sistema Integral de Planificación e Inversión Pública
            </h2>

            <div class="sigla-sistema">
                SIPeIP
            </div>

            <div class="tipo-documento">
                EXPEDIENTE DEL PLAN INSTITUCIONAL
            </div>
        </div>

        <div class="col-md-2 text-center">
            <div class="documento-codigo">
                <strong>Documento</strong><br>
                PI-{{ str_pad($plan->id, 5, '0', STR_PAD_LEFT) }}
            </div>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- BOTONES --}}
{{-- =============================================================== --}}

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">
            {{ $plan->nombre }}
        </h3>

        <small class="text-muted">
            Expediente institucional y alineación estratégica
        </small>
    </div>

    <div>
        <a href="{{ route('planes.pdf', ['plane' => $plan->id]) }}"
   class="btn btn-danger">
    Descargar PDF
        </a>

    <a
        href="{{ route('planes.edit', $plan) }}"
        class="btn btn-warning">

        Editar plan
    </a>

    <a
        href="{{ route('planes.index') }}"
        class="btn btn-secondary">

        Regresar
    </a>
</div>
</div>

{{-- =============================================================== --}}
{{-- RESUMEN EJECUTIVO --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        1. Resumen ejecutivo
    </div>

    <div class="card-body">
        <p class="texto-institucional">
            El presente expediente consolida la información registrada para el
            plan institucional denominado
            <strong>{{ $plan->nombre }}</strong>, correspondiente al periodo
            <strong>{{ $plan->periodo }}</strong> y administrado por
            <strong>{{ $plan->entidad?->nombre ?? 'una entidad no especificada' }}</strong>.
        </p>

        <p class="texto-institucional mb-0">
            El documento permite consultar la alineación del plan con el Plan
            Nacional de Desarrollo y los Objetivos de Desarrollo Sostenible,
            así como sus responsables, indicadores estratégicos, seguimiento
            de ejecución y documentación de respaldo.
        </p>
    </div>
</div>

{{-- =============================================================== --}}
{{-- INDICADORES DE RESUMEN --}}
{{-- =============================================================== --}}

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card resumen-card h-100">
            <div class="card-header">
                Estado
            </div>

            <div class="card-body">
                <span class="badge bg-{{ $colorEstado }} estado-principal">
                    {{ $plan->estado }}
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card resumen-card h-100">
            <div class="card-header">
                Indicadores asociados
            </div>

            <div class="card-body">
                <h3>{{ $totalIndicadores }}</h3>
                <small class="text-muted">Indicadores estratégicos</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card resumen-card h-100">
            <div class="card-header">
                Cumplimiento promedio
            </div>

            <div class="card-body">
                <h3>{{ $cumplimientoPromedio }}%</h3>
                <small class="text-muted">Promedio de indicadores</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card resumen-card h-100">
            <div class="card-header">
                Seguimientos
            </div>

            <div class="card-body">
                <h3>{{ $totalSeguimientos }}</h3>
                <small class="text-muted">Cortes de seguimiento</small>
            </div>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- INFORMACIÓN GENERAL --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        2. Identificación general del plan
    </div>

    <div class="card-body">
        <table class="table table-bordered tabla-expediente mb-0">
            <tbody>
                <tr>
                    <th width="25%">Código del expediente</th>
                    <td>PI-{{ str_pad($plan->id, 5, '0', STR_PAD_LEFT) }}</td>

                    <th width="20%">Estado</th>
                    <td>
                        <span class="badge bg-{{ $colorEstado }}">
                            {{ $plan->estado }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Nombre del plan</th>
                    <td colspan="3">
                        {{ $plan->nombre }}
                    </td>
                </tr>

                <tr>
                    <th>Periodo de ejecución</th>
                    <td>{{ $plan->periodo }}</td>

                    <th>Entidad responsable</th>
                    <td>
                        {{ $plan->entidad?->nombre ?? 'Sin entidad asignada' }}
                    </td>
                </tr>

                <tr>
                    <th>Código institucional</th>
                    <td>
                        {{ $plan->entidad?->codigo_institucional ?? 'No disponible' }}
                    </td>

                    <th>Sector institucional</th>
                    <td>
                        {{ $plan->entidad?->sector ?? 'No disponible' }}
                    </td>
                </tr>

                <tr>
                    <th>Nivel de gobierno</th>
                    <td>
                        {{ $plan->entidad?->nivel_gobierno ?? 'No disponible' }}
                    </td>

                    <th>Tipo de entidad</th>
                    <td>
                        {{ $plan->entidad?->tipo_entidad ?? 'No disponible' }}
                    </td>
                </tr>

                <tr>
                    <th>Fecha de creación</th>
                    <td>
                        {{ $plan->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </td>

                    <th>Última actualización</th>
                    <td>
                        {{ $plan->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- =============================================================== --}}
{{-- DESCRIPCIÓN Y ALCANCE --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        3. Descripción, alcance y finalidad
    </div>

    <div class="card-body">
        @if(!empty($plan->descripcion))
            <p class="texto-institucional mb-0">
                {!! nl2br(e($plan->descripcion)) !!}
            </p>
        @else
            <div class="alert alert-secondary mb-0">
                No se ha registrado una descripción detallada para este plan.
            </div>
        @endif
    </div>
</div>

{{-- =============================================================== --}}
{{-- ALINEACIÓN ESTRATÉGICA --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        4. Alineación estratégica nacional e internacional
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-4">
                <h6 class="subseccion-titulo">
                    Objetivos del Plan Nacional de Desarrollo
                </h6>

                @forelse($plan->objetivosPnd as $objetivo)
                    <div class="objetivo-box pnd-box">
                        <div class="objetivo-codigo">
                            {{ $objetivo->codigo }}
                        </div>

                        <div class="objetivo-nombre">
                            {{ $objetivo->nombre }}
                        </div>

                        @if(!empty($objetivo->descripcion))
                            <div class="objetivo-descripcion">
                                {{ $objetivo->descripcion }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="alert alert-warning">
                        El plan no tiene objetivos PND asociados.
                    </div>
                @endforelse
            </div>

            <div class="col-md-6 mb-4">
                <h6 class="subseccion-titulo">
                    Objetivos de Desarrollo Sostenible
                </h6>

                @forelse($plan->objetivosOds as $objetivo)
                    <div class="objetivo-box ods-box">
                        <div class="objetivo-codigo">
                            {{ $objetivo->codigo }}
                        </div>

                        <div class="objetivo-nombre">
                            {{ $objetivo->nombre }}
                        </div>

                        @if(!empty($objetivo->descripcion))
                            <div class="objetivo-descripcion">
                                {{ $objetivo->descripcion }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="alert alert-warning">
                        El plan no tiene objetivos ODS asociados.
                    </div>
                @endforelse
            </div>
        </div>

        <table class="table table-bordered tabla-expediente mb-0">
            <tbody>
                <tr>
                    <th width="25%">Política pública relacionada</th>
                    <td>
                        {{ $plan->politica_publica ?: 'No registrada' }}
                    </td>
                </tr>

                <tr>
                    <th>Meta nacional relacionada</th>
                    <td>
                        {{ $plan->meta_nacional ?: 'No registrada' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- =============================================================== --}}
{{-- RESPONSABLES --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        5. Responsables institucionales
    </div>

    <div class="card-body">
        <table class="table table-bordered tabla-expediente mb-0">
            <tbody>
                <tr>
                    <th width="25%">Responsable</th>
                    <td>
                        {{ $plan->responsable ?: 'No asignado' }}
                    </td>

                    <th width="20%">Cargo</th>
                    <td>
                        {{ $plan->cargo_responsable ?: 'No registrado' }}
                    </td>
                </tr>

                <tr>
                    <th>Unidad administrativa</th>
                    <td>
                        {{ $plan->unidad_administrativa ?: 'No registrada' }}
                    </td>

                    <th>Correo institucional</th>
                    <td>
                        @if($plan->correo_responsable)
                            <a href="mailto:{{ $plan->correo_responsable }}">
                                {{ $plan->correo_responsable }}
                            </a>
                        @else
                            No registrado
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- =============================================================== --}}
{{-- INDICADORES --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        6. Indicadores estratégicos asociados
    </div>

    <div class="card-body">
        @if($plan->indicadores->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered table-hover tabla-expediente">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Indicador</th>
                            <th>Tipo</th>
                            <th>Meta</th>
                            <th>Valor actual</th>
                            <th>Cumplimiento</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($plan->indicadores as $indicador)
                            @php
                                $cumplimiento = $indicador->porcentajeCumplimiento();
                                $colorIndicador = $indicador->colorCumplimiento();
                            @endphp

                            <tr>
                                <td>
                                    <a href="{{ route('indicadores.show', $indicador) }}">
                                        {{ $indicador->codigo }}
                                    </a>
                                </td>

                                <td>{{ $indicador->nombre }}</td>

                                <td>
                                    {{ $indicador->tipo_indicador ?: 'No definido' }}
                                </td>

                                <td>
                                    {{ $indicador->meta }}
                                    {{ $indicador->unidad_medida }}
                                </td>

                                <td>
                                    {{ $indicador->valor_actual }}
                                    {{ $indicador->unidad_medida }}
                                </td>

                                <td style="min-width: 160px;">
                                    <div class="progress" style="height: 19px;">
                                        <div
                                            class="progress-bar bg-{{ $colorIndicador }}"
                                            style="width: {{ min($cumplimiento, 100) }}%;">

                                            {{ $cumplimiento }}%
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-{{ $colorIndicador }}">
                                        {{ $indicador->estadoCumplimiento() }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-secondary mb-0">
                El plan no tiene indicadores estratégicos asociados.
            </div>
        @endif
    </div>
</div>

{{-- =============================================================== --}}
{{-- SEGUIMIENTO --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        7. Seguimiento de ejecución
    </div>

    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="seguimiento-resumen">
                    <strong>Avance físico promedio</strong>
                    <h4>{{ $avanceFisicoPromedio }}%</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="seguimiento-resumen">
                    <strong>Avance financiero promedio</strong>
                    <h4>{{ $avanceFinancieroPromedio }}%</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="seguimiento-resumen">
                    <strong>Total de seguimientos</strong>
                    <h4>{{ $totalSeguimientos }}</h4>
                </div>
            </div>
        </div>

        @if($plan->seguimientos->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered table-hover tabla-expediente">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Periodo evaluado</th>
                            <th>Avance físico</th>
                            <th>Avance financiero</th>
                            <th>Riesgo</th>
                            <th>Estado</th>
                            <th>Responsable</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($plan->seguimientos as $seguimiento)
                            <tr>
                                <td>
                                    {{ optional($seguimiento->fecha_reporte)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $seguimiento->periodo_evaluado ?: 'No registrado' }}
                                </td>

                                <td>{{ $seguimiento->avance_fisico }}%</td>

                                <td>{{ $seguimiento->avance_financiero }}%</td>

                                <td>{{ $seguimiento->riesgo }}</td>

                                <td>{{ $seguimiento->estado }}</td>

                                <td>
                                    {{ $seguimiento->responsable ?: 'No asignado' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-secondary mb-0">
                El plan todavía no tiene seguimientos registrados.
            </div>
        @endif
    </div>
</div>

{{-- =============================================================== --}}
{{-- DOCUMENTACIÓN --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        8. Documentación de respaldo
    </div>

    <div class="card-body">
        @if(!empty($plan->archivo_nombre))
            <table class="table table-bordered tabla-expediente mb-0">
                <tbody>
                    <tr>
                        <th width="25%">Nombre del archivo</th>
                        <td>{{ $plan->archivo_nombre }}</td>
                    </tr>

                    <tr>
                        <th>Tipo de archivo</th>
                        <td>
                            {{ strtoupper($plan->archivo_tipo ?: 'No identificado') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Ubicación de almacenamiento</th>
                        <td>
                            {{ $plan->archivo_path }}
                        </td>
                    </tr>

                    <tr>
                        <th>Acción</th>
                        <td>
                            @if(!empty($plan->archivo_path))
                                <a
                                    href="{{ asset('storage/' . $plan->archivo_path) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-secondary">

                                    Abrir documento
                                </a>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        @else
            <div class="alert alert-secondary mb-0">
                No se ha cargado documentación de respaldo para este plan.
            </div>
        @endif
    </div>
</div>

{{-- =============================================================== --}}
{{-- OBSERVACIONES --}}
{{-- =============================================================== --}}

<div class="card mb-4">
    <div class="card-header seccion-titulo">
        9. Observaciones, revisión y recomendaciones
    </div>

    <div class="card-body">
        @if(!empty($plan->observaciones))
            <div class="observaciones-box">
                {!! nl2br(e($plan->observaciones)) !!}
            </div>
        @else
            <div class="alert alert-secondary mb-0">
                No se han registrado observaciones para este plan.
            </div>
        @endif
    </div>
</div>



<div class="pie-expediente text-center">
    Sistema Integral de Planificación e Inversión Pública — SIPeIP<br>
    Documento generado el {{ now()->format('d/m/Y H:i') }}
</div>

<style>
    .encabezado-institucional {
        padding: 18px;
        background: #ececec;
        border: 2px solid;
        border-color: #fff #666 #666 #fff;
    }

    .logo-institucional {
        max-width: 120px;
        max-height: 70px;
        object-fit: contain;
    }

    .institucion-principal {
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .sigla-sistema {
        font-size: 18px;
        font-weight: bold;
    }

    .tipo-documento {
        margin-top: 7px;
        padding-top: 7px;
        border-top: 1px solid #777;
        font-weight: bold;
    }

    .documento-codigo {
        padding: 10px;
        background: #ddd;
        border: 1px solid #888;
    }

    .seccion-titulo {
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .subseccion-titulo {
        padding-bottom: 7px;
        border-bottom: 1px solid #888;
        font-weight: bold;
    }

    .texto-institucional {
        text-align: justify;
        line-height: 1.7;
    }

    .resumen-card .card-body {
        text-align: center;
    }

    .estado-principal {
        font-size: 15px;
        padding: 10px 14px;
    }

    .tabla-expediente th {
        background: #e3e3e3;
        font-weight: bold;
    }

    .tabla-expediente thead th {
        background: #555;
        color: white;
    }

    .objetivo-box {
        padding: 10px;
        margin-bottom: 8px;
        border: 1px solid #888;
        background: #f1f1f1;
    }

    .pnd-box {
        border-left: 5px solid #596775;
    }

    .ods-box {
        border-left: 5px solid #6d7d68;
    }

    .objetivo-codigo {
        font-weight: bold;
    }

    .objetivo-nombre {
        margin-top: 3px;
    }

    .objetivo-descripcion {
        margin-top: 5px;
        color: #555;
        font-size: 13px;
    }

    .seguimiento-resumen {
        height: 100%;
        padding: 14px;
        text-align: center;
        background: #e3e3e3;
        border: 1px solid #888;
    }

    .seguimiento-resumen h4 {
        margin-top: 8px;
        margin-bottom: 0;
    }

    .observaciones-box {
        min-height: 100px;
        padding: 14px;
        background: #f2f2f2;
        border: 1px solid #888;
        line-height: 1.6;
    }

    .firmas-contenedor {
        padding-top: 65px;
        padding-bottom: 20px;
    }

    .linea-firma {
        width: 80%;
        margin: 0 auto 8px;
        border-top: 1px solid #222;
    }

    .pie-expediente {
        padding: 15px;
        margin-top: 25px;
        border-top: 1px solid #888;
        color: #555;
        font-size: 12px;
    }
</style>

@endsection
