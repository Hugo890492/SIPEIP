@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Seguimiento</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('seguimientos.update', $seguimiento) }}" method="POST">
            @csrf
            @method('PUT')
            @include('seguimientos.partials.form', ['seguimiento' => $seguimiento])
            <a href="{{ route('seguimientos.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>

@endsection
