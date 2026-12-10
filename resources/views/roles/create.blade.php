@extends('layouts.app')

@section('content')

<h2 class="mb-4">Registrar Rol</h2>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('roles.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre del rol</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
                @error('nombre')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>

<div class="mb-3"><label class="form-label">Permisos</label><div class="row">@foreach(\App\Services\PermisosV2::todos() as $permiso)<div class="col-md-4"><label><input type="checkbox" name="permisos[]" value="{{ $permiso }}" @checked(in_array($permiso,old('permisos',$rol->permisos??[]),true))> {{ $permiso }}</label></div>@endforeach</div></div>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Guardar</button>
        </form>

    </div>
</div>

@endsection
