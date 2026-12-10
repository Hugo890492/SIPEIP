<div class="row g-2"><div class="col-md-2"><label>Cuadrante</label><select class="form-select" name="cuadrante">@foreach(['FO','DO','FA','DA'] as $q)<option @selected($estrategia?->cuadrante===$q)>{{ $q }}</option>@endforeach</select></div><div class="col-md-10"><label>Estrategia</label><textarea class="form-control" name="descripcion" required>{{ $estrategia?->descripcion }}</textarea></div><div class="col-md-6"><label>Factores cruzados (seleccione al menos uno de cada tipo)</label><div class="bg-light p-2" style="max-height:220px;overflow:auto">@forelse($foda->factores as $factor)<label class="d-block" data-factor-tipo="{{ $factor->tipo }}"><input type="checkbox" name="factores[]" value="{{ $factor->id }}" @checked($estrategia?->factores->contains('id',$factor->id)??false)> {{ $factor->tipo }} — {{ $factor->descripcion }}</label>@empty<p class="text-muted">Registre primero los factores del análisis.</p>@endforelse</div></div><div class="col-md-6"><label>OEI vinculados y activos</label>@forelse($oeis as $o)<label class="d-block"><input type="checkbox" name="oei[]" value="{{ $o->id }}" @checked($estrategia?->objetivos->contains('id',$o->id)??false)> {{ $o->codigo }} {{ $o->nombre }}<small class="d-block text-muted">PND: {{ $o->pnd->pluck('codigo')->join(', ') }} · ODS: {{ $o->ods->pluck('codigo')->join(', ') }}</small></label>@empty<p>Vincule OEI al proyecto antes de formular estrategias.</p>@endforelse</div></div>

<script>
(() => {
  const form=document.currentScript.closest('form');
  const cuadrante=form?.querySelector('[name="cuadrante"]');
  if(!cuadrante)return;
  const tipos={FO:['F','O'],DO:['D','O'],FA:['F','A'],DA:['D','A']};
  function mostrar(){
    form.querySelectorAll('[data-factor-tipo]').forEach(label=>{
      const valido=tipos[cuadrante.value]?.includes(label.dataset.factorTipo);
      const input=label.querySelector('input');
      label.classList.toggle('d-none',!valido); input.disabled=!valido;
      if(!valido)input.checked=false;
    });
  }
  cuadrante.addEventListener('change',mostrar); mostrar();
})();
</script>
