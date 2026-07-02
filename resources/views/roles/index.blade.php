@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Roles</h2>
    <a href="{{ route('roles.create') }}" class="btn btn-primary">Nuevo Rol</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Listado de roles del sistema</strong>
    </div>

    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th width="180">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $rol)
                    <tr>
                        <td>{{ $rol->id }}</td>
                        <td>{{ $rol->nombre }}</td>
                        <td>{{ $rol->descripcion }}</td>
                        <td>
                            @if($rol->estado)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('roles.edit', $rol) }}" class="btn btn-sm btn-warning">Editar</a>

                            <form action="{{ route('roles.destroy', $rol) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este rol?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No existen roles registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $roles->links() }}
    </div>
</div>

@endsection
