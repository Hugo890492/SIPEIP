@php
    $urlExportacion = isset($registro) ? route($modulo.'.show', $registro) : route($modulo.'.index');
    $filtrosExportacion = isset($registro) ? [] : request()->except(['page','formato']);
@endphp
<div class="d-flex flex-wrap align-items-center gap-2 mb-3" aria-label="Exportaciones">
    <span class="small text-muted">{{ isset($registro) ? 'Exportar ficha' : 'Exportar todos los resultados de los filtros aplicados' }}</span>
    <a class="btn btn-danger btn-sm" href="{{ $urlExportacion.'?'.http_build_query(array_merge($filtrosExportacion,['formato'=>'pdf'])) }}">Descargar PDF</a>
    <a class="btn btn-success btn-sm" href="{{ $urlExportacion.'?'.http_build_query(array_merge($filtrosExportacion,['formato'=>'xlsx'])) }}">Exportar Excel</a>
    <a class="btn btn-secondary btn-sm" target="_blank" rel="noopener" href="{{ $urlExportacion.'?'.http_build_query(array_merge($filtrosExportacion,['formato'=>'imprimir'])) }}">Imprimir</a>
</div>
