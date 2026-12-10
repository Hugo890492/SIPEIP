@extends('layouts.app')

@section('content')

<h2 class="mb-4">Registrar Indicador</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('indicadores.store') }}" method="POST">
            @csrf
            @include('indicadores.partials.form', ['indicador' => null])
            <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Guardar</button>
        </form>
    </div>
</div>

@endsection
