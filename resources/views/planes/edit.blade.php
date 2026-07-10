@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Plan Institucional</h2>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <strong>Actualizar información y documento del plan</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('planes.update', $plan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Entidad pública</label>
                <select name="entidad_publica_id" class="form-select">
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ $plan->entidad_publica_id == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('entidad_publica_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del plan</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $plan->nombre) }}">
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Periodo</label>
                <input type="text" name="periodo" class="form-control" value="{{ old('periodo', $plan->periodo) }}">
                @error('periodo') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion', $plan->descripcion) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado del plan</label>
                <select name="estado" class="form-select">
                    <option value="Borrador" {{ $plan->estado == 'Borrador' ? 'selected' : '' }}>Borrador</option>
                    <option value="En revisión" {{ $plan->estado == 'En revisión' ? 'selected' : '' }}>En revisión</option>
                    <option value="Aprobado" {{ $plan->estado == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                    <option value="Observado" {{ $plan->estado == 'Observado' ? 'selected' : '' }}>Observado</option>
                </select>
            </div>

            @if($plan->archivo_path)
                <div class="alert alert-info">
                    Archivo actual:
                    <a href="{{ asset('storage/' . $plan->archivo_path) }}" target="_blank">
                        {{ $plan->archivo_nombre }}
                    </a>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Reemplazar documento del plan</label>
                <input type="file" name="archivo" class="form-control" accept=".pdf,.xlsx">
                <small class="text-muted">Formatos permitidos: PDF o XLSX. Tamaño máximo: 5 MB.</small>
                @error('archivo') <br><small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <a href="{{ route('planes.index') }}" class="btn btn-secondary">Cancelar</a>
                    <hr>

<h5>Alineación Estratégica SIPeIP</h5>


<div class="row">

    <div class="col-md-6 mb-3">

        <label>
            Objetivo del Plan Nacional de Desarrollo
        </label>

        <select name="objetivo_pnd" class="form-select">

            <option value="">
                Seleccione objetivo
            </option>


            @foreach([
                'PND-01 Seguridad integral y paz ciudadana',
                'PND-02 Desarrollo social y reducción de desigualdades',
                'PND-03 Educación, salud y bienestar',
                'PND-04 Reactivación económica y empleo',
                'PND-05 Infraestructura, movilidad y conectividad',
                'PND-06 Transición ecológica y gestión ambiental',
                'PND-07 Desarrollo territorial y gestión de riesgos',
                'PND-08 Institucionalidad y transparencia pública',
                'PND-09 Planificación e inversión pública'
            ] as $pnd)

            <option value="{{ $pnd }}"
                {{ old('objetivo_pnd',$plan->objetivo_pnd)==$pnd ? 'selected':'' }}>

                {{ $pnd }}

            </option>

            @endforeach

        </select>

    </div>



    <div class="col-md-6 mb-3">

        <label>
            Objetivo de Desarrollo Sostenible
        </label>

        <select name="objetivo_ods" class="form-select">

            <option value="">
                Seleccione ODS
            </option>


            @foreach([
                'ODS-01 Fin de la pobreza',
                'ODS-02 Hambre cero',
                'ODS-03 Salud y bienestar',
                'ODS-04 Educación de calidad',
                'ODS-05 Igualdad de género',
                'ODS-06 Agua limpia y saneamiento',
                'ODS-07 Energía limpia',
                'ODS-08 Trabajo decente',
                'ODS-09 Industria e innovación',
                'ODS-10 Reducción desigualdades',
                'ODS-11 Ciudades sostenibles',
                'ODS-12 Consumo responsable',
                'ODS-13 Acción climática',
                'ODS-14 Vida submarina',
                'ODS-15 Ecosistemas terrestres',
                'ODS-16 Paz e instituciones sólidas',
                'ODS-17 Alianzas'
            ] as $ods)


            <option value="{{ $ods }}"
            {{ old('objetivo_ods',$plan->objetivo_ods)==$ods ? 'selected':'' }}>

                {{ $ods }}

            </option>


            @endforeach

        </select>

    </div>

</div>
            <hr>


            <h5>Responsables Institucionales</h5>


            <div class="row">


            <div class="col-md-6 mb-3">

            <label>Responsable institucional</label>

            <input
            type="text"
            name="responsable"
            class="form-control"
            value="{{ old('responsable',$plan->responsable) }}">

            </div>



            <div class="col-md-6 mb-3">

            <label>Cargo</label>

            <input
            type="text"
            name="cargo_responsable"
            class="form-control"
            value="{{ old('cargo_responsable',$plan->cargo_responsable) }}">

            </div>


            </div>



            <div class="row">

            <div class="col-md-6 mb-3">

            <label>Correo institucional</label>

            <input
            type="email"
            name="correo_responsable"
            class="form-control"
            value="{{ old('correo_responsable',$plan->correo_responsable) }}">

            </div>



            <div class="col-md-6 mb-3">

            <label>Unidad administrativa</label>

            <input
            type="text"
            name="unidad_administrativa"
            class="form-control"
            value="{{ old('unidad_administrativa',$plan->unidad_administrativa) }}">

            </div>


            </div>



            <hr>


            <h5>Revisión del Plan</h5>


            <div class="mb-3">

            <label>Observaciones</label>

            <textarea
            name="observaciones"
            rows="4"
            class="form-control">{{ old('observaciones',$plan->observaciones) }}</textarea>


            </div>
            <button class="btn btn-primary">Actualizar Plan</button>
        </form>
    </div>
</div>

@endsection
