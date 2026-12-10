@extends('layouts.app')
@section('content')
<h3>Nueva obra de infraestructura</h3>
<div class="card"><div class="card-header">Datos de la obra</div><div class="card-body">
<form method="POST" action="{{ route('obras.store') }}">@csrf @include('obras.partials.form')</form>
</div></div>
@endsection
