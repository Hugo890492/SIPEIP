@php
    /*
    |--------------------------------------------------------------------------
    | Selecciones existentes
    |--------------------------------------------------------------------------
    | En edición se cargan las relaciones guardadas.
    | En creación se usan arreglos vacíos.
    */

    $planesSeleccionados = collect(
        old(
            'planes',
            isset($indicador)
                ? $indicador->planes->pluck('id')->toArray()
                : []
        )
    )->map(function ($id) {
        return (string) $id;
    })->toArray();

    $pndSeleccionados = collect(
        old(
            'objetivos_pnd',
            isset($indicador)
                ? $indicador->objetivosPnd->pluck('id')->toArray()
                : []
        )
    )->map(function ($id) {
        return (string) $id;
    })->toArray();

    $odsSeleccionados = collect(
        old(
            'objetivos_ods',
            isset($indicador)
                ? $indicador->objetivosOds->pluck('id')->toArray()
                : []
        )
    )->map(function ($id) {
        return (string) $id;
    })->toArray();

    $tiposIndicador = [
        'Estratégico',
        'Gestión',
        'Resultado',
        'Impacto',
        'Operativo',
    ];

    $periodicidades = [
        'Mensual',
        'Trimestral',
        'Semestral',
        'Anual',
    ];
@endphp

{{-- =============================================================== --}}
{{-- 1. IDENTIFICACIÓN DEL INDICADOR --}}
{{-- =============================================================== --}}

<h5 class="mb-3">
    1. Identificación del indicador
</h5>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="codigo" class="form-label">
            Código
        </label>

        <input
            type="text"
            name="codigo"
            id="codigo"
            class="form-control @error('codigo') is-invalid @enderror"
            value="{{ old('codigo', $indicador->codigo ?? '') }}"
            maxlength="50"
            placeholder="Ejemplo: IND-EDU-001"
            required>

        @error('codigo')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label for="nombre" class="form-label">
            Nombre del indicador
        </label>

        <input
            type="text"
            name="nombre"
            id="nombre"
            class="form-control @error('nombre') is-invalid @enderror"
            value="{{ old('nombre', $indicador->nombre ?? '') }}"
            maxlength="255"
            placeholder="Escriba el nombre completo del indicador"
            required>

        @error('nombre')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="tipo_indicador" class="form-label">
            Tipo de indicador
        </label>

        <select
            name="tipo_indicador"
            id="tipo_indicador"
            class="form-select @error('tipo_indicador') is-invalid @enderror">

            <option value="">
                Seleccione el tipo
            </option>

            @foreach($tiposIndicador as $tipo)
                <option
                    value="{{ $tipo }}"
                    {{ old('tipo_indicador', $indicador->tipo_indicador ?? '') === $tipo ? 'selected' : '' }}>

                    {{ $tipo }}
                </option>
            @endforeach
        </select>

        @error('tipo_indicador')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="estado" class="form-label">
            Estado
        </label>

        <select
            name="estado"
            id="estado"
            class="form-select @error('estado') is-invalid @enderror"
            required>

            <option
                value="1"
                {{ (string) old('estado', $indicador->estado ?? 1) === '1' ? 'selected' : '' }}>

                Activo
            </option>

            <option
                value="0"
                {{ (string) old('estado', $indicador->estado ?? 1) === '0' ? 'selected' : '' }}>

                Inactivo
            </option>
        </select>

        @error('estado')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<hr>

{{-- =============================================================== --}}
{{-- 2. PLANES INSTITUCIONALES ASOCIADOS --}}
{{-- =============================================================== --}}

<h5 class="mb-3">
    2. Planes institucionales asociados
</h5>

<p class="text-muted">
    El indicador puede quedar sin plan o relacionarse con uno o varios planes
    institucionales existentes.
</p>

<div class="mb-3">
    <label for="planes" class="form-label">
        Seleccione los planes
    </label>

    <select
        name="planes[]"
        id="planes"
        class="form-select @error('planes') is-invalid @enderror"
        multiple
        size="9">

        @forelse($planes as $plan)
            <option
                value="{{ $plan->id }}"
                {{ in_array((string) $plan->id, $planesSeleccionados, true) ? 'selected' : '' }}>

                {{ $plan->nombre }}
                — {{ $plan->entidad?->nombre ?? 'Sin entidad pública' }}
            </option>
        @empty
            <option disabled>
                No existen planes institucionales registrados
            </option>
        @endforelse
    </select>

    <small class="text-muted">
        En Windows, mantenga presionada la tecla Ctrl para seleccionar o quitar
        varios planes.
    </small>

    @error('planes')
        <div class="text-danger mt-1">
            {{ $message }}
        </div>
    @enderror

    @error('planes.*')
        <div class="text-danger mt-1">
            {{ $message }}
        </div>
    @enderror
</div>

<hr>

{{-- =============================================================== --}}
{{-- 3. ALINEACIÓN CON PND Y ODS --}}
{{-- =============================================================== --}}

