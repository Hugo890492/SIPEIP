@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Entidad Pública</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('entidades.update', $entidad) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre de la entidad</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $entidad->nombre) }}">
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">RUC</label>
                <input type="text" name="ruc" class="form-control" value="{{ old('ruc', $entidad->ruc) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de entidad</label>
                <input type="text" name="tipo_entidad" class="form-control" list="lista-tipo_entidad" value="{{ old('tipo_entidad', $entidad->tipo_entidad) }}">
                <datalist id="lista-tipo_entidad">@foreach($catalogos['tipo_entidad'] as $texto)<option value="{{ $texto }}"></option>@endforeach</datalist>
            </div>

            <div class="mb-3">
                <label class="form-label">Nivel de gobierno</label>
                <input type="text" name="nivel_gobierno" class="form-control" list="lista-nivel_gobierno" value="{{ old('nivel_gobierno', $entidad->nivel_gobierno) }}">
                <datalist id="lista-nivel_gobierno">@foreach($catalogos['nivel_gobierno'] as $texto)<option value="{{ $texto }}"></option>@endforeach</datalist>
            </div>

            <div class="mb-3"><label class="form-label" for="sector">Sector</label><input id="sector" name="sector" class="form-control" list="lista-sector" value="{{ old('sector', $entidad->sector) }}"><datalist id="lista-sector">@foreach($catalogos['sector'] as $texto)<option value="{{ $texto }}"></option>@endforeach</datalist><small class="text-muted">Seleccione un valor existente o escriba uno nuevo.</small></div>
            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="1" {{ $entidad->estado ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ !$entidad->estado ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <a href="{{ route('entidades.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Actualizar</button>
        </form>

    </div>
</div>

@endsection
