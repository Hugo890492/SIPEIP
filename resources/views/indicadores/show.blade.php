@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detalle del Indicador</h2>
    <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>{{ $indicador->codigo }} - {{ $indicador->nombre }}</strong>
    </div>
    <div class="card-body">
        <p><strong>Plan institucional:</strong> {{ $indicador->plan->nombre ?? 'Sin plan' }}</p>
        <p><strong>Línea base:</strong> {{ $indicador->linea_base }}</p>
        <p><strong>Meta:</strong> {{ $indicador->meta }} {{ $indicador->unidad_medida }}</p>
        <p><strong>Valor actual:</strong> {{ $indicador->valor_actual }} {{ $indicador->unidad_medida }}</p>
        <p><strong>Periodicidad:</strong> {{ $indicador->periodicidad }}</p>
        <p><strong>Responsable:</strong> {{ $indicador->responsable }}</p>
        <p><strong>Estado:</strong> {{ $indicador->estado ? 'Activo' : 'Inactivo' }}</p>

        <hr>
        <h5>Cumplimiento</h5>
        <div class="progress" style="height: 28px;">
            <div class="progress-bar" style="width: {{ min($indicador->porcentajeCumplimiento(), 100) }}%;">
                {{ $indicador->porcentajeCumplimiento() }}%
            </div>
        </div>
    </div>
</div>

@endsection
