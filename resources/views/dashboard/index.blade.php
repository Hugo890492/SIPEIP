@extends('layouts.app')
@section('content')
<h2>Dashboard Ejecutivo SIPeIP_v2</h2><p>{{ auth()->user()->name }} · {{ auth()->user()->rol?->nombre }} · {{ auth()->user()->entidad?->nombre??'Ámbito administrativo' }}</p>
<div class="row g-3 mb-4">@foreach($cards as $label=>$numero)<div class="col-md-3 col-6"><div class="card h-100"><div class="card-header">{{ $label }}</div><div class="card-body"><h3>{{ $numero }}</h3></div></div></div>@endforeach</div>
<div class="row g-3"><div class="col-md-6"><div class="card"><div class="card-header">Últimos proyectos</div><div class="card-body">@forelse($proyectos as $p)<p><a href="{{ route('proyectos.show',$p) }}">{{ $p->codigo }} — {{ $p->nombre }}</a> · {{ $p->estado }}</p>@empty<p>Sin proyectos visibles.</p>@endforelse</div></div></div><div class="col-md-6"><div class="card"><div class="card-header">Últimas actividades POA</div><div class="card-body">@forelse($actividades as $a)<p><a href="{{ route('poa.show',$a) }}">{{ $a->codigo }} — {{ $a->nombre }}</a> · {{ $a->estado }}</p>@empty<p>Sin actividades visibles.</p>@endforelse</div></div></div></div>
@endsection
