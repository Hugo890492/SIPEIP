@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard Principal</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Usuarios</h6>
                <h3>{{ $usuarios }}</h3>
                <small class="text-muted">Usuarios registrados</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Roles</h6>
                <h3>{{ $roles }}</h3>
                <small class="text-muted">Perfiles de acceso</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Entidades</h6>
                <h3>{{ $entidades }}</h3>
                <small class="text-muted">Entidades públicas</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Planes</h6>
                <h3>{{ $planes }}</h3>
                <small class="text-muted">Planes institucionales</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Resumen del sistema</strong>
    </div>
    <div class="card-body">
        <p>
            El SIPeIP permite administrar usuarios, roles, entidades públicas,
            planes institucionales, auditoría, reportes y planes institucionales,
            siguiendo una arquitectura MVC con Laravel.
        </p>
    </div>
</div>

@endsection
