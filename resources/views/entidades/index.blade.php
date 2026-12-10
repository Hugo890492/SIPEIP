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

                    <select name="sector" class="form-select" aria-label="Sector"><option value="">Todos</option>@forelse($opcionesSector as $valor => $texto)<option value="{{ $valor }}" @selected(request('sector') === $valor)>{{ $texto }}</option>@empty<option disabled>No hay sectores registrados</option>@endforelse</select>

                </div>


                <!-- FILTRO NIVEL -->
                <div class="col-md-3">

                    <label>
                        Nivel Gobierno
                    </label>

                    <select name="nivel_gobierno" class="form-select" aria-label="Nivel de gobierno"><option value="">Todos</option>@forelse($opcionesNivel as $valor => $texto)<option value="{{ $valor }}" @selected(request('nivel_gobierno') === $valor)>{{ $texto }}</option>@empty<option disabled>No hay niveles registrados</option>@endforelse</select>

                </div>


                @include('partials.filtro_select',['campo'=>'tipo_entidad','etiqueta'=>'Tipo de entidad','opciones'=>$opcionesTipo,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'estado','etiqueta'=>'Estado','opciones'=>[1=>'Activo',0=>'Inactivo'],'todos'=>'Todos','clase'=>'col-md-3'])
<div class="col-md-3 d-flex align-items-end gap-2">

                    <button class="btn btn-primary w-100">
                        Buscar
                    </button><a class="btn btn-secondary" href="{{ route('entidades.index') }}">Limpiar</a>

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
                            No hay entidades para los filtros seleccionados.                        </td>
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
