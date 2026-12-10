<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - SIPeIP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center"
      style="min-height: 100vh; background: linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)), url('{{ asset('img/bg-institucional.jpg') }}') center/cover no-repeat;">
<div class="card shadow-lg border-0" style="width: 400px;">
    <div class="card-body p-4">
        <div class="text-center mb-3">
    <img src="{{ asset('img/logo-gobierno.png') }}" alt="Gobierno del Ecuador" height="70">
</div>
        <h3 class="text-center mb-2">Sistema Integrado de Planificación e Inversión Pública</h3>
        <p class="text-center text-muted mb-4">Acceso al sistema</p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">
                Iniciar sesión
            </button>
        </form>

        <hr>

        <small class="text-muted d-block text-center">
            Sistema Integral de Planificación e Inversión Pública
        </small>
    </div>
</div>

</body>
</html>
