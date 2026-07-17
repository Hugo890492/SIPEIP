@extends('layouts.app')

@section('content')

@php
    $colorEstado = match($usuario->estado_cuenta) {
        'Activo' => 'success',
        'Inactivo' => 'secondary',
        'Bloqueado' => 'danger',
        'Pendiente' => 'warning',
        default => 'secondary',
    };

    $permisos = $usuario->permisos();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Expediente del Usuario</h2>

        <small class="text-muted">
            Información institucional, seguridad, permisos y auditoría.
        </small>
    </div>

    <div>
        <a
            href="{{ route('usuarios.edit', $usuario) }}"
            class="btn btn-warning">

            Editar
        </a>

        <a
            href="{{ route('usuarios.index') }}"
            class="btn btn-secondary">

            Regresar
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        1. Información de la cuenta
    </div>

    <div class="card-body">
        <table class="table table-bordered mb-0">
            <tr>
                <th width="25%">Nombre</th>
                <td>{{ $usuario->name }}</td>

                <th width="20%">Estado</th>
                <td>
                    <span class="badge bg-{{ $colorEstado }}">
                        {{ $usuario->estado_cuenta }}
                    </span>
                </td>
            </tr>

            <tr>
                <th>Correo</th>
                <td>{{ $usuario->email }}</td>

                <th>Fecha de registro</th>
                <td>
                    {{ $usuario->created_at?->format('d/m/Y H:i') }}
                </td>
            </tr>

            <tr>
                <th>Rol</th>
                <td>
                    {{ $usuario->rol?->nombre ?? 'Sin rol asignado' }}
                </td>

                <th>Entidad</th>
                <td>
                    {{ $usuario->entidad?->nombre ?? 'Sin entidad asignada' }}
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        2. Información de seguridad
    </div>

    <div class="card-body">
        <table class="table table-bordered mb-0">
            <tr>
                <th width="25%">Último acceso</th>
                <td>
                    {{ $usuario->ultimo_acceso?->format('d/m/Y H:i:s') ?? 'Sin acceso registrado' }}
                </td>

                <th width="20%">Última IP</th>
                <td>
                    {{ $usuario->ultima_ip ?? 'No registrada' }}
                </td>
            </tr>

            <tr>
                <th>Intentos fallidos</th>
                <td>{{ $usuario->intentos_fallidos }}</td>

                <th>Bloqueado hasta</th>
                <td>
                    {{ $usuario->bloqueado_hasta?->format('d/m/Y H:i') ?? 'No aplica' }}
                </td>
            </tr>
        </table>

        <div class="mt-3">
            <form
                method="POST"
                action="{{ route('usuarios.restablecer-password', $usuario) }}"
                class="d-inline"
                onsubmit="return confirm('¿Restablecer la contraseña de este usuario?')">

                @csrf
                @method('PATCH')

                <button class="btn btn-danger">
                    Restablecer contraseña
                </button>
            </form>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        3. Permisos asignados mediante el rol
    </div>

    <div class="card-body">
        @if(count($permisos) > 0)
            <div class="row">
                @foreach($permisos as $modulo => $acciones)
                    <div class="col-md-4 mb-3">
                        <div class="border p-3 h-100">
                            <strong>
                                {{ is_string($modulo) ? $modulo : $acciones }}
                            </strong>

                            @if(is_array($acciones))
                                <ul class="mb-0 mt-2">
                                    @foreach($acciones as $accion)
                                        <li>{{ $accion }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-secondary mb-0">
                El rol no tiene permisos registrados.
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        4. Historial reciente de auditoría
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Acción</th>
                    <th>Módulo</th>
                    <th>Descripción</th>
                    <th>IP</th>
                </tr>
            </thead>

            <tbody>
                @forelse($usuario->auditorias as $auditoria)
                    <tr>
                        <td>
                            {{ $auditoria->created_at?->format('d/m/Y H:i:s') }}
                        </td>

                        <td>{{ $auditoria->accion }}</td>

                        <td>{{ $auditoria->modulo }}</td>

                        <td>{{ $auditoria->descripcion }}</td>

                        <td>{{ $auditoria->ip }}</td>
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="5"
                            class="text-center text-muted">

                            No existen acciones de auditoría registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
