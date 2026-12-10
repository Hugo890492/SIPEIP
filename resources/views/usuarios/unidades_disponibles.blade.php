<datalist id="unidades-usuario">@foreach($unidades as $unidad)<option data-entidad="{{ $unidad->entidad_publica_id }}" value="{{ $unidad->unidad_administrativa }}"></option>@endforeach</datalist>
<script>
(() => {
    const form=document.currentScript.closest('form');
    const entidad=form?.querySelector('[name="entidad_publica_id"]');
    const lista=form?.querySelector('#unidades-usuario');
    if(!entidad||!lista)return;
    const opciones=Array.from(lista.options).map(o=>o.cloneNode(true));
    function actualizar(){lista.replaceChildren(...opciones.filter(o=>o.dataset.entidad===entidad.value).map(o=>o.cloneNode(true)));}
    entidad.addEventListener('change',actualizar);actualizar();
})();
</script>
