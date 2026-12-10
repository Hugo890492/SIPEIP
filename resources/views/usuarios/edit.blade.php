@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Editar Usuario</h2>

        <small class="text-muted">
            Administración de identidad, rol, entidad, seguridad y acceso institucional.
        </small>
    </div>

    <div>
        <a
            href="{{ route('usuarios.show', $usuario) }}"
            class="btn btn-secondary">

            Ver expediente
        </a>

        <a
            href="{{ route('usuarios.index') }}"
            class="btn btn-secondary">

            Regresar
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>No se pudo actualizar el usuario.</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header">
        Formulario de administración del usuario
    </div>

    <div class="card-body">

        <form
            method="POST"
            action="{{ route('usuarios.update', $usuario) }}">

            @csrf
            @method('PUT')

            {{-- 1. IDENTIDAD --}}

            <h5 class="mb-3">
                1. Información de identidad
            </h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">
                        Nombre completo
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $usuario->name) }}"
                        maxlength="255"
                        required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">
                        Correo institucional
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $usuario->email) }}"
                        maxlength="255"
                        required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- 2. DATOS INSTITUCIONALES --}}

            <h5 class="mb-3">
                2. Información institucional
            </h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="rol_id" class="form-label">
                        Rol del usuario
                    </label>

                    <select
                        name="rol_id"
                        id="rol_id"
                        class="form-select @error('rol_id') is-invalid @enderror"
                        required>

                        <option value="">
                            Seleccione un rol
                        </option>

                        @foreach($roles as $rol)
                            <option
                                value="{{ $rol->id }}"
                                {{ (string) old('rol_id', $usuario->rol_id) === (string) $rol->id ? 'selected' : '' }}>

                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>

                    @error('rol_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="entidad_publica_id" class="form-label">
                        Entidad pública
                    </label>

                    <select
                        name="entidad_publica_id"
                        id="entidad_publica_id"
                        class="form-select @error('entidad_publica_id') is-invalid @enderror">

                        <option value="">
                            Sin entidad asignada
                        </option>

                        @foreach($entidades as $entidad)
                            <option
                                value="{{ $entidad->id }}"
                                {{ (string) old('entidad_publica_id', $usuario->entidad_publica_id) === (string) $entidad->id ? 'selected' : '' }}>

                                {{ $entidad->nombre }}
                            </option>
                        @endforeach
                    </select>

                    @error('entidad_publica_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="cargo" class="form-label">
                        Cargo institucional
                    </label>

                    <input
                        type="text"
                        name="cargo"
                        id="cargo"
                        class="form-control @error('cargo') is-invalid @enderror"
                        value="{{ old('cargo', $usuario->cargo) }}"
                        maxlength="150">

                    @error('cargo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="unidad_administrativa" class="form-label">
                        Unidad administrativa
                    </label>

                    <input
                        type="text"
                        name="unidad_administrativa"
                        id="unidad_administrativa"
                        list="unidades-usuario"
                        class="form-control @error('unidad_administrativa') is-invalid @enderror"
                        value="{{ old('unidad_administrativa', $usuario->unidad_administrativa) }}"
                        maxlength="180">

                    @error('unidad_administrativa')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="telefono" class="form-label">
                        Teléfono
                    </label>

                    <input
                        type="text"
                        name="telefono"
                        id="telefono"
                        class="form-control @error('telefono') is-invalid @enderror"
                        value="{{ old('telefono', $usuario->telefono) }}"
                        maxlength="30">

                    @error('telefono')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- 3. SEGURIDAD Y ESTADO --}}

            <h5 class="mb-3">
                3. Seguridad y estado de la cuenta
            </h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="estado_cuenta" class="form-label">
                        Estado de la cuenta
                    </label>

                    <select
                        name="estado_cuenta"
                        id="estado_cuenta"
                        class="form-select @error('estado_cuenta') is-invalid @enderror"
                        required>

                        @foreach([
                            'Activo',
                            'Inactivo',
                            'Bloqueado',
                            'Pendiente'
                        ] as $estado)

                            <option
                                value="{{ $estado }}"
                                {{ old('estado_cuenta', $usuario->estado_cuenta) === $estado ? 'selected' : '' }}>

                                {{ $estado }}
                            </option>
                        @endforeach
                    </select>

                    @error('estado_cuenta')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="intentos_fallidos" class="form-label">
                        Intentos fallidos
                    </label>

                    <input
                        type="number"
                        name="intentos_fallidos"
                        id="intentos_fallidos"
                        class="form-control @error('intentos_fallidos') is-invalid @enderror"
                        value="{{ old('intentos_fallidos', $usuario->intentos_fallidos) }}"
                        min="0"
                        max="20">

                    @error('intentos_fallidos')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="bloqueado_hasta" class="form-label">
                        Bloqueado hasta
                    </label>

                    <input
                        type="datetime-local"
                        name="bloqueado_hasta"
                        id="bloqueado_hasta"
                        class="form-control @error('bloqueado_hasta') is-invalid @enderror"
                        value="{{ old(
                            'bloqueado_hasta',
                            $usuario->bloqueado_hasta
                                ? $usuario->bloqueado_hasta->format('Y-m-d\TH:i')
                                : ''
                        ) }}">

                    @error('bloqueado_hasta')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-3">
                <input
                    type="checkbox"
                    name="debe_cambiar_password"
                    id="debe_cambiar_password"
                    value="1"
                    class="form-check-input"
                    {{ old(
                        'debe_cambiar_password',
                        $usuario->debe_cambiar_password
                    ) ? 'checked' : '' }}>

                <label
                    for="debe_cambiar_password"
                    class="form-check-label">

                    Obligar al usuario a cambiar la contraseña en el próximo acceso
                </label>
            </div>

            <hr>

            {{-- 4. CAMBIO DE CONTRASEÑA --}}

            <h5 class="mb-3">
                4. Cambio de contraseña
            </h5>

            <div class="alert alert-secondary">
                Deje los campos vacíos para conservar la contraseña actual.
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">
                        Nueva contraseña
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        minlength="8">

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirmar contraseña
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        minlength="8">
                </div>
            </div>

            <hr>

            {{-- 5. INFORMACIÓN DE AUDITORÍA --}}

            <h5 class="mb-3">
                5. Información de acceso
            </h5>

            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="25%">
                            Último acceso
                        </th>

                        <td>
                            {{ $usuario->ultimo_acceso?->format('d/m/Y H:i:s') ?? 'Sin acceso registrado' }}
                        </td>

                        <th width="20%">
                            Última IP
                        </th>

                        <td>
                            {{ $usuario->ultima_ip ?? 'No registrada' }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Fecha de creación
                        </th>

                        <td>
                            {{ $usuario->created_at?->format('d/m/Y H:i:s') }}
                        </td>

                        <th>
                            Última actualización
                        </th>

                        <td>
                            {{ $usuario->updated_at?->format('d/m/Y H:i:s') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <hr>

            {{-- 6. OBSERVACIONES --}}

            <h5 class="mb-3">
                6. Observaciones administrativas
            </h5>

            <div class="mb-3">
                <textarea
                    name="observaciones_administrativas"
                    id="observaciones_administrativas"
                    rows="5"
                    class="form-control @error('observaciones_administrativas') is-invalid @enderror"
                    maxlength="2000"
                    placeholder="Registre observaciones relacionadas con el acceso, cambios de rol, bloqueos o novedades administrativas.">{{ old(
                        'observaciones_administrativas',
                        $usuario->observaciones_administrativas
                    ) }}</textarea>

                @error('observaciones_administrativas')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a
                    href="{{ route('usuarios.index') }}"
                    class="btn btn-secondary">

                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn btn-primary">

                    Actualizar Usuario
                </button>
            </div>
        @include('usuarios.unidades_disponibles')
    </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const estado = document.getElementById('estado_cuenta');
    const bloqueo = document.getElementById('bloqueado_hasta');

    function actualizarBloqueo() {
        if (!estado || !bloqueo) {
            return;
        }

        const bloqueado = estado.value === 'Bloqueado';

        bloqueo.disabled = !bloqueado;

        if (!bloqueado) {
            bloqueo.value = '';
        }
    }

    estado?.addEventListener('change', actualizarBloqueo);

    actualizarBloqueo();
});
</script>

@endsection
