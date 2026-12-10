@if($errors->any())
    <div class="alert alert-danger"><strong>Corrige los siguientes datos:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="row g-3">
    <div class="col-md-4"><label for="codigo" class="form-label">Código *</label><input required maxlength="50" type="text" name="codigo" id="codigo" class="form-control" value="{{ old('codigo', $proyecto->codigo ?? '') }}" placeholder="PROY-001"></div>
    <div class="col-md-8"><label for="nombre" class="form-label">Nombre del proyecto *</label><input required maxlength="255" type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $proyecto->nombre ?? '') }}"></div>
    <div class="col-md-6"><label for="entidad_publica_id" class="form-label">Entidad pública *</label><select required name="entidad_publica_id" id="entidad_publica_id" class="form-select"><option value="">Seleccione una entidad</option>@foreach($entidades as $entidad)<option value="{{ $entidad->id }}" @selected((string)old('entidad_publica_id', $proyecto->entidad_publica_id ?? '')===(string)$entidad->id)>{{ $entidad->nombre }}</option>@endforeach</select></div>
    <div class="col-md-6"><label for="plan_institucional_id" class="form-label">Plan institucional *</label><select required name="plan_institucional_id" id="plan_institucional_id" class="form-select"><option value="">Seleccione un plan</option>@foreach($planes as $plan)<option value="{{ $plan->id }}" data-entidad="{{ $plan->entidad_publica_id }}" @selected((string)old('plan_institucional_id', $proyecto->plan_institucional_id ?? '')===(string)$plan->id)>{{ $plan->nombre }} ({{ $plan->periodo }})</option>@endforeach</select><small class="text-muted">Solo se mostrarán planes de la entidad seleccionada.</small></div>
    <div class="col-md-6"><label for="responsable" class="form-label">Responsable del proyecto</label><input type="text" maxlength="255" name="responsable" id="responsable" class="form-control" value="{{ old('responsable', $proyecto->responsable ?? '') }}"></div>
    <div class="col-md-3"><label for="presupuesto" class="form-label">Presupuesto (USD) *</label><input required type="number" step="0.01" min="0" name="presupuesto" id="presupuesto" class="form-control" value="{{ old('presupuesto', $proyecto->presupuesto ?? '0.00') }}"></div>
    <div class="col-md-3"><label for="estado" class="form-label">Estado *</label><select required name="estado" id="estado" class="form-select">@foreach($estados as $estado)<option value="{{ $estado }}" @selected(old('estado', $proyecto->estado ?? 'En formulación')===$estado)>{{ $estado }}</option>@endforeach</select></div>
    <div class="col-md-6"><label for="fecha_inicio" class="form-label">Fecha de inicio</label><input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ old('fecha_inicio', isset($proyecto) ? $proyecto->fecha_inicio?->format('Y-m-d') : '') }}"></div>
    <div class="col-md-6"><label for="fecha_fin" class="form-label">Fecha de finalización</label><input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ old('fecha_fin', isset($proyecto) ? $proyecto->fecha_fin?->format('Y-m-d') : '') }}"></div>
    <div class="col-12"><label for="descripcion" class="form-label">Descripción</label><textarea rows="3" name="descripcion" id="descripcion" class="form-control">{{ old('descripcion', $proyecto->descripcion ?? '') }}</textarea></div>
    <div class="col-md-6"><label for="beneficiarios" class="form-label">Beneficiarios</label><textarea rows="3" name="beneficiarios" id="beneficiarios" class="form-control" placeholder="Población beneficiaria y alcance">{{ old('beneficiarios', $proyecto->beneficiarios ?? '') }}</textarea></div>
    <div class="col-md-6"><label for="actividades" class="form-label">Actividades principales</label><textarea rows="3" name="actividades" id="actividades" class="form-control" placeholder="Actividades y productos del proyecto">{{ old('actividades', $proyecto->actividades ?? '') }}</textarea></div>
</div>
<div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-primary">Guardar proyecto</button><a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a></div>
<script>
(() => {
    const entidad = document.getElementById('entidad_publica_id');
    const plan = document.getElementById('plan_institucional_id');
    if (!entidad || !plan) return;
    const options = Array.from(plan.options).filter(o => o.value).map(o => o.cloneNode(true));
    function filtrar() {
        const previo = plan.value;
        const disponibles = options.filter(o => entidad.value && o.dataset.entidad === entidad.value);
        plan.replaceChildren(new Option(entidad.value ? (disponibles.length ? 'Seleccione un plan' : 'No hay planes de esta entidad') : 'Seleccione primero una entidad', ''));
        disponibles.forEach(o => plan.add(o.cloneNode(true)));
        plan.value = disponibles.some(o => o.value === previo) ? previo : '';
    }
    if (!entidad.value && entidad.options.length === 2) entidad.selectedIndex = 1;
    entidad.addEventListener('change', filtrar);
    filtrar();
})();
</script>
