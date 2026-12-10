@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Seguimiento</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('seguimientos.update', $seguimiento) }}" method="POST">
            @csrf
            @method('PUT')
            @include('seguimientos.partials.form', ['seguimiento' => $seguimiento])
            <a href="{{ route('seguimientos.index') }}" class="btn btn-secondary">Cancelar</a>
            <hr>

<h5>Periodo de evaluación</h5>


<div class="mb-3">

<label>
Periodo evaluado
</label>

<input
type="text"
name="periodo_evaluado"
class="form-control"
placeholder="Ej: Primer semestre 2026"
value="{{ old('periodo_evaluado',$seguimiento->periodo_evaluado) }}">

</div>



<hr>


<h5>Evaluación técnica</h5>


<div class="mb-3">

<label>
Resultado obtenido
</label>

<textarea
name="resultado_obtenido"
class="form-control">{{ old('resultado_obtenido',$seguimiento->resultado_obtenido) }}</textarea>

</div>



<div class="mb-3">

<label>
Análisis técnico
</label>

<textarea
name="analisis_tecnico"
class="form-control">{{ old('analisis_tecnico',$seguimiento->analisis_tecnico) }}</textarea>

</div>



<hr>


<h5>Riesgos y alertas</h5>


<div class="mb-3">

<label>Nivel de alerta</label>

<select name="nivel_alerta" class="form-select">

<option value="Baja">
Baja
</option>

<option value="Media">
Media
</option>

<option value="Alta">
Alta
</option>

<option value="Crítica">
Crítica
</option>

</select>

</div>



<div class="mb-3">

<label>
Causa de desviación
</label>

<textarea
name="causa_desviacion"
class="form-control">{{ old('causa_desviacion',$seguimiento->causa_desviacion) }}</textarea>

</div>



<hr>


<h5>Acciones correctivas</h5>


<div class="mb-3">

<label>
Acción propuesta
</label>

<textarea
name="accion_correctiva"
class="form-control">{{ old('accion_correctiva',$seguimiento->accion_correctiva) }}</textarea>

</div>


<div class="mb-3">

<label>
Fecha compromiso
</label>

<input
type="date"
name="fecha_compromiso"
class="form-control"
value="{{ old('fecha_compromiso',$seguimiento->fecha_compromiso) }}">

</div>



<hr>


<h5>Responsable del seguimiento</h5>


<div class="row">

<div class="col-md-4">

<label>Responsable</label>

<input
name="responsable"
class="form-control"
value="{{ old('responsable',$seguimiento->responsable) }}">

</div>


<div class="col-md-4">

<label>Cargo</label>

<input
name="cargo_responsable"
class="form-control"
value="{{ old('cargo_responsable',$seguimiento->cargo_responsable) }}">

</div>


<div class="col-md-4">

<label>Correo</label>

<input
type="email"
name="correo_responsable"
class="form-control"
value="{{ old('correo_responsable',$seguimiento->correo_responsable) }}">

</div>


</div>
            <button class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>

@endsection
