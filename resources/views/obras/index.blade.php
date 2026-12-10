@extends('layouts.app')
@section('content')
@include('exportaciones.botones', ['modulo'=>'obras'])
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Gestión de Obras de Infraestructura</h3>
        <small class="text-muted">PROC-05 · Registro, ejecución y seguimiento de obras vinculadas a proyectos</small>
    </div>
    @if(auth()->user()->tienePermiso('obras.crear'))
        <a href="{{ route('obras.create') }}" class="btn btn-primary">Nueva Obra</a>
    @endif
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="row g-3 mb-4">
    @foreach(['Obras registradas'=>$total,'Programadas'=>$programadas,'En ejecución'=>$ejecucion,'Finalizadas'=>$finalizadas] as $titulo=>$valor)
    <div class="col-md-3"><div class="card h-100"><div class="card-header">{{ $titulo }}</div><div class="card-body"><h2>{{ $valor }}</h2></div></div></div>
    @endforeach
</div>
<div class="card mb-3">
    <div class="card-header">Filtros de consulta</div>
    <div class="card-body">
        <form method="GET" action="{{ route('obras.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label">Buscar</label><input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Código, nombre, ubicación o proyecto"></div>
            <div class="col-md-3"><label class="form-label">Proyecto</label><select name="proyecto_id" class="form-select"><option value="">Todos</option>@foreach($proyectos as $proyecto)<option value="{{ $proyecto->id }}" @selected((string)request('proyecto_id')===(string)$proyecto->id)>{{ $proyecto->codigo }} — {{ $proyecto->nombre }} · {{ $proyecto->entidad?->nombre }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Estado</label><select name="estado" class="form-select"><option value="">Todos</option>@foreach($estados as $estado)<option value="{{ $estado }}" @selected(request('estado')===$estado)>{{ $estado }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary">Buscar</button><a class="btn btn-secondary" href="{{ route('obras.index') }}">Limpiar</a></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">Listado de obras</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light"><tr><th>Código</th><th>Obra</th><th>Proyecto</th><th>Presupuesto</th><th>Ejecutado</th><th>Avance físico</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
            @forelse($obras as $obra)
                <tr>
                    <td>{{ $obra->codigo }}</td><td><strong>{{ $obra->nombre }}</strong><div class="small text-muted">{{ $obra->ubicacion }}</div></td>
                    <td>{{ $obra->proyecto?->nombre }}<div class="small text-muted">{{ $obra->proyecto?->entidad?->nombre }}</div></td>
                    <td>${{ number_format((float)$obra->presupuesto,2) }}</td><td>${{ number_format((float)$obra->monto_ejecutado,2) }}</td>
                    <td style="min-width:140px"><div class="progress" style="height:18px"><div class="progress-bar" role="progressbar" style="width: {{ $obra->porcentaje_avance }}%" aria-valuenow="{{ $obra->porcentaje_avance }}" aria-valuemin="0" aria-valuemax="100">{{ number_format((float)$obra->porcentaje_avance,1) }}%</div></div></td>
                    <td>{{ $obra->estado }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-secondary btn-sm" href="{{ route('obras.show',$obra) }}">Ver</a>
                        @if(auth()->user()->tienePermiso('obras.editar') && $obra->estado!=='Finalizada')<a class="btn btn-warning btn-sm" href="{{ route('obras.edit',$obra) }}">Editar</a>@endif
                        @if(auth()->user()->tienePermiso('obras.eliminar') && $obra->estado==='Programada')
                        <form method="POST" action="{{ route('obras.destroy',$obra) }}" class="d-inline" onsubmit="return confirm('¿Eliminar esta obra programada?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Eliminar</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">No se encontraron obras registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $obras->links() }}
    </div>
</div>
@endsection
