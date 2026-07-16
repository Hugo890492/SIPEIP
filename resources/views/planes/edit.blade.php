@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Editar Plan Institucional</h2>
        <small class="text-muted">
            Actualización de información y alineación estratégica.
        </small>
    </div>

    <a href="{{ route('planes.index') }}" class="btn btn-secondary">
        Regresar
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Se encontraron errores:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header">
        Editar Plan Institucional
    </div>

    <div class="card-body">

        <form
            action="{{ route('planes.update', $plan) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- INFORMACIÓN GENERAL --}}
            <h5 class="mb-3">1. Información general</h5>

            <div class="mb-3">
                <label class="form-label">
                    Entidad pública
                </label>

                <select
                    name="entidad_publica_id"
                    class="form-select @error('entidad_publica_id') is-invalid @enderror"
                    required>

                    <option value="">
                        Seleccione una entidad pública
                    </option>

                    @foreach($entidades as $entidad)
                        <option
                            value="{{ $entidad->id }}"
                            {{ old('entidad_publica_id', $plan->entidad_publica_id) == $entidad->id ? 'selected' : '' }}>

                            {{ $entidad->codigo_institucional ?? '' }}
                            {{ $entidad->nombre }}
                        </option>
                    @endforeach
                </select>

                @error('entidad_publica_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Nombre del plan
                </label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control @error('nombre') is-invalid @enderror"
                    value="{{ old('nombre', $plan->nombre) }}"
                    required>

                @error('nombre')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Periodo
                    </label>

                    <input
                        type="text"
                        name="periodo"
                        class="form-control @error('periodo') is-invalid @enderror"
                        value="{{ old('periodo', $plan->periodo) }}"
                        required>

                    @error('periodo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Estado
                    </label>

                    <select
                        name="estado"
                        class="form-select @error('estado') is-invalid @enderror"
                        required>

                        @foreach([
                            'Borrador',
                            'En revisión',
                            'Observado',
                            'Aprobado',
                            'Rechazado'
                        ] as $estadoItem)

                            <option
                                value="{{ $estadoItem }}"
                                {{ old('estado', $plan->estado) == $estadoItem ? 'selected' : '' }}>

                                {{ $estadoItem }}
                            </option>
                        @endforeach
                    </select>

                    @error('estado')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Descripción
                </label>

                <textarea
                    name="descripcion"
                    rows="4"
                    class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $plan->descripcion) }}</textarea>

                @error('descripcion')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <hr>

            {{-- ALINEACIÓN ESTRATÉGICA --}}
            <h5 class="mb-3">2. Alineación estratégica</h5>

            @php
                $seleccionadosPnd = old(
                    'objetivos_pnd',
                    $plan->objetivosPnd->pluck('id')->toArray()
                );

                $seleccionadosOds = old(
                    'objetivos_ods',
                    $plan->objetivosOds->pluck('id')->toArray()
                );
            @endphp

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Objetivos del Plan Nacional de Desarrollo
                    </label>

                    <select
                        name="objetivos_pnd[]"
                        class="form-select @error('objetivos_pnd') is-invalid @enderror"
                        multiple
                        size="9">

                        @foreach($objetivosPnd as $objetivo)
                            <option
                                value="{{ $objetivo->id }}"
                                {{ in_array($objetivo->id, $seleccionadosPnd) ? 'selected' : '' }}>

                                {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Mantenga presionada Ctrl para seleccionar o quitar varios objetivos.
                    </small>

                    @error('objetivos_pnd')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('objetivos_pnd.*')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Objetivos de Desarrollo Sostenible
                    </label>

                    <select
                        name="objetivos_ods[]"
                        class="form-select @error('objetivos_ods') is-invalid @enderror"
                        multiple
                        size="9">

                        @foreach($objetivosOds as $objetivo)
                            <option
                                value="{{ $objetivo->id }}"
                                {{ in_array($objetivo->id, $seleccionadosOds) ? 'selected' : '' }}>

                                {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Mantenga presionada Ctrl para seleccionar o quitar varios ODS.
                    </small>

                    @error('objetivos_ods')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('objetivos_ods.*')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Política pública relacionada
                    </label>

                    <input
                        type="text"
                        name="politica_publica"
                        class="form-control @error('politica_publica') is-invalid @enderror"
                        value="{{ old('politica_publica', $plan->politica_publica) }}">

                    @error('politica_publica')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Meta nacional relacionada
                    </label>

                    <input
                        type="text"
                        name="meta_nacional"
                        class="form-control @error('meta_nacional') is-invalid @enderror"
                        value="{{ old('meta_nacional', $plan->meta_nacional) }}">

                    @error('meta_nacional')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- RESPONSABLES --}}
            <h5 class="mb-3">3. Responsables institucionales</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Responsable
                    </label>

                    <input
                        type="text"
                        name="responsable"
                        class="form-control @error('responsable') is-invalid @enderror"
                        value="{{ old('responsable', $plan->responsable) }}">

                    @error('responsable')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Cargo
                    </label>

                    <input
                        type="text"
                        name="cargo_responsable"
                        class="form-control @error('cargo_responsable') is-invalid @enderror"
                        value="{{ old('cargo_responsable', $plan->cargo_responsable) }}">

                    @error('cargo_responsable')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Correo institucional
                    </label>

                    <input
                        type="email"
                        name="correo_responsable"
                        class="form-control @error('correo_responsable') is-invalid @enderror"
                        value="{{ old('correo_responsable', $plan->correo_responsable) }}">

                    @error('correo_responsable')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Unidad administrativa
                    </label>

                    <input
                        type="text"
                        name="unidad_administrativa"
                        class="form-control @error('unidad_administrativa') is-invalid @enderror"
                        value="{{ old('unidad_administrativa', $plan->unidad_administrativa) }}">

                    @error('unidad_administrativa')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- DOCUMENTACIÓN --}}
            <h5 class="mb-3">4. Documentación de respaldo</h5>

            @if($plan->archivo_nombre)
                <div class="alert alert-secondary">
                    <strong>Archivo actual:</strong>
                    {{ $plan->archivo_nombre }}
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">
                    Reemplazar archivo
                </label>

                <input
                    type="file"
                    name="archivo"
                    class="form-control @error('archivo') is-invalid @enderror"
                    accept=".pdf,.xlsx">

                <small class="text-muted">
                    Deje este campo vacío para conservar el archivo actual.
                </small>

                @error('archivo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <hr>

            {{-- OBSERVACIONES --}}
            <h5 class="mb-3">5. Observaciones y revisión</h5>

            <div class="mb-3">
                <label class="form-label">
                    Observaciones
                </label>

                <textarea
                    name="observaciones"
                    rows="4"
                    class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones', $plan->observaciones) }}</textarea>

                @error('observaciones')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('planes.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    Actualizar Plan Institucional
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
