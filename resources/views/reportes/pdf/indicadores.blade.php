<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Indicadores</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #555; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 5px; }
        th { background-color: #eeeeee; }
    </style>
</head>
<body>
    <h2>Reporte de Indicadores</h2>
    <div class="subtitle">Sistema Integral de Planificación e Inversión Pública - SIPeIP</div>
    <table>
        <thead><tr><th>Código</th><th>Indicador</th><th>Plan</th><th>Meta</th><th>Actual</th><th>Cumplimiento</th><th>Responsable</th></tr></thead>
        <tbody>@foreach($indicadores as $indicador)
<tr>
    <td>{{ $indicador->codigo }}</td>
    <td>{{ $indicador->nombre }}</td>
    <td>{{ $indicador->plan->nombre ?? 'Sin plan' }}</td>
    <td>{{ $indicador->meta }} {{ $indicador->unidad_medida }}</td>
    <td>{{ $indicador->valor_actual }} {{ $indicador->unidad_medida }}</td>
    <td>{{ $indicador->porcentajeCumplimiento() }}%</td>
    <td>{{ $indicador->responsable }}</td>
</tr>
@endforeach</tbody>
    </table>
</body>
</html>
