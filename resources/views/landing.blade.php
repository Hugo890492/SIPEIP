<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal informativo del Sistema Integral de Planificación e Inversión Pública: planificación, proyectos, POA, FODA y seguimiento.">
    <title>Portal informativo | SIPeIP</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
    <a class="skip" href="#contenido">Saltar al contenido</a>
    <div class="institution"><div class="wrap institution-inner"><span>ECUADOR <span class="separator">/</span> Planificación e inversión pública</span><span>Portal informativo · Prototipo académico</span></div></div>
    <header class="header">
        <div class="wrap header-inner">
            <a href="{{ route('landing') }}" class="brand" aria-label="SIPeIP, inicio">
                <svg class="brand-mark" viewBox="0 0 48 48" fill="none" aria-hidden="true" focusable="false"><rect width="48" height="48" rx="12" fill="#14365b"/><path d="M11 33V25H17V33M21 33V19H27V33M31 33V12H37V33" fill="#fff"/><path d="M10 19L20 14L27 16L36 7" stroke="#f9ca45" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span><strong>SIPeIP<span class="brand-dot">.</span></strong><small>Sistema Integral de Planificación e Inversión Pública</small></span>
            </a>
            <nav aria-label="Navegación principal" class="nav">
                <a href="#inicio">Inicio</a><a href="#noticias">Noticias</a><a href="#servicios">Servicios</a><a href="#informacion">Información</a>
            </nav>
            @auth
                <a href="{{ route('dashboard') }}" class="button primary header-login">Ir al SIPeIP <span aria-hidden="true">↗</span></a>
            @else
                <a href="{{ route('login') }}" class="button primary header-login">Ingresar al SIPeIP <span aria-hidden="true">↗</span></a>
            @endauth
        </div>
    </header>
    <main id="contenido">
        <section class="hero" id="inicio" aria-labelledby="hero-title">
            <div class="hero-photo" style="background-image: url('{{ asset('img/bg-institucional.jpg') }}');" aria-hidden="true"></div>
            <div class="wrap hero-inner">
                <p class="eyebrow light"><span></span> PLANIFICACIÓN CON PROPÓSITO</p>
                <h1 id="hero-title">Planificar hoy.<br>Construir el futuro.</h1>
                <p class="hero-copy">Conoce las herramientas que integran la planificación institucional, la inversión pública y el seguimiento de resultados en un solo sistema.</p>
                <div class="hero-actions"><a href="#servicios" class="button yellow">Conoce el sistema <span aria-hidden="true">↓</span></a><a href="#noticias" class="button outline">Ver novedades</a></div>
            </div>
            <div class="hero-foot"><div class="wrap hero-foot-inner"><span class="hero-caption">Planificación estratégica <b>·</b> Gestión de recursos <b>·</b> Seguimiento institucional</span><span>ECUADOR</span></div></div>
        </section>
        <section class="section wrap" id="noticias" aria-labelledby="news-title">
            <div class="section-head"><div><p class="eyebrow">ACTUALIDAD DEL SISTEMA</p><h2 id="news-title">Noticias y novedades</h2></div><p class="section-note">Conoce las funcionalidades y novedades del SIPeIP.<br>Publicaciones de ejemplo para la demostración.</p></div>
            <div class="news-grid">
                <article class="news-card">
                    <div class="news-art art-foda" aria-hidden="true"><span class="art-label">ESTRATEGIA</span><div class="foda-art"><span>F</span><span>O</span><span>D</span><span>A</span></div><span class="art-number">01 / 03</span></div>
                    <div class="news-body"><p class="category">Planificación estratégica</p><h3>Análisis FODA de proyectos</h3><p>Descubre cómo se relacionan los factores internos y externos con los objetivos institucionales.</p><details><summary>Leer más <span aria-hidden="true">→</span></summary><p>El módulo permite construir estrategias FO, DO, FA y DA, evaluar MEFI y MEFE y consultar la alineación con OEI, PND y ODS.</p></details></div>
                </article>
                <article class="news-card">
                    <div class="news-art art-poa" aria-hidden="true"><span class="art-label">GESTIÓN OPERATIVA</span><svg viewBox="0 0 160 100" fill="none"><rect x="29" y="8" width="102" height="84" rx="9" fill="#fff" fill-opacity=".15" stroke="#fff" stroke-width="2"/><path d="M29 29H131M53 3V16M107 3V16" stroke="#fff" stroke-width="3" stroke-linecap="round"/><path d="M48 45L53 50L63 40M48 64L53 69L63 59M48 82L53 87L63 77" stroke="#f9d366" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M74 45H112M74 64H112M74 82H99" stroke="#fff" stroke-width="3" stroke-linecap="round"/></svg><span class="art-number">02 / 03</span></div>
                    <div class="news-body"><p class="category">Actividades operativas</p><h3>Organiza el POA y sus actividades</h3><p>Conoce el flujo de registro, revisión, aprobación, ejecución y cierre de las actividades programadas.</p><details><summary>Leer más <span aria-hidden="true">→</span></summary><p>Los responsables pueden consultar el estado de sus actividades y gestionar reprogramaciones según los permisos del sistema.</p></details></div>
                </article>
                <article class="news-card">
                    <div class="news-art art-alert" aria-hidden="true"><span class="art-label">COMUNICACIÓN</span><svg viewBox="0 0 160 100" fill="none"><rect x="15" y="29" width="101" height="58" rx="8" fill="#fff" fill-opacity=".12" stroke="#fff" stroke-width="2"/><path d="M17 33L65 65L114 33" stroke="#fff" stroke-width="3" stroke-linejoin="round"/><path d="M111 13C97 13 90 24 90 35V46L83 57H139L132 46V35C132 24 125 13 111 13Z" fill="#f9d366" stroke="#203750" stroke-width="2"/><path d="M104 63Q111 72 118 63" stroke="#f9d366" stroke-width="4" stroke-linecap="round"/></svg><span class="art-number">03 / 03</span></div>
                    <div class="news-body"><p class="category">Notificaciones POA</p><h3>Alertas para actuar a tiempo</h3><p>Consulta información sobre avisos de revisión, decisiones y vencimientos de actividades.</p><details><summary>Leer más <span aria-hidden="true">→</span></summary><p>Las notificaciones internas y el correo institucional, cuando esté configurado, ayudan a los responsables a conocer eventos relevantes del POA.</p></details></div>
                </article>
            </div>
        </section>
        <section class="services-section" id="servicios" aria-labelledby="services-title">
            <div class="wrap section"><div class="section-head"><div><p class="eyebrow">CAPACIDADES DEL SIPeIP</p><h2 id="services-title">Herramientas para la gestión pública</h2></div><p class="section-note">Información sobre los módulos disponibles<br>para usuarios institucionales autorizados.</p></div>
                <div class="service-grid">
                    <article class="service"><span class="service-icon" aria-hidden="true">01</span><h3>Planificación institucional</h3><p>Planes, OEI, metas y alineación PND/ODS.</p></article>
                    <article class="service"><span class="service-icon" aria-hidden="true">02</span><h3>Proyectos y PAI</h3><p>Proyectos de inversión y programación anual.</p></article>
                    <article class="service"><span class="service-icon" aria-hidden="true">03</span><h3>Seguimiento y obras</h3><p>Indicadores, avances y seguimiento físico-financiero.</p></article>
                    <article class="service"><span class="service-icon" aria-hidden="true">04</span><h3>Evaluación FODA</h3><p>Factores, estrategias y matrices MEFI/MEFE.</p></article>
                    <article class="service"><span class="service-icon" aria-hidden="true">05</span><h3>Gestión del POA</h3><p>Actividades operativas, decisiones y ejecución.</p></article>
                    <article class="service"><span class="service-icon" aria-hidden="true">06</span><h3>Notificaciones y auditoría</h3><p>Avisos de eventos y trazabilidad según permisos.</p></article>
                </div>
            </div>
        </section>
        <section class="wrap section info-grid" id="informacion" aria-labelledby="info-title">
            <div><p class="eyebrow">ACERCA DEL SISTEMA</p><h2 id="info-title">Una visión integral de la planificación</h2><p class="info-copy">El SIPeIP propone conectar los objetivos institucionales con las actividades, proyectos y resultados de la inversión pública. El portal presenta información general; los datos y operaciones institucionales se mantienen dentro del área autenticada.</p><a class="text-link" href="#servicios">Explorar capacidades <span aria-hidden="true">→</span></a></div>
            <div class="access-panel"><p class="eyebrow light">ACCESO INSTITUCIONAL</p><h3>¿Tienes una cuenta?</h3><p>Ingresa con tu correo y contraseña para acceder a las funciones habilitadas para tu perfil.</p>@auth<a class="button yellow" href="{{ route('dashboard') }}">Abrir mi dashboard <span aria-hidden="true">↗</span></a>@else<a class="button yellow" href="{{ route('login') }}">Ingresar al SIPeIP <span aria-hidden="true">↗</span></a>@endauth</div>
        </section>
    </main>
    <footer class="footer"><div class="wrap footer-inner"><div><strong>SIPeIP</strong><p>Sistema Integral de Planificación e Inversión Pública</p><small>Prototipo académico · Contenido informativo de demostración.</small></div><nav aria-label="Navegación del pie de página"><a href="#inicio">Inicio</a><a href="#noticias">Noticias</a><a href="#servicios">Servicios</a><a href="#informacion">Información</a></nav></div><div class="wrap footer-bottom"><span>© {{ date('Y') }} SIPeIP · Proyecto académico</span><a href="#inicio">Volver arriba ↑</a></div></footer>
</body>
</html>
