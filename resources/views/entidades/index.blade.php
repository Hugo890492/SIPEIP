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
            <div class="card mb-4">

    <div class="card-header">
        Consulta de Entidades Públicas
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('entidades.index') }}">

            <div class="row">

                <!-- BUSCADOR GENERAL -->
                <div class="col-md-5">

                    <label>
                        Buscar entidad
                    </label>

                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Código, nombre institucional o RUC"
                        value="{{ request('buscar') }}">

                </div>


                <!-- FILTRO SECTOR -->
                <div class="col-md-3">

                    <label>
                        Sector
                    </label>

                    <select name="sector" class="form-control">

                        <option value="">
                            Todos
                        </option>

                        <option value="Educación">
                            Educación
                        </option>

                        <option value="Salud">
                            Salud
                        </option>

                        <option value="Planificación Nacional">
                            Planificación Nacional
                        </option>

                        <option value="Transporte">
                            Transporte
                        </option>

                        <option value="Economía y Finanzas">
                            Economía y Finanzas
                        </option>

                    </select>

                </div>


                <!-- FILTRO NIVEL -->
                <div class="col-md-3">

                    <label>
                        Nivel Gobierno
                    </label>

                    <select name="nivel_gobierno" class="form-control">

                        <option value="">
                            Todos
                        </option>

                        <option value="Ejecutivo">
                            Ejecutivo
                        </option>

                        <option value="GAD">
                            GAD
                        </option>

                        <option value="Empresa Pública">
                            Empresa Pública
                        </option>

                        <option value="Autónomo">
                            Autónomo
                        </option>

                    </select>

                </div>


                <div class="col-md-1 d-flex align-items-end">

                    <button class="btn btn-primary w-100">
                        Buscar
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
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
                            Use la barra de búsqueda o los filtros para consultar entidades públicas.                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @if(method_exists($entidades, 'links'))
    {{ $entidades->links() }}
@endif

    </div>
</div>

@endsection
