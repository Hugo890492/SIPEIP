@extends('layouts.app')
@section('content')
<h3>Editar obra: {{ $obra->codigo }}</h3>
<div class="card"><div class="card-header">Datos de la obra</div><div class="card-body">
<form method="POST" action="{{ route('obras.update',$obra) }}">@csrf @method('PUT') @include('obras.partials.form')</form>
</div></div>
@endsection
