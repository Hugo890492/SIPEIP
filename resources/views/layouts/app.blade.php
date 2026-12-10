<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SIPeIP_v2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #bfc3c7;
            font-family: Tahoma, Verdana, Arial, sans-serif;
            font-size: 14px;
            color: #222;
        }

        .top-bar {
            background: #2f3b46;
            border-bottom: 3px solid #7d858c;
            color: #f1f1f1;
            padding: 8px 16px;
        }

        .system-title {
            font-size: 18px;
            font-weight: bold;
            color: #f1f1f1;
            text-decoration: none;
        }

        .system-subtitle {
            font-size: 12px;
            color: #d6d6d6;
        }

        .sidebar {
            background: #d6d8da;
            border-right: 2px solid #8b8f94;
            min-height: 100vh;
            padding: 12px;
        }

        .sidebar h6 {
            color: #333;
            font-weight: bold;
            border-bottom: 1px solid #999;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .menu-btn {
            display: block;
            width: 100%;
            text-align: left;
            background: #c8cacc;
            color: #111;
            border: 2px solid;
            border-color: #ffffff #777777 #777777 #ffffff;
            padding: 6px 10px;
            margin-bottom: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .menu-btn:hover {
            background: #b8bbbe;
            color: #000;
        }

        .content-area {
            background: #ececec;
            min-height: 100vh;
            padding: 20px;
            border-left: 1px solid #fff;
        }

        .card {
            background: #e2e2e2;
            border: 2px solid;
            border-color: #ffffff #777777 #777777 #ffffff;
            border-radius: 0;
            box-shadow: none !important;
        }

        .card-header {
            background: #3f4d5a !important;
            color: #fff;
            border-radius: 0 !important;
            font-weight: bold;
            padding: 7px 10px;
        }

        .btn {
            border-radius: 0;
            font-size: 13px;
            border: 2px solid;
            border-color: #ffffff #777777 #777777 #ffffff;
        }

        .btn-primary {
            background: #3f5f7f;
            border-color: #ffffff #35495c #35495c #ffffff;
        }

        .btn-warning {
            background: #b7a36a;
            color: #111;
        }

        .btn-danger {
            background: #8f4a4a;
        }

        .btn-success {
            background: #4f7654;
        }

        .btn-secondary {
            background: #8b8f94;
        }

        .table {
            background: #f4f4f4;
            border: 1px solid #999;
        }

        .table-light th {
            background: #d1d3d5 !important;
            color: #111;
            border-bottom: 2px solid #777;
        }

        .form-control,
        .form-select {
            border-radius: 0;
            border: 2px solid;
            border-color: #777 #fff #fff #777;
            background-color: #f8f8f8;
            color: #212529;
            font-size: 13px;
        }

        select.form-control, select.form-select:not([multiple]):not([size]) {
            appearance: auto;
            background-image: none;
            padding-right: .75rem;
        }
        select option { color: #212529; background-color: #fff; }
        select:focus { outline: 2px solid #315e87; outline-offset: 2px; }
        select[multiple] { min-height: 6rem; }
        .alert {
            border-radius: 0;
            border: 2px solid #777;
        }

        footer {
            background: #d6d8da;
            border-top: 2px solid #8b8f94;
        }
                .pagination svg {
            width: 16px !important;
            height: 16px !important;
        }

        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            padding: 4px 8px;
            font-size: 13px;
            border-radius: 0 !important;
        }
    </style>
</head>

<body>

<nav class="top-bar d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <img src="{{ asset('img/logo-gobierno.png') }}" alt="Gobierno del Ecuador" height="42">

        <div>
            <a href="{{ route('dashboard') }}" class="system-title">SIPeIP_v2</a>
            <div class="system-subtitle">Sistema Integral de Planificación e Inversión Pública</div>
        </div>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="mb-0">
        @csrf
        <button class="btn btn-secondary btn-sm">Cerrar sesión</button>
    </form>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar">
            <h6>Menú principal</h6>


@if(auth()->user()->tienePermiso('dashboard.ver'))
    <a href="{{ route('dashboard') }}" class="menu-btn">Dashboard</a>
@endif

@if(\App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('usuarios.ver'))
    <a href="{{ route('usuarios.index') }}" class="menu-btn">Usuarios</a>
@endif

@if(
    \App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('roles.ver')
    && Route::has('roles.index')
)
    <a href="{{ route('roles.index') }}" class="menu-btn">
        Roles
    </a>
@endif

@if(\App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('entidades.ver'))
    <a href="{{ route('entidades.index') }}" class="menu-btn">Entidades Públicas</a>
@endif

@if(\App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('planes.ver'))
    <a href="{{ route('planes.index') }}" class="menu-btn">Planes Institucionales</a>
@endif


@foreach(['objetivos'=>['objetivos.ver','Objetivos Estratégicos'],'proyectos'=>['proyectos.ver','Proyectos de Inversión'],'pai'=>['pai.ver','Plan Anual de Inversiones'],'obras'=>['obras.ver','Obras de Infraestructura'],'poa'=>['poa.ver','Actividades Operativas (POA)'],'notificaciones'=>['notificaciones.ver','Notificaciones POA']] as $modulo=>$item)
@if(auth()->user()->tienePermiso($item[0]))<a href="{{ route($modulo.'.index') }}" class="menu-btn">{{ $item[1] }}</a>@endif
@endforeach
@if(auth()->user()->tienePermiso('notificaciones.historial'))<a href="{{ route('notificaciones.historial') }}" class="menu-btn">Historial de notificaciones</a>@endif

@if(\App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('indicadores.ver'))
    <a href="{{ route('indicadores.index') }}" class="menu-btn">Indicadores</a>
@endif

@if(\App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('seguimientos.ver'))
    <a href="{{ route('seguimientos.index') }}" class="menu-btn">Seguimiento</a>
@endif

@if(auth()->user()->tienePermiso('auditoria.ver'))
    <a href="{{ route('auditoria.index') }}" class="menu-btn">Auditoría</a>
@endif

@if(\App\Services\AccesoV2::global(auth()->user()) && auth()->user()->tienePermiso('reportes.ver'))
    <a href="{{ route('reportes.index') }}" class="menu-btn">Reportes</a>
@endif
        </aside>

        <main class="col-md-10 content-area">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><strong>Revise la información:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
        </main>
    </div>
</div>

<footer class="text-center py-2">
    <small>SIPeIP_v2 - Proyecto Laravel MVC</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Native dropdowns remain operable without a third-party library.
// When a server-side list is empty, explain why rather than showing a blank control.
document.querySelectorAll('select').forEach(select => {
    if (select.matches('[data-poa-plan], [data-poa-proyecto]') || (select.name==='plan_institucional_id' && select.form?.querySelector('#entidad_publica_id'))) return;
    if (select.options.length === 0 || !Array.from(select.options).some(o => o.value !== '' && !o.disabled)) {
        if (Array.from(select.options).some(o => o.disabled && /No hay|Sin opciones/i.test(o.textContent))) return;
        const aviso = new Option('No hay opciones disponibles', '', select.options.length === 0, select.options.length === 0);
        aviso.disabled = true; select.add(aviso);
    }
});
</script>
</body>
</html>
