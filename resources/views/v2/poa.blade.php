@extends('layouts.app')
@section('content')
<h2>Registro de Actividades Operativas (POA)</h2><p>Gestión de actividades, aprobación, ejecución, reprogramación y cierre.</p>
@if($crear)<div class="card mb-3"><div class="card-header">Nueva actividad</div><div class="card-body"><p>Unidad administrativa: {{ auth()->user()->unidad_administrativa }}</p><form method="post" action="{{ route('poa.store') }}">@csrf @include('v2.poa_form',['a'=>null])<button class="btn btn-primary mt-2">Guardar borrador</button></form></div></div>@endif
<div class="card mb-3"><div class="card-header">Filtros de consulta</div><div class="card-body"><form method="GET" action="{{ route('poa.index') }}" class="row g-2 align-items-end">
@include('partials.filtro_select',['campo'=>'estado','etiqueta'=>'Estado','opciones'=>collect(['Borrador','En Revisión','Aprobada','Observada','Rechazada','En Ejecución','Reprogramada','Finalizada','Cerrada'])->mapWithKeys(fn($e)=>[$e=>$e]),'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'entidad_publica_id','etiqueta'=>'Entidad','opciones'=>$filtroEntidades,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'plan_institucional_id','etiqueta'=>'Plan','opciones'=>$filtroPlanes,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'proyecto_id','etiqueta'=>'Proyecto','opciones'=>$filtroProyectos,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'unidad_administrativa','etiqueta'=>'Unidad administrativa','opciones'=>$filtroUA,'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'responsable_id','etiqueta'=>'Responsable','opciones'=>$filtroResponsables,'todos'=>'Todos','clase'=>'col-md-3'])
<div class="col-12"><button class="btn btn-primary" type="submit">Filtrar</button> <a class="btn btn-secondary" href="{{ route('poa.index') }}">Limpiar filtros</a></div></form></div></div>

<div class="table-responsive"><table class="table"><thead><tr><th>Código</th><th>Actividad</th><th>UA</th><th>Responsable</th><th>Fin</th><th>Estado</th><th></th></tr></thead><tbody>@forelse($actividades as $a)<tr><td>{{ $a->codigo }}</td><td>{{ $a->nombre }}</td><td>{{ $a->unidad_administrativa }}</td><td>{{ $a->responsable->name }}</td><td>{{ $a->fecha_fin->format('d/m/Y') }}</td><td>{{ $a->estado }}</td><td><a class="btn btn-secondary" href="{{ route('poa.show',$a) }}">Consultar</a></td></tr>@empty<tr><td colspan="7">No hay actividades disponibles.</td></tr>@endforelse</tbody></table></div>{{ $actividades->links() }}
@endsection
