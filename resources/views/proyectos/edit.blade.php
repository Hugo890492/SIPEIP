@extends('layouts.app')
@section('content')
<h2>Editar Proyecto de Inversión Pública</h2>
<p class="text-muted">{{ $proyecto->codigo }} · Modificación autorizada</p>
<div class="card"><div class="card-header">Actualizar proyecto</div><div class="card-body">
<form action="{{ route('proyectos.update', $proyecto) }}" method="POST">@csrf @method('PUT')
@include('proyectos.partials.form')
</form>
</div></div>
@endsection
