@extends('layouts.app')
@section('content')
@include('exportaciones.botones', ['modulo'=>'proyectos'])
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Gestión de Proyectos de Inversión Pública</h2>
        <small class="text-muted">Proyectos vinculados a planes institucionales, entidades públicas y alineación PND / ODS.</small>
    </div>
    @if(auth()->user()->tienePermiso('proyectos.crear'))
        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">Nuevo Proyecto</a>
    @endif
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())
<div class="alert alert-danger"><strong>Revisa los datos:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="row mb-4">
    @foreach([
        ['Proyectos', $totalProyectos, 'Total registrados'],
        ['En formulación', $enFormulacion, 'En preparación'],
        ['En revisión', $enRevision, 'Postulados para revisión'],
        ['En ejecución', $enEjecucion, 'En desarrollo'],
    ] as $tarjeta)
        <div class="col-md-3 mb-3"><div class="card h-100"><div class="card-header">{{ $tarjeta[0] }}</div><div class="card-body"><h3>{{ $tarjeta[1] }}</h3><small class="text-muted">{{ $tarjeta[2] }}</small></div></div></div>
    @endforeach
</div>
<div class="card mb-3">
    <div class="card-header">Filtros de consulta</div>
    <div class="card-body">
        <form method="GET" action="{{ route('proyectos.index') }}">
            <div class="row g-2">
                <div class="col-md-4"><label class="form-label" for="buscar">Buscar</label><input class="form-control" id="buscar" name="buscar" value="{{ request('buscar') }}" placeholder="Código, proyecto, plan, entidad o responsable"></div>
                <div class="col-md-2"><label class="form-label" for="estado">Estado</label><select class="form-select" name="estado" id="estado"><option value="">Todos</option>@foreach($estados as $e)<option value="{{ $e }}" @selected(request('estado')===$e)>{{ $e }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label" for="entidad_publica_id">Entidad pública</label><select class="form-select" name="entidad_publica_id" id="entidad_publica_id"><option value="">Todas</option>@foreach($entidades as $e)<option value="{{ $e->id }}" @selected((string)request('entidad_publica_id')===(string)$e->id)>{{ $e->nombre }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label" for="objetivo_pnd">Objetivo PND</label><select class="form-select" name="objetivo_pnd" id="objetivo_pnd"><option value="">Todos</option>@foreach($objetivosPnd as $o)<option value="{{ $o->id }}" @selected((string)request('objetivo_pnd')===(string)$o->id)>{{ $o->codigo }} — {{ $o->nombre }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label" for="objetivo_ods">Objetivo ODS</label><select class="form-select" name="objetivo_ods" id="objetivo_ods"><option value="">Todos</option>@foreach($objetivosOds as $o)<option value="{{ $o->id }}" @selected((string)request('objetivo_ods')===(string)$o->id)>{{ $o->codigo }} — {{ $o->nombre }}</option>@endforeach</select></div>
@include('partials.filtro_select',['campo'=>'plan_institucional_id','etiqueta'=>'Plan institucional','opciones'=>$planes->mapWithKeys(fn($p)=>[$p->id=>$p->nombre.' — '.$p->entidad->nombre]),'todos'=>'Todos','clase'=>'col-md-3'])
                <div class="col-12 mt-3"><button class="btn btn-dark" type="submit">Buscar</button><a class="btn btn-secondary" href="{{ route('proyectos.index') }}">Limpiar filtros</a></div>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">Listado de proyectos de inversión pública</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Código</th><th>Proyecto</th><th>Entidad y plan</th><th>Alineación PND</th><th>ODS</th><th>Presupuesto</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                @forelse($proyectos as $proyecto)
                <tr>
                    <td><strong>{{ $proyecto->codigo }}</strong></td>
                    <td><strong>{{ $proyecto->nombre }}</strong><br><small class="text-muted">Responsable: {{ $proyecto->responsable ?: 'Por definir' }}</small></td>
                    <td><strong>{{ $proyecto->entidad->nombre ?? 'Sin entidad' }}</strong><br><small>{{ $proyecto->plan->nombre ?? 'Sin plan' }}</small></td>
                    <td>@forelse($proyecto->plan?->objetivosPnd ?? [] as $o)<span class="badge bg-secondary me-1">{{ $o->codigo }}</span>@empty<span class="text-muted">—</span>@endforelse</td>
                    <td>@forelse($proyecto->plan?->objetivosOds ?? [] as $o)<span class="badge bg-success me-1">{{ $o->codigo }}</span>@empty<span class="text-muted">—</span>@endforelse</td>
                    <td class="text-nowrap">$ {{ number_format((float)$proyecto->presupuesto, 2, ',', '.') }}</td>
                    <td><span class="badge {{ $proyecto->estado === 'Finalizado' ? 'bg-success' : ($proyecto->estado === 'En ejecución' ? 'bg-primary' : ($proyecto->estado === 'En revisión' ? 'bg-warning text-dark' : 'bg-secondary')) }}">{{ $proyecto->estado }}</span></td>
                    <td><div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-secondary btn-sm">Ver</a>
                        @if(auth()->user()->tienePermiso('proyectos.editar'))<a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-warning btn-sm">Editar</a>@endif
                        @if(auth()->user()->tienePermiso('proyectos.eliminar') && !in_array($proyecto->estado, ['Aprobado','En ejecución','Finalizado'],true))
                            <form action="{{ route('proyectos.destroy',$proyecto) }}" method="POST" onsubmit="return confirm('¿Eliminar proyecto?');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Eliminar</button></form>
                        @endif
                    </div></td>
                </tr>
                @empty<tr><td colspan="8" class="text-center text-muted py-4">No se encontraron proyectos de inversión.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $proyectos->links() }}</div>
    </div>
</div>
@endsection
