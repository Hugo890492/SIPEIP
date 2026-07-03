<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SIPeIP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <a href="{{ route('dashboard') }}" class="navbar-brand fw-bold">SIPeIP</a>
    <span class="text-white">Sistema Integral de Planificación e Inversión Pública</span>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 bg-dark min-vh-100 p-3">
            <h6 class="text-white mb-4">Menú principal</h6>

            <a href="{{ route('dashboard') }}" class="btn btn-dark w-100 text-start mb-2">Dashboard</a>
            <a href="{{ route('usuarios.index') }}" class="btn btn-dark w-100 text-start mb-2">Usuarios</a>
            <a href="{{ route('roles.index') }}" class="btn btn-dark w-100 text-start mb-2">Roles</a>
            <a href="{{ route('entidades.index') }}" class="btn btn-dark w-100 text-start mb-2">Entidades Públicas</a>
            <a href="{{ route('planes.index') }}" class="btn btn-dark w-100 text-start mb-2">Planes Institucionales</a>
            <a href="{{ route('indicadores.index') }}" class="btn btn-dark w-100 text-start mb-2">Indicadores</a>
            <a href="{{ route('seguimientos.index') }}" class="btn btn-dark w-100 text-start mb-2">Seguimiento</a>
            <a href="{{ route('auditoria.index') }}" class="btn btn-dark w-100 text-start mb-2">Auditoría</a>
            <a href="{{ route('reportes.index') }}" class="btn btn-dark w-100 text-start mb-2">Reportes</a>
        </aside>

        <main class="col-md-10 p-4">
            @yield('content')
        </main>
    </div>
</div>

<footer class="text-center py-3 bg-white border-top">
    <small>SIPeIP - Proyecto Laravel MVC</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
