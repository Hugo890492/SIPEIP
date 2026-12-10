<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>
        Expediente del Plan Institucional
    </title>

    <style>
        @page {
            margin: 125px 35px 65px 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
            line-height: 1.45;
        }

        header {
            position: fixed;
            top: -105px;
            left: 0;
            right: 0;
            height: 90px;
            border-bottom: 2px solid #555;
            padding-bottom: 8px;
        }

        footer {
            position: fixed;
            bottom: -48px;
            left: 0;
            right: 0;
            height: 35px;
            border-top: 1px solid #888;
            padding-top: 6px;
            text-align: center;
            font-size: 8px;
            color: #555;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        .logo-cell {
            width: 18%;
            text-align: left;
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
            max-width: 115px;
            max-height: 60px;
        }

        .institution {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .system-name {
            margin-top: 3px;
            font-size: 14px;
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
            padding: 7px;
            border: 1px solid #777;
            background: #eee;
            text-align: center;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 17px;
        }

        h2 {
            margin: 14px 0 7px;
            padding: 6px 8px;
            background: #555;
            color: #fff;
            font-size: 11px;
            text-transform: uppercase;
        }

        h3 {
            margin: 7px 0 5px;
            font-size: 10px;
        }

        .summary {
            border: 1px solid #999;
            background: #f2f2f2;
            padding: 10px;
            text-align: justify;
        }

        .summary p {
            margin: 0 0 7px;
        }

        .summary p:last-child {
            margin-bottom: 0;
        }

        .metrics {
            width: 100%;
            margin: 10px 0;
            border-collapse: collapse;
        }

        .metrics td {
            width: 25%;
            padding: 8px;
            border: 1px solid #999;
            background: #eee;
            text-align: center;
        }

        .metric-value {
            margin-top: 4px;
            font-size: 15px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.data th,
        table.data td {
            padding: 5px;
            border: 1px solid #999;
            vertical-align: top;
        }

        table.data th {
            background: #ddd;
            font-weight: bold;
            text-align: left;
        }

        table.data thead th {
            background: #555;
            color: white;
            text-align: center;
        }

        .objective {
            margin-bottom: 6px;
            padding: 7px;
            border: 1px solid #999;
            background: #f4f4f4;
            page-break-inside: avoid;
        }

        .objective-code {
            font-weight: bold;
        }

        .objective-description {
            margin-top: 3px;
            color: #444;
        }

        .two-columns {
            width: 100%;
            border-collapse: collapse;
        }

        .two-columns td {
            width: 50%;
            padding-right: 6px;
            vertical-align: top;
        }

        .two-columns td:last-child {
            padding-right: 0;
            padding-left: 6px;
        }

        .status {
            display: inline-block;
            padding: 3px 6px;
            border: 1px solid #777;
            background: #ddd;
            font-weight: bold;
        }

        .progress-container {
            width: 100%;
            height: 13px;
            border: 1px solid #777;
            background: #eee;
        }

        .progress-value {
            height: 13px;
            background: #777;
            color: white;
            font-size: 7px;
            line-height: 13px;
            text-align: center;
        }

        .empty {
            padding: 8px;
            border: 1px solid #aaa;
            background: #f4f4f4;
            color: #555;
        }

        .observations {
            min-height: 80px;
            padding: 10px;
            border: 1px solid #999;
            background: #f6f6f6;
            text-align: justify;
        }

        .signatures {
            width: 100%;
            margin-top: 55px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signatures td {
            width: 33.33%;
            padding: 0 15px;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-line {
            border-top: 1px solid #222;
            padding-top: 5px;
        }

        .page-break {
            page-break-before: always;
        }

        .avoid-break {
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
                    Expediente del Plan Institucional
                </div>
            </td>

            <td class="code-cell">
                <div class="document-code">
                    <strong>Documento</strong><br>
                    PI-{{ str_pad($plan->id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </td>
        </tr>
    </table>
</header>

<footer>
    Sistema Integral de Planificación e Inversión Pública — SIPeIP<br>
    Documento generado el {{ now()->format('d/m/Y H:i') }}
</footer>

<main>
    <h1>{{ $plan->nombre }}</h1>

    <div>
        Entidad responsable:
        <strong>
            {{ $plan->entidad?->nombre ?? 'Sin entidad asignada' }}
        </strong>
    </div>

    <div>
        Periodo:
        <strong>{{ $plan->periodo }}</strong>
        |
        Estado:
        <span class="status">{{ $plan->estado }}</span>
    </div>

    <h2>1. Resumen ejecutivo</h2>

    <div class="summary">
        <p>
            El presente expediente consolida la información correspondiente al
            plan institucional denominado
            <strong>{{ $plan->nombre }}</strong>, registrado para el periodo
            <strong>{{ $plan->periodo }}</strong> y administrado por
            <strong>{{ $plan->entidad?->nombre ?? 'una entidad no especificada' }}</strong>.
        </p>

        <p>
            El documento contiene la identificación institucional, alineación
            con el Plan Nacional de Desarrollo y los Objetivos de Desarrollo
            Sostenible, responsables, indicadores estratégicos, seguimiento de
            ejecución, documentación de respaldo y observaciones.
        </p>
    </div>

    <table class="metrics">
        <tr>
            <td>
                Estado
                <div class="metric-value">
                    {{ $plan->estado }}
                </div>
            </td>

            <td>
                Indicadores
                <div class="metric-value">
                    {{ $totalIndicadores }}
                </div>
            </td>

            <td>
                Cumplimiento
                <div class="metric-value">
                    {{ $cumplimientoPromedio }}%
                </div>
            </td>

            <td>
                Seguimientos
                <div class="metric-value">
                    {{ $totalSeguimientos }}
                </div>
            </td>
        </tr>
    </table>

    <h2>2. Identificación general</h2>

    <table class="data">
        <tbody>
            <tr>
                <th width="22%">Código del expediente</th>
                <td width="28%">
                    PI-{{ str_pad($plan->id, 5, '0', STR_PAD_LEFT) }}
                </td>

                <th width="20%">Estado</th>
                <td width="30%">{{ $plan->estado }}</td>
            </tr>

            <tr>
                <th>Nombre del plan</th>
                <td colspan="3">{{ $plan->nombre }}</td>
            </tr>

            <tr>
                <th>Periodo</th>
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

                <th>RUC institucional</th>
                <td>
                    {{ $plan->entidad?->ruc ?? 'No disponible' }}
                </td>
            </tr>

            <tr>
                <th>Tipo de entidad</th>
                <td>
                    {{ $plan->entidad?->tipo_entidad ?? 'No disponible' }}
                </td>

                <th>Nivel de gobierno</th>
                <td>
                    {{ $plan->entidad?->nivel_gobierno ?? 'No disponible' }}
                </td>
            </tr>

            <tr>
                <th>Sector</th>
                <td>
                    {{ $plan->entidad?->sector ?? 'No disponible' }}
                </td>

                <th>Última actualización</th>
                <td>
                    {{ $plan->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                </td>
            </tr>
        </tbody>
    </table>

    <h2>3. Descripción, alcance y finalidad</h2>

    @if($plan->descripcion)
        <div class="summary">
            {!! nl2br(e($plan->descripcion)) !!}
        </div>
    @else
        <div class="empty">
            No se ha registrado una descripción detallada.
        </div>
    @endif

    <h2>4. Alineación estratégica</h2>

    <table class="two-columns">
        <tr>
            <td>
                <h3>Objetivos del Plan Nacional de Desarrollo</h3>

                @forelse($plan->objetivosPnd as $objetivo)
                    <div class="objective">
                        <div class="objective-code">
                            {{ $objetivo->codigo }}
                        </div>

                        <div>{{ $objetivo->nombre }}</div>

                        @if($objetivo->descripcion)
                            <div class="objective-description">
                                {{ $objetivo->descripcion }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="empty">
                        Sin objetivos PND asociados.
                    </div>
                @endforelse
            </td>

            <td>
                <h3>Objetivos de Desarrollo Sostenible</h3>

                @forelse($plan->objetivosOds as $objetivo)
                    <div class="objective">
                        <div class="objective-code">
                            {{ $objetivo->codigo }}
                        </div>

                        <div>{{ $objetivo->nombre }}</div>

                        @if($objetivo->descripcion)
                            <div class="objective-description">
                                {{ $objetivo->descripcion }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="empty">
                        Sin objetivos ODS asociados.
                    </div>
                @endforelse
            </td>
        </tr>
    </table>

    <table class="data">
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

    <h2>5. Responsables institucionales</h2>

    <table class="data">
        <tbody>
            <tr>
                <th width="22%">Responsable</th>
                <td width="28%">
                    {{ $plan->responsable ?: 'No asignado' }}
                </td>

                <th width="20%">Cargo</th>
                <td width="30%">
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
                    {{ $plan->correo_responsable ?: 'No registrado' }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="page-break"></div>

    <h2>6. Indicadores estratégicos asociados</h2>

    @if($plan->indicadores->isNotEmpty())
        <table class="data">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Indicador</th>
                    <th>Tipo</th>
                    <th>Meta</th>
                    <th>Actual</th>
                    <th>Cumplimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach($plan->indicadores as $indicador)
                    @php
                        $cumplimiento = $indicador->porcentajeCumplimiento();
                    @endphp

                    <tr>
                        <td>{{ $indicador->codigo }}</td>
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
                        <td width="120">
                            <div class="progress-container">
                                <div
                                    class="progress-value"
                                    style="width: {{ min($cumplimiento, 100) }}%;">

                                    {{ $cumplimiento }}%
                                </div>
                            </div>
                        </td>
                        <td>{{ $indicador->estadoCumplimiento() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">
            El plan no tiene indicadores asociados.
        </div>
    @endif

    <h2>7. Seguimiento de ejecución</h2>

    <table class="metrics">
        <tr>
            <td>
                Avance físico promedio
                <div class="metric-value">
                    {{ $avanceFisicoPromedio }}%
                </div>
            </td>

            <td>
                Avance financiero promedio
                <div class="metric-value">
                    {{ $avanceFinancieroPromedio }}%
                </div>
            </td>

            <td>
                Registros de seguimiento
                <div class="metric-value">
                    {{ $totalSeguimientos }}
                </div>
            </td>

            <td>
                Indicadores asociados
                <div class="metric-value">
                    {{ $totalIndicadores }}
                </div>
            </td>
        </tr>
    </table>

    @if($plan->seguimientos->isNotEmpty())
        <table class="data">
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
    @else
        <div class="empty">
            No existen seguimientos registrados.
        </div>
    @endif

    <h2>8. Documentación de respaldo</h2>

    @if($plan->archivo_nombre)
        <table class="data">
            <tbody>
                <tr>
                    <th width="25%">Nombre del archivo</th>
                    <td>{{ $plan->archivo_nombre }}</td>
                </tr>

                <tr>
                    <th>Tipo</th>
                    <td>
                        {{ strtoupper($plan->archivo_tipo ?: 'No identificado') }}
                    </td>
                </tr>

                <tr>
                    <th>Ruta de almacenamiento</th>
                    <td>{{ $plan->archivo_path }}</td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="empty">
            No existe documentación de respaldo cargada.
        </div>
    @endif

    <h2>9. Observaciones y recomendaciones</h2>

    <div class="observations">
        @if($plan->observaciones)
            {!! nl2br(e($plan->observaciones)) !!}
        @else
            No se han registrado observaciones para este plan.
        @endif
    </div>

    <h2>10. Validación institucional</h2>

    <table class="signatures">
        <tr>
            <td>
                <div class="signature-line">
                    <strong>Responsable de Planificación</strong><br>
                    {{ $plan->responsable ?: 'Nombre y firma' }}
                </div>
            </td>

            <td>
                <div class="signature-line">
                    <strong>Revisor Institucional</strong><br>
                    Nombre y firma
                </div>
            </td>

            <td>
                <div class="signature-line">
                    <strong>Autoridad Validante</strong><br>
                    Nombre y firma
                </div>
            </td>
        </tr>
    </table>
</main>

</body>
</html>
