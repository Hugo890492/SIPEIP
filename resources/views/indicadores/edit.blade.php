@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Indicador</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('indicadores.update', $indicador) }}" method="POST">
            @csrf
            @method('PUT')
            @include('indicadores.partials.form', ['indicador' => $indicador])
            <a href="{{ route('indicadores.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>

@endsection
