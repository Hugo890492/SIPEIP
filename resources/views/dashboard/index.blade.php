@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard Ejecutivo SIPeIP</h2>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Usuarios</h6>
                <h3>{{ $usuarios }}</h3>
                <small class="text-muted">Usuarios registrados</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Entidades</h6>
                <h3>{{ $entidades }}</h3>
                <small class="text-muted">Entidades públicas</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Planes</h6>
                <h3>{{ $planes }}</h3>
                <small class="text-muted">Planes institucionales</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Indicadores</h6>
                <h3>{{ $indicadores }}</h3>
                <small class="text-muted">Metas e indicadores</small>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Últimos planes</strong>
            </div>
            <div class="card-body">
                @forelse($ultimosPlanes as $plan)
                    <div class="border-bottom py-2">
                        <strong>{{ $plan->nombre }}</strong><br>
                        <small>{{ $plan->entidad->nombre ?? 'Sin entidad' }} | {{ $plan->estado }}</small>
                    </div>
                @empty
                    <p class="text-muted">Sin planes registrados.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Últimos indicadores</strong>
            </div>
            <div class="card-body">
                @forelse($ultimosIndicadores as $indicador)
                    <div class="border-bottom py-2">
                        <strong>{{ $indicador->codigo }}</strong> - {{ $indicador->nombre }}<br>
                        <small>Cumplimiento: {{ $indicador->porcentajeCumplimiento() }}%</small>
                    </div>
                @empty
                    <p class="text-muted">Sin indicadores registrados.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Últimos seguimientos</strong>
            </div>
            <div class="card-body">
                @forelse($ultimosSeguimientos as $seguimiento)
                    <div class="border-bottom py-2">
                        <strong>{{ $seguimiento->plan->nombre ?? 'Sin plan' }}</strong><br>
                        <small>Físico: {{ $seguimiento->avance_fisico }}% | Financiero: {{ $seguimiento->avance_financiero }}%</small>
                    </div>
                @empty
                    <p class="text-muted">Sin seguimientos registrados.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Resumen del avance del sistema</strong>
    </div>
    <div class="card-body">
        <p>
            El SIPeIP integra la gestión de usuarios, roles, entidades públicas,
            planes institucionales, indicadores, seguimiento y auditoría bajo una arquitectura MVC con Laravel.
        </p>
    </div>
</div>

@endsection
