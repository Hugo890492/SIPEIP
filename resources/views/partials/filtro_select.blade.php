<div class="{{ $clase ?? 'col-md-3' }}">
    <label class="form-label" for="filtro-{{ $campo }}">{{ $etiqueta }}</label>
    <select class="form-select" id="filtro-{{ $campo }}" name="{{ $campo }}">
        <option value="">{{ $todos ?? 'Todas las opciones' }}</option>
        @forelse($opciones as $valor => $texto)
            <option value="{{ $valor }}" @selected((string) request($campo, '') === (string) $valor)>{{ $texto }}</option>
        @empty
            <option value="" disabled>No hay opciones registradas</option>
        @endforelse
    </select>
</div>
