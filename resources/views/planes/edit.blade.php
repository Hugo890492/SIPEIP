@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Plan Institucional</h2>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Actualizar información y documento del plan</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('planes.update', $plan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Entidad pública</label>
                <select name="entidad_publica_id" class="form-select">
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ $plan->entidad_publica_id == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('entidad_publica_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del plan</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $plan->nombre) }}">
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Periodo</label>
                <input type="text" name="periodo" class="form-control" value="{{ old('periodo', $plan->periodo) }}">
                @error('periodo') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion', $plan->descripcion) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado del plan</label>
                <select name="estado" class="form-select">
                    <option value="Borrador" {{ $plan->estado == 'Borrador' ? 'selected' : '' }}>Borrador</option>
                    <option value="En revisión" {{ $plan->estado == 'En revisión' ? 'selected' : '' }}>En revisión</option>
                    <option value="Aprobado" {{ $plan->estado == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                    <option value="Observado" {{ $plan->estado == 'Observado' ? 'selected' : '' }}>Observado</option>
                </select>
            </div>

            @if($plan->archivo_path)
                <div class="alert alert-info">
                    Archivo actual:
                    <a href="{{ asset('storage/' . $plan->archivo_path) }}" target="_blank">
                        {{ $plan->archivo_nombre }}
                    </a>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Reemplazar documento del plan</label>
                <input type="file" name="archivo" class="form-control" accept=".pdf,.xlsx">
                <small class="text-muted">Formatos permitidos: PDF o XLSX. Tamaño máximo: 5 MB.</small>
                @error('archivo') <br><small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <a href="{{ route('planes.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Actualizar Plan</button>
        </form>
    </div>
</div>

@endsection
