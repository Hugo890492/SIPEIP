<div class="mb-3">
    <label class="form-label">Plan institucional</label>
    <select name="plan_institucional_id" class="form-select">
        <option value="">Seleccione un plan</option>
        @foreach($planes as $plan)
            <option value="{{ $plan->id }}" {{ old('plan_institucional_id', $seguimiento->plan_institucional_id ?? '') == $plan->id ? 'selected' : '' }}>
                {{ $plan->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Fecha de reporte</label>
        <input type="date" name="fecha_reporte" class="form-control" value="{{ old('fecha_reporte', $seguimiento->fecha_reporte ?? '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Avance físico (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="avance_fisico" class="form-control" value="{{ old('avance_fisico', $seguimiento->avance_fisico ?? 0) }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Avance financiero (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="avance_financiero" class="form-control" value="{{ old('avance_financiero', $seguimiento->avance_financiero ?? 0) }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Riesgo</label>
        <select name="riesgo" class="form-select">
            @foreach(['Bajo','Medio','Alto'] as $riesgo)
                <option value="{{ $riesgo }}" {{ old('riesgo', $seguimiento->riesgo ?? '') == $riesgo ? 'selected' : '' }}>{{ $riesgo }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
            @foreach(array_unique(array_filter(['En seguimiento','Con retraso','Finalizado','Suspendido',$seguimiento->estado ?? null])) as $estado)
                <option value="{{ $estado }}" {{ old('estado', $seguimiento->estado ?? '') == $estado ? 'selected' : '' }}>{{ $estado }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Observaciones</label>
    <textarea name="observaciones" class="form-control" rows="4">{{ old('observaciones', $seguimiento->observaciones ?? '') }}</textarea>
</div>
