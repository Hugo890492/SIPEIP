@extends('layouts.app')
@section('content')
@include('exportaciones.botones', ['modulo'=>'proyectos', 'registro'=>$proyecto])
<div class="d-flex justify-content-between align-items-center mb-3"><div><h2 class="mb-0">Detalle de Proyecto</h2><small class="text-muted">{{ $proyecto->codigo }}</small></div><div class="d-flex gap-2"><a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Volver</a>@if(auth()->user()->tienePermiso('proyectos.editar'))<a href="{{ route('proyectos.edit',$proyecto) }}" class="btn btn-warning">Editar</a>@endif</div></div>
<div class="card mb-3"><div class="card-header">Información del proyecto</div><div class="card-body"><div class="row g-3">
<div class="col-md-6"><strong>Nombre:</strong><div>{{ $proyecto->nombre }}</div></div>
<div class="col-md-6"><strong>Estado:</strong><div>{{ $proyecto->estado }}</div></div>
<div class="col-md-6"><strong>Entidad pública:</strong><div>{{ $proyecto->entidad->nombre ?? 'Sin entidad' }}</div></div>
<div class="col-md-6"><strong>Plan institucional:</strong><div>{{ $proyecto->plan->nombre ?? 'Sin plan' }}</div></div>
<div class="col-md-6"><strong>Responsable:</strong><div>{{ $proyecto->responsable ?: 'Por definir' }}</div></div>
<div class="col-md-6"><strong>Presupuesto:</strong><div>$ {{ number_format((float)$proyecto->presupuesto, 2, ',', '.') }} USD</div></div>
<div class="col-md-6"><strong>Inicio:</strong><div>{{ $proyecto->fecha_inicio?->format('d/m/Y') ?? 'Por definir' }}</div></div>
<div class="col-md-6"><strong>Finalización:</strong><div>{{ $proyecto->fecha_fin?->format('d/m/Y') ?? 'Por definir' }}</div></div>
<div class="col-12"><strong>Descripción:</strong><div>{{ $proyecto->descripcion ?: 'Sin descripción' }}</div></div>
<div class="col-md-6"><strong>Beneficiarios:</strong><div style="white-space:pre-line">{{ $proyecto->beneficiarios ?: 'Sin definir' }}</div></div>
<div class="col-md-6"><strong>Actividades:</strong><div style="white-space:pre-line">{{ $proyecto->actividades ?: 'Sin definir' }}</div></div>
</div></div></div>
<div class="row g-3"><div class="col-md-6"><div class="card h-100"><div class="card-header">Alineación PND heredada del plan</div><div class="card-body">@forelse($proyecto->plan?->objetivosPnd ?? [] as $o)<p><span class="badge bg-secondary">{{ $o->codigo }}</span> {{ $o->nombre }}</p>@empty<p class="text-muted">El plan aún no tiene objetivos PND asociados.</p>@endforelse</div></div></div><div class="col-md-6"><div class="card h-100"><div class="card-header">Alineación ODS heredada del plan</div><div class="card-body">@forelse($proyecto->plan?->objetivosOds ?? [] as $o)<p><span class="badge bg-success">{{ $o->codigo }}</span> {{ $o->nombre }}</p>@empty<p class="text-muted">El plan aún no tiene objetivos ODS asociados.</p>@endforelse</div></div></div></div>
<div class="card mt-3"><div class="card-header">Objetivos Estratégicos Institucionales (OEI) del proyecto</div><div class="card-body">
@forelse($proyecto->objetivos as $oei)<p>{{ $oei->codigo }} — {{ $oei->nombre }} · PND: {{ $oei->pnd->pluck('codigo')->join(', ') }} · ODS: {{ $oei->ods->pluck('codigo')->join(', ') }}</p>@empty<p>No hay OEI vinculados.</p>@endforelse
@if(auth()->user()->tienePermiso('proyectos.editar'))<form method="post" action="{{ route('proyectos.oei',$proyecto) }}">@csrf
@forelse($oeisDisponibles as $o)<label class="d-block"><input type="checkbox" name="oei[]" value="{{ $o->id }}" @checked($proyecto->objetivos->contains('id',$o->id))> {{ $o->codigo }} — {{ $o->nombre }}</label>@empty<p>Registre primero objetivos estratégicos en el plan.</p>@endforelse
<button class="btn btn-primary mt-2">Guardar vínculos OEI</button></form>@endif</div></div>
@if(auth()->user()->tienePermiso('foda.ver'))<div class="card mt-3"><div class="card-header">RF-06 · Análisis FODA</div><div class="card-body"><p>Diagnóstico estratégico y matriz de alineación del proyecto.</p><a href="{{ route('foda.show',$proyecto) }}" class="btn btn-primary">Abrir Análisis FODA</a></div></div>@endif
@endsection
