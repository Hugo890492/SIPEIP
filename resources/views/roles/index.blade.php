@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Roles</h2>
    <a href="{{ route('roles.create') }}" class="btn btn-primary">Nuevo Rol</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-3"><div class="card-header">Filtros de consulta</div><div class="card-body"><form method="GET" action="{{ route('roles.index') }}" class="row g-2 align-items-end">
@include('partials.filtro_select',['campo'=>'rol_id','etiqueta'=>'Rol','opciones'=>$opcionesRoles,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'estado','etiqueta'=>'Estado','opciones'=>[1=>'Activo',0=>'Inactivo'],'todos'=>'Todos','clase'=>'col-md-3'])
<div class="col-12"><button class="btn btn-primary" type="submit">Filtrar</button> <a class="btn btn-secondary" href="{{ route('roles.index') }}">Limpiar filtros</a></div></form></div></div>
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
