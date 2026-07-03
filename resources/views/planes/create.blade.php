@extends('layouts.app')

@section('content')

<h2 class="mb-4">Registrar Plan Institucional</h2>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Información general y gestión documental</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('planes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Entidad pública</label>
                <select name="entidad_publica_id" class="form-select">
                    <option value="">Seleccione una entidad</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ old('entidad_publica_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('entidad_publica_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del plan</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Periodo</label>
                <input type="text" name="periodo" class="form-control" placeholder="Ej: 2026-2030" value="{{ old('periodo') }}">
                @error('periodo') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado del plan</label>
                <select name="estado" class="form-select">
                    <option value="Borrador">Borrador</option>
                    <option value="En revisión">En revisión</option>
                    <option value="Aprobado">Aprobado</option>
                    <option value="Observado">Observado</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Documento del plan institucional</label>
                <input type="file" name="archivo" class="form-control" accept=".pdf,.xlsx">
                <small class="text-muted">Formatos permitidos: PDF o XLSX. Tamaño máximo: 5 MB.</small>
                @error('archivo') <br><small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <a href="{{ route('planes.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Guardar Plan</button>
        </form>
    </div>
</div>

@endsection
