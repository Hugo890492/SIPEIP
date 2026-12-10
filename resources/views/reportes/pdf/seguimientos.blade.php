<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Seguimiento</title>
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
    <h2>Reporte de Seguimiento</h2>
    <div class="subtitle">Sistema Integral de Planificación e Inversión Pública - SIPeIP</div>
    <table>
        <thead><tr><th>Plan</th><th>Fecha</th><th>Avance Físico</th><th>Avance Financiero</th><th>Riesgo</th><th>Estado</th></tr></thead>
        <tbody>@foreach($seguimientos as $seguimiento)
<tr>
    <td>{{ $seguimiento->plan->nombre ?? 'Sin plan' }}</td>
    <td>{{ $seguimiento->fecha_reporte }}</td>
    <td>{{ $seguimiento->avance_fisico }}%</td>
    <td>{{ $seguimiento->avance_financiero }}%</td>
    <td>{{ $seguimiento->riesgo }}</td>
    <td>{{ $seguimiento->estado }}</td>
</tr>
@endforeach</tbody>
    </table>
</body>
</html>
