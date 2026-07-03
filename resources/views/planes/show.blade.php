@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detalle del Plan Institucional</h2>
    <a href="{{ route('planes.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>{{ $plan->nombre }}</strong>
    </div>

    <div class="card-body">
        <p><strong>Entidad pública:</strong> {{ $plan->entidad->nombre ?? 'Sin entidad' }}</p>
        <p><strong>Periodo:</strong> {{ $plan->periodo }}</p>
        <p><strong>Estado:</strong> {{ $plan->estado }}</p>
        <p><strong>Descripción:</strong></p>
        <p>{{ $plan->descripcion ?? 'Sin descripción registrada.' }}</p>

        <hr>

        <h5>Documento adjunto</h5>

        @if($plan->archivo_path)
            <p><strong>Nombre:</strong> {{ $plan->archivo_nombre }}</p>
            <p><strong>Tipo:</strong> {{ strtoupper($plan->archivo_tipo) }}</p>
            <a href="{{ asset('storage/' . $plan->archivo_path) }}" target="_blank" class="btn btn-info">
                Abrir documento
            </a>
        @else
            <p class="text-muted">Este plan no tiene documento adjunto.</p>
        @endif
    </div>
</div>

@endsection
