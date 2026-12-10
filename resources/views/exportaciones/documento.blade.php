<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>{{ $titulo }}</title>
<style>
@page{margin:32pt 32pt 40pt}body{font-family:DejaVu Sans,sans-serif;color:#223247;font-size:9pt}h1{font-size:19pt;margin:0 0 8pt}h2{font-size:12pt;margin:12pt 0 4pt}.marca{font-size:10pt;font-weight:bold;color:#315a7b;letter-spacing:1pt}.meta{font-size:8pt;color:#526477;margin-bottom:12pt;overflow-wrap:break-word}table{border-collapse:collapse;width:100%;table-layout:fixed}thead{display:table-header-group}th,td{padding:5pt;border:0.5pt solid #c0cbd4;text-align:left;vertical-align:top;word-wrap:break-word}th{background:#344e66;color:#fff;font-size:8pt}tr:nth-child(even){background:#edf3f8}td{font-size:8pt}.campo{font-weight:bold;color:#344e66;margin-top:10pt}.valor{white-space:pre-wrap;word-wrap:break-word;margin:2pt 0 8pt;padding-bottom:6pt;border-bottom:0.5pt solid #d3dce4}footer{position:fixed;bottom:-24pt;left:0;right:0;font-size:8pt;color:#526477;border-top:0.5pt solid #aebac5;padding-top:4pt}
</style></head><body>
<footer>SIPeIP_v2 · Documento generado desde el sistema · {{ $fecha }}</footer>
<div class="marca">SIPeIP_v2 | PLANIFICACIÓN E INVERSIÓN PÚBLICA</div>
<h1>{{ $titulo }}</h1>
<div class="meta">Generado: {{ $fecha }} @if(!$ficha) · Registros: {{ count($filas) }} @endif<br>{{ $filtros ? implode(' | ', $filtros) : 'Sin filtros adicionales' }}</div>
@if($ficha)
    @foreach($filas as [$campo,$valor])
        <div class="campo">{{ $campo }}</div>
        <div class="valor">{{ $valor===null || $valor==='' ? '—' : (is_float($valor)?number_format($valor,2,',','.'):$valor) }}</div>
    @endforeach
@else
    <table><thead><tr>@foreach($encabezados as $h)<th scope="col">{{ $h }}</th>@endforeach</tr></thead>
    <tbody>@forelse($filas as $fila)<tr>@foreach($fila as $v)<td>{{ $v===null || $v===''?'—':(is_float($v)?number_format($v,2,',','.'):$v) }}</td>@endforeach</tr>
    @empty<tr><td colspan="{{ count($encabezados) }}">No se encontraron registros con los filtros aplicados.</td></tr>@endforelse</tbody></table>
@endif
</body></html>
