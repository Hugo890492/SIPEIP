@extends('layouts.app')

@section('content')

<h2 class="mb-4">Registrar Entidad Pública</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('entidades.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre de la entidad</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">RUC</label>
                <input type="text" name="ruc" class="form-control" value="{{ old('ruc') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de entidad</label>
                <input type="text" name="tipo_entidad" class="form-control" value="{{ old('tipo_entidad') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nivel de gobierno</label>
                <input type="text" name="nivel_gobierno" class="form-control" value="{{ old('nivel_gobierno') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>

            <a href="{{ route('entidades.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Guardar</button>
        </form>

    </div>
</div>

@endsection
