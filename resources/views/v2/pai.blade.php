@extends('layouts.app')

@section('content')
@php
    $puedeEditar = \App\Services\AccesoV2::activo(auth()->user()) && auth()->user()->tienePermiso('pai.editar');
    $abrirFormulario = $errors->has('entidad_publica_id') || $errors->has('anio') || $errors->has('nombre');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0">Plan Anual de Inversiones (PAI)</h2>
    @if($puedeEditar)
        <button type="button" class="btn btn-primary" id="nuevo-pai" aria-controls="formulario-pai" aria-expanded="{{ $abrirFormulario ? 'true' : 'false' }}">
            + Nuevo Plan de Inversión Anual
        </button>
    @endif
</div>

@if($puedeEditar)
    <div class="card mb-3" id="formulario-pai" @if(!$abrirFormulario) hidden @endif>
        <div class="card-header">Registrar Plan Anual de Inversiones</div>
        <div class="card-body">
            @if($entidades->isEmpty())
                <p class="alert alert-warning mb-0">No dispone de una entidad pública autorizada. Solicite al administrador que revise su asignación.</p>
            @else
                <form method="POST" action="{{ route('pai.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="pai-entidad" class="form-label">Entidad pública</label>
                            <select class="form-select @error('entidad_publica_id') is-invalid @enderror" id="pai-entidad" name="entidad_publica_id" required>
                                <option value="">Seleccione una entidad</option>
                                @foreach($entidades as $e)
                                    <option value="{{ $e->id }}" @selected((string) old('entidad_publica_id', $entidades->count() === 1 ? $e->id : '') === (string) $e->id)>{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                            @error('entidad_publica_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2">
                            <label for="pai-anio" class="form-label">Año</label>
                            <input type="number" class="form-control @error('anio') is-invalid @enderror" id="pai-anio" name="anio" min="2020" max="2100" step="1" value="{{ old('anio', now()->year) }}" required>
                            @error('anio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label for="pai-nombre" class="form-label">Nombre del PAI</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="pai-nombre" name="nombre" maxlength="255" placeholder="Ej.: Plan Anual de Inversiones 2027" value="{{ old('nombre') }}" required>
                            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">Guardar plan</button>
                            <button type="button" class="btn btn-secondary" id="cancelar-pai">Cancelar</button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
    <script>
        (() => {
            const boton = document.getElementById('nuevo-pai');
            const panel = document.getElementById('formulario-pai');
            const cancelar = document.getElementById('cancelar-pai');
            const cambiarVisibilidad = (visible) => {
                panel.hidden = !visible;
                boton.setAttribute('aria-expanded', String(visible));
                if (visible) {
                    (panel.querySelector('.is-invalid') || panel.querySelector('select, input:not([type="hidden"])'))?.focus();
                } else {
                    boton.focus();
                }
            };
            boton.addEventListener('click', () => cambiarVisibilidad(panel.hidden));
            cancelar?.addEventListener('click', () => cambiarVisibilidad(false));
        })();
    </script>
@endif

<div class="card mb-3"><div class="card-header">Filtros de consulta</div><div class="card-body"><form method="GET" action="{{ route('pai.index') }}" class="row g-2 align-items-end">
@include('partials.filtro_select',['campo'=>'entidad_publica_id','etiqueta'=>'Entidad pública','opciones'=>$entidades->pluck('nombre','id'),'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'anio','etiqueta'=>'Año','opciones'=>$anios,'todos'=>'Todos','clase'=>'col-md-3'])
<div class="col-12"><button class="btn btn-primary" type="submit">Filtrar</button> <a class="btn btn-secondary" href="{{ route('pai.index') }}">Limpiar filtros</a></div></form></div></div>
@forelse($planes as $pai)
    <div class="card mb-3">
        <div class="card-header">{{ $pai->anio }} · {{ $pai->nombre }} — {{ $pai->entidad->nombre }}</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Proyecto</th><th>Monto programado</th></tr></thead>
                    <tbody>
                        @forelse($pai->proyectos as $p)
                            <tr><td>{{ $p->codigo }} {{ $p->nombre }}</td><td>$ {{ number_format($p->pivot->monto,2) }}</td></tr>
                        @empty
                            <tr><td colspan="2">No hay proyectos programados en este plan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <strong>Total: $ {{ number_format($pai->proyectos->sum('pivot.monto'),2) }}</strong>
            @if($puedeEditar)
                @php
                    $proyectosEntidad = $proyectos->where('entidad_publica_id', $pai->entidad_publica_id);
                @endphp
                @if($proyectosEntidad->isNotEmpty())
                    <form method="POST" action="{{ route('pai.programar', $pai) }}" class="row g-2 mt-2">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="proyecto-{{ $pai->id }}">Proyecto</label>
                            <select class="form-select" id="proyecto-{{ $pai->id }}" name="proyecto_id" required>
                                @foreach($proyectosEntidad as $p)
                                    <option value="{{ $p->id }}">{{ $p->codigo }} — {{ $p->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="monto-{{ $pai->id }}">Monto (USD)</label>
                            <input class="form-control" id="monto-{{ $pai->id }}" name="monto" type="number" min="0" max="9999999999999.99" step="0.01" placeholder="Monto USD" required>
                        </div>
                        <div class="col-md-3 align-self-end"><button class="btn btn-primary" type="submit">Programar / actualizar</button></div>
                    </form>
                @else
                    <p class="text-muted mt-2 mb-0">Registre primero un proyecto de esta entidad para programar su inversión.</p>
                @endif
            @endif
        </div>
    </div>
@empty
    <p>No hay planes anuales registrados.</p>
@endforelse
@endsection
