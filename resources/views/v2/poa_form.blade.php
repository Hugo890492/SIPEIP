<div class="row g-2"><div class="col-md-2"><label>Código</label><input name="codigo" class="form-control" required maxlength="50" value="{{ old('codigo',$a?->codigo) }}"></div><div class="col-md-10"><label>Actividad operativa</label><input name="nombre" class="form-control" required value="{{ old('nombre',$a?->nombre) }}"></div><div class="col-12"><label>Descripción</label><textarea name="descripcion" class="form-control" required>{{ old('descripcion',$a?->descripcion) }}</textarea></div><div class="col-md-6"><label>Plan</label><select name="plan_institucional_id" class="form-select" data-poa-plan required><option value="">Seleccione un plan</option>@foreach($planes as $plan)<option value="{{ $plan->id }}" @selected(old('plan_institucional_id',$a?->plan_institucional_id)==$plan->id)>{{ $plan->nombre }}</option>@endforeach</select></div><div class="col-md-6"><label>Proyecto (opcional, del mismo plan)</label><select name="proyecto_id" class="form-select" data-poa-proyecto><option value="">Sin proyecto</option>@foreach($proyectos as $p)<option value="{{ $p->id }}" data-plan="{{ $p->plan_institucional_id }}" @selected(old('proyecto_id',$a?->proyecto_id)==$p->id)>{{ $p->codigo }} {{ $p->nombre }}</option>@endforeach</select></div><div class="col-md-4"><label>Inicio</label><input type="date" name="fecha_inicio" class="form-control" required value="{{ old('fecha_inicio',$a?->fecha_inicio?->toDateString()??now()->toDateString()) }}"></div><div class="col-md-4"><label>Fin</label><input type="date" name="fecha_fin" class="form-control" required value="{{ old('fecha_fin',$a?->fecha_fin?->toDateString()??now()->addDays(7)->toDateString()) }}"></div><div class="col-md-4"><label>Presupuesto USD</label><input type="number" step="0.01" min="0" class="form-control" name="presupuesto" required value="{{ old('presupuesto',$a?->presupuesto??0) }}"></div></div>

<script>
(() => {
    const form = document.currentScript.closest('form');
    const plan = form?.querySelector('[data-poa-plan]');
    const proyecto = form?.querySelector('[data-poa-proyecto]');
    if (!plan || !proyecto) return;
    const opciones = Array.from(proyecto.options).filter(o=>o.value).map(o=>o.cloneNode(true));
    function actualizar(){
        const anterior=proyecto.value;
        const disponibles=opciones.filter(o=>plan.value && o.dataset.plan===plan.value);
        proyecto.replaceChildren(new Option(plan.value ? (disponibles.length ? 'Sin proyecto' : 'Sin proyectos en este plan') : 'Seleccione primero un plan', ''));
        disponibles.forEach(o=>proyecto.add(o.cloneNode(true)));
        proyecto.value=disponibles.some(o=>o.value===anterior)?anterior:'';
    }
    plan.addEventListener('change',actualizar); actualizar();
})();
</script>
