@extends('layouts.app')
@section('content')
<h2>Gestión de Objetivos Estratégicos Institucionales (OEI)</h2><p>La alineación PND/ODS se administra en el OEI y se consulta desde las estrategias FODA.</p>
@if(auth()->user()->tienePermiso('objetivos.editar'))
<div class="card mb-3"><div class="card-header">Nuevo objetivo</div><div class="card-body"><form method="post" action="{{ route('objetivos.store') }}">@csrf @include('v2.oei_form',['o'=>null])<button class="btn btn-primary mt-2">Registrar OEI</button></form></div></div>
@endif
<div class="card mb-3"><div class="card-header">Filtros de consulta</div><div class="card-body"><form method="GET" action="{{ route('objetivos.index') }}" class="row g-2 align-items-end">
@include('partials.filtro_select',['campo'=>'plan_institucional_id','etiqueta'=>'Plan institucional','opciones'=>$planes->mapWithKeys(fn($p)=>[$p->id=>$p->nombre.' — '.$p->entidad?->nombre]),'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'activo','etiqueta'=>'Vigencia','opciones'=>[1=>'Activo',0=>'Inactivo'],'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'objetivo_pnd','etiqueta'=>'PND','opciones'=>$pnd->mapWithKeys(fn($p)=>[$p->id=>$p->codigo.' — '.$p->nombre]),'todos'=>'Todos','clase'=>'col-md-3'])
@include('partials.filtro_select',['campo'=>'objetivo_ods','etiqueta'=>'ODS','opciones'=>$ods->mapWithKeys(fn($p)=>[$p->id=>$p->codigo.' — '.$p->nombre]),'todos'=>'Todos','clase'=>'col-md-3'])
<div class="col-12"><button class="btn btn-primary" type="submit">Filtrar</button> <a class="btn btn-secondary" href="{{ route('objetivos.index') }}">Limpiar filtros</a></div></form></div></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Código / objetivo</th><th>Plan</th><th>PND</th><th>ODS</th><th>Vigencia</th></tr></thead><tbody>@forelse($objetivos as $o)<tr><td><strong>{{ $o->codigo }}</strong> {{ $o->nombre }}@if(auth()->user()->tienePermiso('objetivos.editar'))<details><summary>Editar</summary><form method="post" action="{{ route('objetivos.update',$o) }}">@csrf @method('PUT') @include('v2.oei_form',['o'=>$o])<button class="btn btn-primary mt-2">Guardar</button></form></details>@endif</td><td>{{ $o->plan->nombre }}</td><td>{{ $o->pnd->pluck('codigo')->join(', ') }}</td><td>{{ $o->ods->pluck('codigo')->join(', ') }}</td><td>{{ $o->activo?'Activo':'Inactivo' }}</td></tr>@empty<tr><td colspan="5">No existen OEI registrados.</td></tr>@endforelse</tbody></table></div>
@endsection