<h5 class="mb-3">
    3. Alineación estratégica
</h5>

<p class="text-muted">
    Relacione el indicador directamente con uno o varios objetivos del
    Plan Nacional de Desarrollo y de los Objetivos de Desarrollo Sostenible.
</p>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="objetivos_pnd" class="form-label">
            Objetivos del PND
        </label>

        <select
            name="objetivos_pnd[]"
            id="objetivos_pnd"
            class="form-select @error('objetivos_pnd') is-invalid @enderror"
            multiple
            size="9">

            @forelse($objetivosPnd as $objetivo)
                <option
                    value="{{ $objetivo->id }}"
                    {{ in_array((string) $objetivo->id, $pndSeleccionados, true) ? 'selected' : '' }}>

                    {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                </option>
            @empty
                <option disabled>
                    No existen objetivos PND registrados
                </option>
            @endforelse
        </select>

        <small class="text-muted">
            Puede vincular ninguno, uno o varios objetivos PND.
        </small>

        @error('objetivos_pnd')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror

        @error('objetivos_pnd.*')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="objetivos_ods" class="form-label">
            Objetivos de Desarrollo Sostenible
        </label>

        <select
            name="objetivos_ods[]"
            id="objetivos_ods"
            class="form-select @error('objetivos_ods') is-invalid @enderror"
            multiple
            size="9">

            @forelse($objetivosOds as $objetivo)
                <option
                    value="{{ $objetivo->id }}"
                    {{ in_array((string) $objetivo->id, $odsSeleccionados, true) ? 'selected' : '' }}>

                    {{ $objetivo->codigo }} — {{ $objetivo->nombre }}
                </option>
            @empty
                <option disabled>
                    No existen objetivos ODS registrados
                </option>
            @endforelse
        </select>

        <small class="text-muted">
            Puede vincular ninguno, uno o varios objetivos ODS.
        </small>

        @error('objetivos_ods')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror

        @error('objetivos_ods.*')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<hr>

{{-- =============================================================== --}}
{{-- 4. VALORES DE MEDICIÓN --}}
{{-- =============================================================== --}}

<h5 class="mb-3">
    4. Valores de medición y cumplimiento
</h5>

<div class="row">
    <div class="col-md-3 mb-3">
        <label for="linea_base" class="form-label">
            Línea base
        </label>

        <input
            type="number"
            step="0.01"
            min="0"
            name="linea_base"
            id="linea_base"
            class="form-control @error('linea_base') is-invalid @enderror"
            value="{{ old('linea_base', $indicador->linea_base ?? 0) }}"
            required>

        @error('linea_base')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label for="meta" class="form-label">
            Meta
        </label>

        <input
            type="number"
            step="0.01"
            min="0"
            name="meta"
            id="meta"
            class="form-control @error('meta') is-invalid @enderror"
            value="{{ old('meta', $indicador->meta ?? 0) }}"
            required>

        @error('meta')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label for="valor_actual" class="form-label">
            Valor actual
        </label>

        <input
            type="number"
            step="0.01"
            min="0"
            name="valor_actual"
            id="valor_actual"
            class="form-control @error('valor_actual') is-invalid @enderror"
            value="{{ old('valor_actual', $indicador->valor_actual ?? 0) }}"
            required>

        @error('valor_actual')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label for="unidad_medida" class="form-label">
            Unidad de medida
        </label>

        <input
            type="text"
            name="unidad_medida"
            id="unidad_medida"
            class="form-control @error('unidad_medida') is-invalid @enderror"
            value="{{ old('unidad_medida', $indicador->unidad_medida ?? '') }}"
            maxlength="50"
            placeholder="%, número, USD, km">

        @error('unidad_medida')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<hr>

{{-- =============================================================== --}}
{{-- 5. CONTROL Y RESPONSABILIDAD --}}
{{-- =============================================================== --}}

<h5 class="mb-3">
    5. Control y responsabilidad
</h5>

<div class="row">
    <div class="col-md-5 mb-3">
        <label for="periodicidad" class="form-label">
            Periodicidad
        </label>

        <select
            name="periodicidad"
            id="periodicidad"
            class="form-select @error('periodicidad') is-invalid @enderror">

            <option value="">
                Seleccione la periodicidad
            </option>

            @foreach($periodicidades as $periodo)
                <option
                    value="{{ $periodo }}"
                    {{ old('periodicidad', $indicador->periodicidad ?? '') === $periodo ? 'selected' : '' }}>

                    {{ $periodo }}
                </option>
            @endforeach
        </select>

        @error('periodicidad')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-7 mb-3">
        <label for="responsable" class="form-label">
            Responsable del indicador
        </label>

        <input
            type="text"
            name="responsable"
            id="responsable"
            class="form-control @error('responsable') is-invalid @enderror"
            value="{{ old('responsable', $indicador->responsable ?? '') }}"
            maxlength="255"
            placeholder="Unidad, dirección o funcionario responsable">

        @error('responsable')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>
