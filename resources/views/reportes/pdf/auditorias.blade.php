<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Auditoría</title>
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
    <h2>Reporte de Auditoría</h2>
    <div class="subtitle">Sistema Integral de Planificación e Inversión Pública - SIPeIP</div>
    <table>
        <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Módulo</th><th>Descripción</th><th>IP</th></tr></thead>
        <tbody>@foreach($auditorias as $auditoria)
<tr>
    <td>{{ $auditoria->created_at->format('d/m/Y H:i') }}</td>
    <td>{{ $auditoria->usuario->name ?? 'Sistema' }}</td>
    <td>{{ $auditoria->accion }}</td>
    <td>{{ $auditoria->modulo }}</td>
    <td>{{ $auditoria->descripcion }}</td>
    <td>{{ $auditoria->ip }}</td>
</tr>
@endforeach</tbody>
    </table>
</body>
</html>
