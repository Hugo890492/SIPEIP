@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Entidades Públicas</h2>
    <a href="{{ route('entidades.create') }}" class="btn btn-primary">Nueva Entidad</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Listado de entidades públicas</strong>
    </div>

    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>RUC</th>
                    <th>Tipo</th>
                    <th>Nivel</th>
                    <th>Estado</th>
                    <th width="180">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entidades as $entidad)
                    <tr>
                        <td>{{ $entidad->id }}</td>
                        <td>{{ $entidad->nombre }}</td>
                        <td>{{ $entidad->ruc }}</td>
                        <td>{{ $entidad->tipo_entidad }}</td>
                        <td>{{ $entidad->nivel_gobierno }}</td>
                        <td>
                            @if($entidad->estado)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('entidades.edit', $entidad) }}" class="btn btn-sm btn-warning">Editar</a>

                            <form action="{{ route('entidades.destroy', $entidad) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta entidad pública?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No existen entidades públicas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $entidades->links() }}
    </div>
</div>

@endsection
