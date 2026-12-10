@extends('layouts.app')
@section('content')
@include('exportaciones.botones', ['modulo'=>'obras', 'registro'=>$obra])
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Detalle de obra: {{ $obra->codigo }}</h3><a class="btn btn-secondary" href="{{ route('obras.index') }}">Volver</a></div>
<div class="card"><div class="card-header">{{ $obra->nombre }}</div><div class="card-body">
    <dl class="row">
        <dt class="col-sm-3">Proyecto de inversión</dt><dd class="col-sm-9">{{ $obra->proyecto?->nombre }}</dd>
        <dt class="col-sm-3">Entidad pública</dt><dd class="col-sm-9">{{ $obra->proyecto?->entidad?->nombre }}</dd>
        <dt class="col-sm-3">Ubicación</dt><dd class="col-sm-9">{{ $obra->ubicacion ?: 'No especificada' }}</dd>
        <dt class="col-sm-3">Descripción</dt><dd class="col-sm-9">{{ $obra->descripcion ?: 'No especificada' }}</dd>
        <dt class="col-sm-3">Presupuesto</dt><dd class="col-sm-9">${{ number_format((float)$obra->presupuesto,2) }}</dd>
        <dt class="col-sm-3">Monto ejecutado</dt><dd class="col-sm-9">${{ number_format((float)$obra->monto_ejecutado,2) }}</dd>
        <dt class="col-sm-3">Avance físico</dt><dd class="col-sm-9">{{ number_format((float)$obra->porcentaje_avance,2) }}%</dd>
        <dt class="col-sm-3">Fecha de inicio</dt><dd class="col-sm-9">{{ $obra->fecha_inicio?->format('d/m/Y') ?: 'No definida' }}</dd>
        <dt class="col-sm-3">Fecha de fin</dt><dd class="col-sm-9">{{ $obra->fecha_fin?->format('d/m/Y') ?: 'No definida' }}</dd>
        <dt class="col-sm-3">Estado</dt><dd class="col-sm-9">{{ $obra->estado }}</dd>
        <dt class="col-sm-3">Observaciones</dt><dd class="col-sm-9">{{ $obra->observaciones ?: 'Sin observaciones' }}</dd>
    </dl>
    @if(auth()->user()->tienePermiso('obras.editar') && $obra->estado !== 'Finalizada')<a class="btn btn-warning" href="{{ route('obras.edit',$obra) }}">Editar obra</a>@endif
</div></div>
@endsection
