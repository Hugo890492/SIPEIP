@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Usuario</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $usuario->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}">
            </div>

            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Actualizar</button>
        </form>

    </div>
</div>

@endsection
