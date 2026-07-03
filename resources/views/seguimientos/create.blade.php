@extends('layouts.app')

@section('content')

<h2 class="mb-4">Registrar Seguimiento</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('seguimientos.store') }}" method="POST">
            @csrf
            @include('seguimientos.partials.form', ['seguimiento' => null])
            <a href="{{ route('seguimientos.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Guardar</button>
        </form>
    </div>
</div>

@endsection
