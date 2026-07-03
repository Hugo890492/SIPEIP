<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Planes Institucionales</title>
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
    <h2>Reporte de Planes Institucionales</h2>
    <div class="subtitle">Sistema Integral de Planificación e Inversión Pública - SIPeIP</div>
    <table>
        <thead><tr><th>ID</th><th>Entidad</th><th>Nombre</th><th>Periodo</th><th>Estado</th><th>Archivo</th></tr></thead>
        <tbody>@foreach($planes as $plan)
<tr>
    <td>{{ $plan->id }}</td>
    <td>{{ $plan->entidad->nombre ?? 'Sin entidad' }}</td>
    <td>{{ $plan->nombre }}</td>
    <td>{{ $plan->periodo }}</td>
    <td>{{ $plan->estado }}</td>
    <td>{{ $plan->archivo_nombre ?? 'Sin archivo' }}</td>
</tr>
@endforeach</tbody>
    </table>
</body>
</html>
