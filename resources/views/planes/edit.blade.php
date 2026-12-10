@extends('layouts.app')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Objetivos seleccionados previamente
    |--------------------------------------------------------------------------
    */

    $seleccionadosPnd = collect(
        old(
            'objetivos_pnd',
            $plan->objetivosPnd->pluck('id')->toArray()
        )
    )->map(function ($id) {
        return (string) $id;
    })->toArray();

    $seleccionadosOds = collect(
        old(
            'objetivos_ods',
            $plan->objetivosOds->pluck('id')->toArray()
        )
    )->map(function ($id) {
        return (string) $id;
    })->toArray();

    /*
    |--------------------------------------------------------------------------
    | Catálogos preparados para JavaScript
    |--------------------------------------------------------------------------
    */

    $catalogoPndJson = $objetivosPnd->map(function ($objetivo) {
        return [
            'id' => (string) $objetivo->id,
            'codigo' => $objetivo->codigo,
            'nombre' => $objetivo->nombre,
        ];
    })->values()->toArray();

    $catalogoOdsJson = $objetivosOds->map(function ($objetivo) {
        return [
            'id' => (string) $objetivo->id,
            'codigo' => $objetivo->codigo,
            'nombre' => $objetivo->nombre,
        ];
    })->values()->toArray();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Editar Plan Institucional</h2>

        <small class="text-muted">
            Actualización del plan, alineación estratégica, responsables y documentación.
        </small>
    </div>

    <a href="{{ route('planes.index') }}" class="btn btn-secondary">
        Regresar
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>No se pudo actualizar el plan.</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        Formulario de actualización del Plan Institucional
    </div>

    <div class="card-body">

        <form
            action="{{ route('planes.update', $plan) }}"
            method="POST"
            enctype="multipart/form-data"
            id="form-plan">

            @csrf
            @method('PUT')

            {{-- ========================================================= --}}
            {{-- 1. INFORMACIÓN GENERAL --}}
            {{-- ========================================================= --}}

            <h5 class="mb-3">
                1. Información general
            </h5>

            <div class="mb-3">
                <label for="entidad_publica_id" class="form-label">
                    Entidad pública
                </label>

                <select
                    name="entidad_publica_id"
                    id="entidad_publica_id"
                    class="form-select @error('entidad_publica_id') is-invalid @enderror"
                    required>

                    <option value="">
                        Seleccione una entidad pública
                    </option>

                    @foreach($entidades as $entidad)
                        <option
                            value="{{ $entidad->id }}"
                            {{ (string) old('entidad_publica_id', $plan->entidad_publica_id) === (string) $entidad->id ? 'selected' : '' }}>

                            @if(!empty($entidad->codigo_institucional))
                                {{ $entidad->codigo_institucional }} —
                            @endif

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
                <label for="nombre" class="form-label">
                    Nombre del plan
                </label>

                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    class="form-control @error('nombre') is-invalid @enderror"
                    value="{{ old('nombre', $plan->nombre) }}"
                    maxlength="255"
                    required>

                @error('nombre')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="periodo" class="form-label">
                        Periodo
                    </label>

                    <input
                        type="text"
                        name="periodo"
                        id="periodo"
                        class="form-control @error('periodo') is-invalid @enderror"
                        value="{{ old('periodo', $plan->periodo) }}"
                        placeholder="Ejemplo: 2025-2029"
                        maxlength="50"
                        required>

                    @error('periodo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="estado" class="form-label">
                        Estado del plan
                    </label>

                    <select
                        name="estado"
                        id="estado"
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
                                {{ old('estado', $plan->estado) === $estadoItem ? 'selected' : '' }}>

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
                <label for="descripcion" class="form-label">
                    Descripción del plan
                </label>

                <textarea
                    name="descripcion"
                    id="descripcion"
                    rows="5"
                    class="form-control @error('descripcion') is-invalid @enderror"
                    placeholder="Describa el alcance, finalidad y resultados esperados del plan.">{{ old('descripcion', $plan->descripcion) }}</textarea>

                @error('descripcion')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <hr>

            {{-- ========================================================= --}}
            {{-- 2. ALINEACIÓN ESTRATÉGICA --}}
            {{-- ========================================================= --}}

            <h5 class="mb-3">
                2. Alineación estratégica
            </h5>

            <p class="text-muted">
                Seleccione un objetivo en cada lista y presione
                <strong>Agregar</strong>. Los objetivos aparecerán en la parte inferior
                y podrán eliminarse antes de guardar el plan.
            </p>

            <div class="row">
                {{-- PND --}}
                <div class="col-md-6 mb-4">
                    <label for="selector-pnd" class="form-label">
                        Objetivos del Plan Nacional de Desarrollo
                    </label>

                    <div class="input-group">
                        <select id="selector-pnd" class="form-select">
                            <option value="">
                                Seleccione un objetivo PND
                            </option>

                            @foreach($objetivosPnd as $objetivo)
                                <option
                                    value="{{ $objetivo->id }}"
                                    data-codigo="{{ $objetivo->codigo }}"
                                    data-nombre="{{ $objetivo->nombre }}">

                                    {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                                </option>
                            @endforeach
                        </select>

                        <button
                            type="button"
                            id="agregar-pnd"
                            class="btn btn-secondary">

                            Agregar
                        </button>
                    </div>

                    @error('objetivos_pnd')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('objetivos_pnd.*')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="mt-3">
                        <label class="form-label">
                            Objetivos PND seleccionados
                        </label>

                        <div
                            id="lista-pnd-seleccionados"
                            class="objetivos-seleccionados">
                        </div>
                    </div>
                </div>

                {{-- ODS --}}
                <div class="col-md-6 mb-4">
                    <label for="selector-ods" class="form-label">
                        Objetivos de Desarrollo Sostenible
                    </label>

                    <div class="input-group">
                        <select id="selector-ods" class="form-select">
                            <option value="">
                                Seleccione un objetivo ODS
                            </option>

                            @foreach($objetivosOds as $objetivo)
                                <option
                                    value="{{ $objetivo->id }}"
                                    data-codigo="{{ $objetivo->codigo }}"
                                    data-nombre="{{ $objetivo->nombre }}">

                                    {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                                </option>
                            @endforeach
                        </select>

                        <button
                            type="button"
                            id="agregar-ods"
                            class="btn btn-secondary">

                            Agregar
                        </button>
                    </div>

                    @error('objetivos_ods')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('objetivos_ods.*')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="mt-3">
                        <label class="form-label">
                            Objetivos ODS seleccionados
                        </label>

                        <div
                            id="lista-ods-seleccionados"
                            class="objetivos-seleccionados">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="politica_publica" class="form-label">
                        Política pública relacionada
                    </label>

                    <input
                        type="text"
                        name="politica_publica"
                        id="politica_publica"
                        class="form-control @error('politica_publica') is-invalid @enderror"
                        value="{{ old('politica_publica', $plan->politica_publica) }}"
                        maxlength="255"
                        placeholder="Escriba la política pública relacionada">

                    @error('politica_publica')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="meta_nacional" class="form-label">
                        Meta nacional relacionada
                    </label>

                    <input
                        type="text"
                        name="meta_nacional"
                        id="meta_nacional"
                        class="form-control @error('meta_nacional') is-invalid @enderror"
                        value="{{ old('meta_nacional', $plan->meta_nacional) }}"
                        maxlength="255"
                        placeholder="Escriba la meta nacional relacionada">

                    @error('meta_nacional')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- ========================================================= --}}
            {{-- 3. RESPONSABLES INSTITUCIONALES --}}
            {{-- ========================================================= --}}

            <h5 class="mb-3">
                3. Responsables institucionales
            </h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="responsable" class="form-label">
                        Responsable institucional
                    </label>

                    <input
                        type="text"
                        name="responsable"
                        id="responsable"
                        class="form-control @error('responsable') is-invalid @enderror"
                        value="{{ old('responsable', $plan->responsable) }}"
                        maxlength="255">

                    @error('responsable')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="cargo_responsable" class="form-label">
                        Cargo
                    </label>

                    <input
                        type="text"
                        name="cargo_responsable"
                        id="cargo_responsable"
                        class="form-control @error('cargo_responsable') is-invalid @enderror"
                        value="{{ old('cargo_responsable', $plan->cargo_responsable) }}"
                        maxlength="255">

                    @error('cargo_responsable')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="correo_responsable" class="form-label">
                        Correo institucional
                    </label>

                    <input
                        type="email"
                        name="correo_responsable"
                        id="correo_responsable"
                        class="form-control @error('correo_responsable') is-invalid @enderror"
                        value="{{ old('correo_responsable', $plan->correo_responsable) }}"
                        maxlength="255">

                    @error('correo_responsable')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="unidad_administrativa" class="form-label">
                        Unidad administrativa
                    </label>

                    <input
                        type="text"
                        name="unidad_administrativa"
                        id="unidad_administrativa"
                        class="form-control @error('unidad_administrativa') is-invalid @enderror"
                        value="{{ old('unidad_administrativa', $plan->unidad_administrativa) }}"
                        maxlength="255">

                    @error('unidad_administrativa')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- ========================================================= --}}
            {{-- 4. DOCUMENTACIÓN --}}
            {{-- ========================================================= --}}

            <h5 class="mb-3">
                4. Documentación de respaldo
            </h5>

            @if(!empty($plan->archivo_nombre))
                <div class="alert alert-secondary">
                    <strong>Archivo actual:</strong>

                    {{ $plan->archivo_nombre }}

                    @if(!empty($plan->archivo_tipo))
                        <span class="text-muted">
                            ({{ strtoupper($plan->archivo_tipo) }})
                        </span>
                    @endif
                </div>
            @endif

            <div class="mb-3">
                <label for="archivo" class="form-label">
                    Reemplazar archivo del plan
                </label>

                <input
                    type="file"
                    name="archivo"
                    id="archivo"
                    class="form-control @error('archivo') is-invalid @enderror"
                    accept=".pdf,.xlsx">

                <small class="text-muted">
                    Formatos permitidos: PDF y XLSX. Deje el campo vacío para conservar el archivo actual.
                </small>

                @error('archivo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <hr>

            {{-- ========================================================= --}}
            {{-- 5. OBSERVACIONES --}}
            {{-- ========================================================= --}}

            <h5 class="mb-3">
                5. Observaciones y revisión
            </h5>

            <div class="mb-3">
                <label for="observaciones" class="form-label">
                    Observaciones
                </label>

                <textarea
                    name="observaciones"
                    id="observaciones"
                    rows="5"
                    class="form-control @error('observaciones') is-invalid @enderror"
                    placeholder="Registre observaciones, recomendaciones o condiciones de aprobación.">{{ old('observaciones', $plan->observaciones) }}</textarea>

                @error('observaciones')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a
                    href="{{ route('planes.index') }}"
                    class="btn btn-secondary">

                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn btn-primary">

                    Actualizar Plan Institucional
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .objetivos-seleccionados {
        min-height: 110px;
        max-height: 280px;
        overflow-y: auto;
        padding: 8px;
        background: #efefef;
        border: 2px solid;
        border-color: #777 #fff #fff #777;
    }

    .objetivo-fila {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        margin-bottom: 6px;
        background: #d8d8d8;
        border: 2px solid;
        border-color: #fff #777 #777 #fff;
    }

    .objetivo-fila:last-child {
        margin-bottom: 0;
    }

    .objetivo-texto {
        flex: 1;
        font-size: 13px;
        line-height: 1.4;
    }

    .objetivo-texto strong {
        margin-right: 4px;
    }

    .btn-quitar {
        min-width: 32px;
        padding: 2px 8px;
        background: #b8b8b8;
        color: #111;
        border: 2px solid;
        border-color: #fff #777 #777 #fff;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-quitar:hover {
        background: #a9a9a9;
    }

    .mensaje-vacio {
        margin: 0;
        padding: 8px;
        color: #666;
        font-style: italic;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /*
    |--------------------------------------------------------------------------
    | Datos entregados por Laravel
    |--------------------------------------------------------------------------
    */

    const seleccionadosPndIniciales = @json($seleccionadosPnd);
    const seleccionadosOdsIniciales = @json($seleccionadosOds);

    const catalogoPnd = @json($catalogoPndJson);
    const catalogoOds = @json($catalogoOdsJson);

    const seleccionadosPnd = new Map();
    const seleccionadosOds = new Map();

    /*
    |--------------------------------------------------------------------------
    | Cargar selecciones guardadas
    |--------------------------------------------------------------------------
    */

    function cargarIniciales(ids, catalogo, mapa) {
        ids.forEach(function (id) {
            const idTexto = String(id);

            const objetivo = catalogo.find(function (item) {
                return String(item.id) === idTexto;
            });

            if (objetivo) {
                mapa.set(idTexto, {
                    id: idTexto,
                    codigo: objetivo.codigo,
                    nombre: objetivo.nombre
                });
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Crear fila visible e input oculto
    |--------------------------------------------------------------------------
    */

    function crearFilaObjetivo(
        objetivo,
        mapa,
        contenedorId,
        nombreCampo
    ) {
        const fila = document.createElement('div');
        fila.className = 'objetivo-fila';

        const texto = document.createElement('div');
        texto.className = 'objetivo-texto';

        const codigo = document.createElement('strong');
        codigo.textContent = objetivo.codigo;

        const nombre = document.createTextNode(
            ' — ' + objetivo.nombre
        );

        texto.appendChild(codigo);
        texto.appendChild(nombre);

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = nombreCampo;
        input.value = objetivo.id;

        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'btn-quitar';
        boton.textContent = '×';
        boton.title = 'Quitar objetivo';

        boton.addEventListener('click', function () {
            mapa.delete(objetivo.id);

            renderizarLista(
                mapa,
                contenedorId,
                nombreCampo
            );
        });

        fila.appendChild(texto);
        fila.appendChild(input);
        fila.appendChild(boton);

        return fila;
    }

    /*
    |--------------------------------------------------------------------------
    | Dibujar listado de seleccionados
    |--------------------------------------------------------------------------
    */

    function renderizarLista(
        mapa,
        contenedorId,
        nombreCampo
    ) {
        const contenedor = document.getElementById(contenedorId);

        if (!contenedor) {
            return;
        }

        contenedor.innerHTML = '';

        if (mapa.size === 0) {
            const mensaje = document.createElement('p');
            mensaje.className = 'mensaje-vacio';
            mensaje.textContent = 'No se han agregado objetivos.';

            contenedor.appendChild(mensaje);
            return;
        }

        mapa.forEach(function (objetivo) {
            const fila = crearFilaObjetivo(
                objetivo,
                mapa,
                contenedorId,
                nombreCampo
            );

            contenedor.appendChild(fila);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Agregar desde el selector
    |--------------------------------------------------------------------------
    */

    function agregarDesdeSelector(
        selectorId,
        mapa,
        contenedorId,
        nombreCampo
    ) {
        const selector = document.getElementById(selectorId);

        if (!selector) {
            return;
        }

        const opcion = selector.options[selector.selectedIndex];

        if (!opcion || !opcion.value) {
            alert('Seleccione un objetivo antes de agregarlo.');
            return;
        }

        const id = String(opcion.value);

        const objetivo = {
            id: id,
            codigo: opcion.dataset.codigo || '',
            nombre: opcion.dataset.nombre || ''
        };

        if (mapa.has(id)) {
            alert('Este objetivo ya fue agregado.');
            selector.value = '';
            return;
        }

        mapa.set(id, objetivo);

        renderizarLista(
            mapa,
            contenedorId,
            nombreCampo
        );

        selector.value = '';
    }

    /*
    |--------------------------------------------------------------------------
    | Inicialización
    |--------------------------------------------------------------------------
    */

    cargarIniciales(
        seleccionadosPndIniciales,
        catalogoPnd,
        seleccionadosPnd
    );

    cargarIniciales(
        seleccionadosOdsIniciales,
        catalogoOds,
        seleccionadosOds
    );

    renderizarLista(
        seleccionadosPnd,
        'lista-pnd-seleccionados',
        'objetivos_pnd[]'
    );

    renderizarLista(
        seleccionadosOds,
        'lista-ods-seleccionados',
        'objetivos_ods[]'
    );

    /*
    |--------------------------------------------------------------------------
    | Eventos
    |--------------------------------------------------------------------------
    */

    const botonAgregarPnd = document.getElementById('agregar-pnd');
    const botonAgregarOds = document.getElementById('agregar-ods');

    if (botonAgregarPnd) {
        botonAgregarPnd.addEventListener('click', function () {
            agregarDesdeSelector(
                'selector-pnd',
                seleccionadosPnd,
                'lista-pnd-seleccionados',
                'objetivos_pnd[]'
            );
        });
    }

    if (botonAgregarOds) {
        botonAgregarOds.addEventListener('click', function () {
            agregarDesdeSelector(
                'selector-ods',
                seleccionadosOds,
                'lista-ods-seleccionados',
                'objetivos_ods[]'
            );
        });
    }
});
</script>

@endsection
