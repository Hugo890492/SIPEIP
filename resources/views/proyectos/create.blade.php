@extends('layouts.app')
@section('content')
<h2>Nuevo Proyecto de Inversión Pública</h2>
<p class="text-muted">PROC-03-1 · Formulación de proyectos</p>
<div class="card"><div class="card-header">Información general del proyecto</div><div class="card-body">
<form action="{{ route('proyectos.store') }}" method="POST">@csrf
@include('proyectos.partials.form')
</form>
</div></div>
@endsection
