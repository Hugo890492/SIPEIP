<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Reporte de Indicadores Estratégicos</title>

    <style>
        @page {
            margin: 105px 28px 55px 28px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #222;
            line-height: 1.35;
        }

        header {
            position: fixed;
            top: -85px;
            left: 0;
            right: 0;
            height: 72px;
            border-bottom: 2px solid #555;
            padding-bottom: 7px;
        }

        footer {
            position: fixed;
            bottom: -38px;
            left: 0;
            right: 0;
            height: 28px;
            border-top: 1px solid #888;
            padding-top: 5px;
            text-align: center;
            font-size: 7px;
            color: #555;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
        }

        .logo-cell {
            width: 18%;
        }

        .title-cell {
            width: 64%;
            text-align: center;
        }

        .code-cell {
            width: 18%;
            text-align: right;
        }

        .logo {
            max-width: 110px;
            max-height: 55px;
        }

        .institution {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .system-name {
            margin-top: 3px;
            font-size: 13px;
            font-weight: bold;
        }

        .document-name {
            margin-top: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .document-code {
            display: inline-block;
            padding: 6px;
            border: 1px solid #777;
            background: #eee;
            text-align: center;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 16px;
            text-align: center;
        }

        .subtitle {
            margin-bottom: 12px;
            text-align: center;
            color: #555;
        }

        .summary {
            margin-bottom: 12px;
            padding: 8px;
            border: 1px solid #999;
            background: #f2f2f2;
            text-align: justify;
        }

        .stats {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .stats td {
            width: 20%;
            padding: 7px;
            border: 1px solid #999;
            background: #eee;
            text-align: center;
        }

        .stat-value {
            margin-top: 3px;
            font-size: 13px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            padding: 4px;
            border: 1px solid #777;
            vertical-align: top;
        }

        table.data th {
            background: #555;
            color: #fff;
            font-size: 7px;
            text-align: center;
        }

        .plan-item {
            margin-bottom: 4px;
            padding-bottom: 4px;
            border-bottom: 1px dotted #aaa;
        }

        .plan-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .plan-name {
            font-weight: bold;
        }

        .small {
            font-size: 7px;
            color: #444;
        }

        .objective-code {
            display: inline-block;
            margin: 0 2px 2px 0;
            padding: 2px 4px;
            border: 1px solid #888;
            background: #eee;
            white-space: nowrap;
        }

        .progress-container {
            width: 100%;
            height: 12px;
            border: 1px solid #777;
            background: #eee;
        }

        .progress-value {
            height: 12px;
            background: #666;
            color: #fff;
            font-size: 6px;
            line-height: 12px;
            text-align: center;
        }

        .status {
            display: inline-block;
            margin-top: 3px;
            padding: 2px 4px;
            border: 1px solid #777;
            background: #ddd;
            font-size: 7px;
            font-weight: bold;
        }

        .empty {
            color: #666;
            font-style: italic;
        }

        .page-break-avoid {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

<header>
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @php
                    $logoPath = public_path('img/logo-gobierno.png');
                @endphp

                @if(file_exists($logoPath))
                    <img
                        src="{{ $logoPath }}"
                        alt="Gobierno del Ecuador"
                        class="logo">
                @endif
            </td>

            <td class="title-cell">
                <div class="institution">
                    Secretaría Nacional de Planificación
                </div>

                <div class="system-name">
                    Sistema Integral de Planificación e Inversión Pública
                </div>

                <div class="document-name">
                    Reporte de Indicadores Estratégicos
                </div>
            </td>

            <td class="code-cell">
                <div class="document-code">
                    <strong>Reporte</strong><br>
                    IND-{{ now()->format('Ymd') }}
                </div>
            </td>
        </tr>
    </table>
</header>

<footer>
    SIPeIP — Reporte generado el {{ now()->format('d/m/Y H:i') }}
</footer>

@php
    $totalIndicadores = $indicadores->count();

    $cumplidos = $indicadores->filter(function ($indicador) {
        return $indicador->estadoCumplimiento() === 'Cumplido';
    })->count();

    $enSeguimiento = $indicadores->filter(function ($indicador) {
        return in_array(
            $indicador->estadoCumplimiento(),
            ['En progreso', 'En seguimiento'],
            true
        );
    })->count();

    $criticos = $indicadores->filter(function ($indicador) {
        return $indicador->estadoCumplimiento() === 'Crítico';
    })->count();

    $promedioCumplimiento = $totalIndicadores > 0
        ? round(
            $indicadores->avg(function ($indicador) {
                return $indicador->porcentajeCumplimiento();
            }),
            2
        )
        : 0;
@endphp

<main>
    <h1>Reporte de Indicadores Estratégicos</h1>

    <div class="subtitle">
        Metas, valores actuales, cumplimiento, planes institucionales,
        PND, ODS y responsables
    </div>

    <div class="summary">
        Este reporte consolida los indicadores estratégicos registrados en el
        SIPeIP y presenta su vinculación con los planes institucionales,
        objetivos del Plan Nacional de Desarrollo y Objetivos de Desarrollo
        Sostenible. También incorpora los valores de línea base, meta,
        resultado actual y porcentaje de cumplimiento.
    </div>

    <table class="stats">
        <tr>
            <td>
                Total
                <div class="stat-value">{{ $totalIndicadores }}</div>
            </td>

            <td>
                Cumplidos
                <div class="stat-value">{{ $cumplidos }}</div>
            </td>

            <td>
                En seguimiento
                <div class="stat-value">{{ $enSeguimiento }}</div>
            </td>

            <td>
                Críticos
                <div class="stat-value">{{ $criticos }}</div>
            </td>

            <td>
                Cumplimiento promedio
                <div class="stat-value">{{ $promedioCumplimiento }}%</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="6%">Código</th>
                <th width="14%">Indicador</th>
                <th width="19%">Planes asociados</th>
                <th width="9%">PND</th>
                <th width="9%">ODS</th>
                <th width="7%">Línea base</th>
                <th width="7%">Meta</th>
                <th width="7%">Actual</th>
                <th width="12%">Cumplimiento</th>
                <th width="10%">Responsable</th>
            </tr>
        </thead>

        <tbody>
            @forelse($indicadores as $indicador)
                @php
                    $cumplimiento = $indicador->porcentajeCumplimiento();
                @endphp

                <tr class="page-break-avoid">
                    <td>
                        <strong>{{ $indicador->codigo }}</strong>
                    </td>

                    <td>
                        <strong>{{ $indicador->nombre }}</strong>

                        @if($indicador->tipo_indicador)
                            <br>
                            <span class="small">
                                Tipo: {{ $indicador->tipo_indicador }}
                            </span>
                        @endif

                        @if($indicador->periodicidad)
                            <br>
                            <span class="small">
                                Periodicidad: {{ $indicador->periodicidad }}
                            </span>
                        @endif
                    </td>

                    <td>
                        @forelse($indicador->planes as $plan)
                            <div class="plan-item">
                                <div class="plan-name">
                                    {{ $plan->nombre }}
                                </div>

                                <div class="small">
                                    {{ $plan->entidad?->nombre ?? 'Sin entidad asignada' }}
                                </div>

                                @if($plan->periodo)
                                    <div class="small">
                                        Periodo: {{ $plan->periodo }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <span class="empty">
                                Sin planes asociados
                            </span>
                        @endforelse
                    </td>

                    <td>
                        @forelse($indicador->objetivosPnd as $objetivo)
                            <span
                                class="objective-code"
                                title="{{ $objetivo->nombre }}">

                                {{ $objetivo->codigo }}
                            </span>
                        @empty
                            <span class="empty">Sin PND</span>
                        @endforelse
                    </td>

                    <td>
                        @forelse($indicador->objetivosOds as $objetivo)
                            <span
                                class="objective-code"
                                title="{{ $objetivo->nombre }}">

                                {{ $objetivo->codigo }}
                            </span>
                        @empty
                            <span class="empty">Sin ODS</span>
                        @endforelse
                    </td>

                    <td>
                        {{ $indicador->linea_base }}

                        @if($indicador->unidad_medida)
                            {{ $indicador->unidad_medida }}
                        @endif
                    </td>

                    <td>
                        {{ $indicador->meta }}

                        @if($indicador->unidad_medida)
                            {{ $indicador->unidad_medida }}
                        @endif
                    </td>

                    <td>
                        {{ $indicador->valor_actual }}

                        @if($indicador->unidad_medida)
                            {{ $indicador->unidad_medida }}
                        @endif
                    </td>

                    <td>
                        <div class="progress-container">
                            <div
                                class="progress-value"
                                style="width: {{ min($cumplimiento, 100) }}%;">

                                {{ $cumplimiento }}%
                            </div>
                        </div>

                        <div class="status">
                            {{ $indicador->estadoCumplimiento() }}
                        </div>
                    </td>

                    <td>
                        {{ $indicador->responsable ?: 'No asignado' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">
                        No existen indicadores registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</main>

</body>
</html>
