<div class="mb-3">
    <label class="form-label">Plan institucional</label>
    @php
    $objetivosPND = [
        'PND-01 Seguridad integral y paz ciudadana',
        'PND-02 Desarrollo social y reducción de desigualdades',
        'PND-03 Educación, salud y bienestar',
        'PND-04 Reactivación económica y empleo',
        'PND-05 Infraestructura, movilidad y conectividad',
        'PND-06 Transición ecológica y gestión ambiental',
        'PND-07 Desarrollo territorial y gestión de riesgos',
        'PND-08 Institucionalidad, transparencia y eficiencia pública',
        'PND-09 Planificación, inversión pública y sostenibilidad fiscal',
    ];

    $objetivosODS = [
        'ODS-01 Fin de la pobreza',
        'ODS-02 Hambre cero',
        'ODS-03 Salud y bienestar',
        'ODS-04 Educación de calidad',
        'ODS-05 Igualdad de género',
        'ODS-06 Agua limpia y saneamiento',
        'ODS-07 Energía asequible y no contaminante',
        'ODS-08 Trabajo decente y crecimiento económico',
        'ODS-09 Industria, innovación e infraestructura',
        'ODS-10 Reducción de las desigualdades',
        'ODS-11 Ciudades y comunidades sostenibles',
        'ODS-12 Producción y consumo responsables',
        'ODS-13 Acción por el clima',
        'ODS-14 Vida submarina',
        'ODS-15 Vida de ecosistemas terrestres',
        'ODS-16 Paz, justicia e instituciones sólidas',
        'ODS-17 Alianzas para lograr los objetivos',
    ];

    $tiposIndicador = [
        'Estratégico',
        'Gestión',
        'Resultado',
        'Impacto',
        'Operativo',
    ];
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Objetivo del PND</label>
        <select name="objetivo_pnd" class="form-select">
            <option value="">Seleccione un objetivo del PND</option>
            @foreach($objetivosPND as $objetivo)
                <option value="{{ $objetivo }}"
                    {{ old('objetivo_pnd', $indicador->objetivo_pnd ?? '') == $objetivo ? 'selected' : '' }}>
                    {{ $objetivo }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Objetivo de Desarrollo Sostenible</label>
        <select name="objetivo_ods" class="form-select">
            <option value="">Seleccione un ODS</option>
            @foreach($objetivosODS as $ods)
                <option value="{{ $ods }}"
                    {{ old('objetivo_ods', $indicador->objetivo_ods ?? '') == $ods ? 'selected' : '' }}>
                    {{ $ods }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Tipo de indicador</label>
    <select name="tipo_indicador" class="form-select">
        <option value="">Seleccione el tipo</option>
        @foreach($tiposIndicador as $tipo)
            <option value="{{ $tipo }}"
                {{ old('tipo_indicador', $indicador->tipo_indicador ?? '') == $tipo ? 'selected' : '' }}>
                {{ $tipo }}
            </option>
        @endforeach
    </select>
</div>
    @php
    $objetivosPND = [
        'PND-01 Seguridad integral y paz ciudadana',
        'PND-02 Desarrollo social y reducción de desigualdades',
        'PND-03 Educación, salud y bienestar',
        'PND-04 Reactivación económica y empleo',
        'PND-05 Infraestructura, movilidad y conectividad',
        'PND-06 Transición ecológica y gestión ambiental',
        'PND-07 Desarrollo territorial y gestión de riesgos',
        'PND-08 Institucionalidad, transparencia y eficiencia pública',
        'PND-09 Planificación, inversión pública y sostenibilidad fiscal',
    ];

    $objetivosODS = [
        'ODS-01 Fin de la pobreza',
        'ODS-02 Hambre cero',
        'ODS-03 Salud y bienestar',
        'ODS-04 Educación de calidad',
        'ODS-05 Igualdad de género',
        'ODS-06 Agua limpia y saneamiento',
        'ODS-07 Energía asequible y no contaminante',
        'ODS-08 Trabajo decente y crecimiento económico',
        'ODS-09 Industria, innovación e infraestructura',
        'ODS-10 Reducción de las desigualdades',
        'ODS-11 Ciudades y comunidades sostenibles',
        'ODS-12 Producción y consumo responsables',
        'ODS-13 Acción por el clima',
        'ODS-14 Vida submarina',
        'ODS-15 Vida de ecosistemas terrestres',
        'ODS-16 Paz, justicia e instituciones sólidas',
        'ODS-17 Alianzas para lograr los objetivos',
    ];
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Objetivo del PND</label>
        <select name="objetivo_pnd" class="form-select">
            <option value="">Seleccione un objetivo del PND</option>
            @foreach($objetivosPND as $objetivo)
                <option value="{{ $objetivo }}"
                    {{ old('objetivo_pnd', $indicador->objetivo_pnd ?? '') == $objetivo ? 'selected' : '' }}>
                    {{ $objetivo }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Objetivo de Desarrollo Sostenible</label>
        <select name="objetivo_ods" class="form-select">
            <option value="">Seleccione un ODS</option>
            @foreach($objetivosODS as $ods)
                <option value="{{ $ods }}"
                    {{ old('objetivo_ods', $indicador->objetivo_ods ?? '') == $ods ? 'selected' : '' }}>
                    {{ $ods }}
                </option>
            @endforeach
        </select>
    </div>
</div>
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
