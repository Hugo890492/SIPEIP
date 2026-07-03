<div class="mb-3">
    <label class="form-label">Plan institucional</label>
    <select name="plan_institucional_id" class="form-select">
        <option value="">Seleccione un plan</option>
        @foreach($planes as $plan)
            <option value="{{ $plan->id }}" {{ old('plan_institucional_id', $indicador->plan_institucional_id ?? '') == $plan->id ? 'selected' : '' }}>
                {{ $plan->nombre }}
            </option>
        @endforeach
    </select>
    @error('plan_institucional_id') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control" value="{{ old('codigo', $indicador->codigo ?? '') }}">
        @error('codigo') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label class="form-label">Nombre del indicador</label>
        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $indicador->nombre ?? '') }}">
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <label class="form-label">Línea base</label>
        <input type="number" step="0.01" name="linea_base" class="form-control" value="{{ old('linea_base', $indicador->linea_base ?? 0) }}">
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Meta</label>
        <input type="number" step="0.01" name="meta" class="form-control" value="{{ old('meta', $indicador->meta ?? 0) }}">
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Valor actual</label>
        <input type="number" step="0.01" name="valor_actual" class="form-control" value="{{ old('valor_actual', $indicador->valor_actual ?? 0) }}">
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Unidad</label>
        <input type="text" name="unidad_medida" class="form-control" placeholder="%, número, USD" value="{{ old('unidad_medida', $indicador->unidad_medida ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Periodicidad</label>
        <select name="periodicidad" class="form-select">
            @foreach(['Mensual','Trimestral','Semestral','Anual'] as $periodo)
                <option value="{{ $periodo }}" {{ old('periodicidad', $indicador->periodicidad ?? '') == $periodo ? 'selected' : '' }}>{{ $periodo }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-5 mb-3">
        <label class="form-label">Responsable</label>
        <input type="text" name="responsable" class="form-control" value="{{ old('responsable', $indicador->responsable ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
            <option value="1" {{ old('estado', $indicador->estado ?? 1) == 1 ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ old('estado', $indicador->estado ?? 1) == 0 ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
</div>
