@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Usuarios</h2>

        <small class="text-muted">
            Administración de cuentas, perfiles institucionales y seguridad de acceso.
        </small>
    </div>

    <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
        Nuevo Usuario
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- TARJETAS DE RESUMEN --}}

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">Usuarios registrados</div>

            <div class="card-body">
                <h3>{{ $totalUsuarios }}</h3>
                <small class="text-muted">Total de cuentas</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">Activos</div>

            <div class="card-body">
                <h3>{{ $usuariosActivos }}</h3>
                <small class="text-muted">Acceso autorizado</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">Inactivos</div>

            <div class="card-body">
                <h3>{{ $usuariosInactivos }}</h3>
                <small class="text-muted">Acceso suspendido</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-header">Bloqueados</div>

            <div class="card-body">
                <h3>{{ $usuariosBloqueados }}</h3>
                <small class="text-muted">Bloqueo de seguridad</small>
            </div>
        </div>
    </div>
</div>

{{-- FILTROS --}}

<div class="card mb-3">
    <div class="card-header">
        Filtros de consulta
    </div>

    <div class="card-body">
        <form
            method="GET"
            action="{{ route('usuarios.index') }}"
            class="row g-2">

            <div class="col-md-4">
                <label class="form-label">Buscar</label>

                <input
                    type="text"
                    name="buscar"
                    class="form-control"
                    value="{{ request('buscar') }}"
                    placeholder="Nombre, correo, rol, entidad o IP">
            </div>

            <div class="col-md-2">
                <label class="form-label">Rol</label>

                <select name="rol_id" class="form-select">
                    <option value="">Todos</option>

                    @foreach($roles as $rol)
                        <option
                            value="{{ $rol->id }}"
                            {{ (string) request('rol_id') === (string) $rol->id ? 'selected' : '' }}>

                            {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Entidad</label>

                <select
                    name="entidad_publica_id"
                    class="form-select">

                    <option value="">Todas</option>

                    @foreach($entidades as $entidad)
                        <option
                            value="{{ $entidad->id }}"
                            {{ (string) request('entidad_publica_id') === (string) $entidad->id ? 'selected' : '' }}>

                            {{ $entidad->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>

                <select name="estado_cuenta" class="form-select">
                    <option value="">Todos</option>

                    @foreach([
                        'Activo',
                        'Inactivo',
                        'Bloqueado',
                        'Pendiente'
                    ] as $estado)

                        <option
                            value="{{ $estado }}"
                            {{ request('estado_cuenta') === $estado ? 'selected' : '' }}>

                            {{ $estado }}
                        </option>
                    @endforeach
                </select>
            </div>

@include('partials.filtro_select',['campo'=>'unidad_administrativa','etiqueta'=>'Unidad administrativa','opciones'=>$opcionesUA,'todos'=>'Todas','clase'=>'col-md-3'])
            <div class="col-md-12 mt-3">
                <button class="btn btn-dark">
                    Filtrar
                </button>

                <a
                    href="{{ route('usuarios.index') }}"
                    class="btn btn-secondary">

                    Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

{{-- TABLA --}}

<div class="card">
    <div class="card-header">
        Usuarios institucionales
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Entidad</th>
                    <th>Estado</th>
                    <th>Último acceso</th>
                    <th>IP</th>
                    <th>Intentos</th>
                    <th width="280">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($usuarios as $usuario)
                    @php
                        $colorEstado = match($usuario->estado_cuenta) {
                            'Activo' => 'success',
                            'Inactivo' => 'secondary',
                            'Bloqueado' => 'danger',
                            'Pendiente' => 'warning',
                            default => 'secondary',
                        };
                    @endphp

                    <tr>
                        <td>
                            <strong>{{ $usuario->name }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $usuario->email }}
                            </small>
                        </td>

                        <td>
                            {{ $usuario->rol?->nombre ?? 'Sin rol' }}
                        </td>

                        <td>
                            {{ $usuario->entidad?->nombre ?? 'Sin entidad' }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $colorEstado }}">
                                {{ $usuario->estado_cuenta }}
                            </span>
                        </td>

                        <td>
                            {{ $usuario->ultimo_acceso?->format('d/m/Y H:i') ?? 'Sin acceso registrado' }}
                        </td>

                        <td>
                            {{ $usuario->ultima_ip ?? 'No registrada' }}
                        </td>

                        <td class="text-center">
                            {{ $usuario->intentos_fallidos }}
                        </td>

                        <td>
                            <a
                                href="{{ route('usuarios.show', $usuario) }}"
                                class="btn btn-sm btn-secondary">

                                Ver
                            </a>

                            <a
                                href="{{ route('usuarios.edit', $usuario) }}"
                                class="btn btn-sm btn-warning">

                                Editar
                            </a>

                            @if($usuario->estado_cuenta === 'Activo')
                                <form
                                    method="POST"
                                    action="{{ route('usuarios.desactivar', $usuario) }}"
                                    class="d-inline">

                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-secondary">
                                        Desactivar
                                    </button>
                                </form>
                            @else
                                <form
                                    method="POST"
                                    action="{{ route('usuarios.activar', $usuario) }}"
                                    class="d-inline">

                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-success">
                                        Activar
                                    </button>
                                </form>
                            @endif

                            @if($usuario->estado_cuenta === 'Bloqueado')
                                <form
                                    method="POST"
                                    action="{{ route('usuarios.desbloquear', $usuario) }}"
                                    class="d-inline">

                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-success">
                                        Desbloquear
                                    </button>
                                </form>
                            @else
                                <form
                                    method="POST"
                                    action="{{ route('usuarios.bloquear', $usuario) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Bloquear este usuario?')">

                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-danger">
                                        Bloquear
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="8"
                            class="text-center text-muted">

                            No existen usuarios que coincidan con los filtros.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $usuarios->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
