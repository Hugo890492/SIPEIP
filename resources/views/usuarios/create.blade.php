@extends('layouts.app')
@section('content')
<h2 class="mb-4">Registrar Usuario</h2>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="card shadow-sm border-0"><div class="card-body">
<form action="{{ route('usuarios.store') }}" method="POST">@csrf
<div class="row g-3">
    <div class="col-md-6"><label for="name" class="form-label">Nombre completo</label><input id="name" name="name" class="form-control" required maxlength="255" value="{{ old('name') }}"></div>
    <div class="col-md-6"><label for="email" class="form-label">Correo electrónico</label><input id="email" type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
    <div class="col-md-6"><label for="password" class="form-label">Contraseña</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" class="form-control" required></div>
    <div class="col-md-6"><label for="password_confirmation" class="form-label">Confirmar contraseña</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="form-control" required></div>
    <div class="col-md-4"><label for="rol_id" class="form-label">Rol</label><select id="rol_id" name="rol_id" class="form-select" required><option value="">Seleccione un rol</option>@foreach($roles as $rol)<option value="{{ $rol->id }}" @selected((string)old('rol_id')===(string)$rol->id)>{{ $rol->nombre }}</option>@endforeach</select></div>
    <div class="col-md-4"><label for="entidad_publica_id" class="form-label">Entidad pública</label><select id="entidad_publica_id" name="entidad_publica_id" class="form-select"><option value="">Sin entidad asignada</option>@foreach($entidades as $entidad)<option value="{{ $entidad->id }}" @selected((string)old('entidad_publica_id')===(string)$entidad->id)>{{ $entidad->nombre }}</option>@endforeach</select></div>
    <div class="col-md-4"><label for="estado_cuenta" class="form-label">Estado de cuenta</label><select id="estado_cuenta" name="estado_cuenta" class="form-select" required>@foreach(['Activo','Inactivo','Bloqueado','Pendiente'] as $estado)<option value="{{ $estado }}" @selected(old('estado_cuenta','Activo')===$estado)>{{ $estado }}</option>@endforeach</select></div>
    <div class="col-md-6"><label for="unidad_administrativa" class="form-label">Unidad administrativa</label><input class="form-control" id="unidad_administrativa" name="unidad_administrativa" list="unidades-usuario" maxlength="180" value="{{ old('unidad_administrativa') }}"><small class="text-muted">Seleccione una UA de la entidad o escriba una nueva. Planificador y aprobador deben compartir el nombre exacto.</small></div>
    <div class="col-md-3"><label for="cargo" class="form-label">Cargo</label><input id="cargo" name="cargo" class="form-control" maxlength="150" value="{{ old('cargo') }}"></div>
    <div class="col-md-3"><label for="telefono" class="form-label">Teléfono</label><input id="telefono" name="telefono" class="form-control" maxlength="30" value="{{ old('telefono') }}"></div>
    <div class="col-12"><label for="observaciones_administrativas" class="form-label">Observaciones</label><textarea id="observaciones_administrativas" name="observaciones_administrativas" class="form-control" maxlength="2000">{{ old('observaciones_administrativas') }}</textarea></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button> <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a></div>
</div>
@include('usuarios.unidades_disponibles')
</form></div></div>
@endsection
