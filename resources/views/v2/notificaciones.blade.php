@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/poa-bandeja.css') }}">
<section class="poa-mail" aria-labelledby="poa-mail-title">
    <header class="poa-mail-heading">
        <div><p class="poa-mail-kicker">PLAN OPERATIVO ANUAL / COMUNICACIONES</p><h2 id="poa-mail-title">Notificaciones POA</h2><p>Consulta los avisos personales y, según tus permisos, el historial de entrega en una misma bandeja.</p></div>
        <a class="poa-mail-btn" href="{{ route('notificaciones.index', $filtros) }}">Actualizar bandeja</a>
    </header>
    <div class="poa-mail-shell">
        <nav class="poa-mail-folders" aria-label="Carpetas de notificaciones">
            <div class="poa-mail-account"><span class="poa-mail-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></div></div>
            <p class="poa-mail-label">CARPETAS</p>
            @if($puedeHistorial)
                <a class="poa-mail-folder {{ $esHistorial && !isset($filtros['evento']) ? 'is-active' : '' }}" href="{{ route('notificaciones.index', ['filtro' => 'historial']) }}" @if($esHistorial && !isset($filtros['evento'])) aria-current="page" @endif><span aria-hidden="true">▤</span><span>Bandeja consolidada</span><span class="poa-mail-count">{{ $totalHistorial }}</span></a>
            @endif
            @foreach(['entrada' => ['Mis notificaciones', $total, '▤'], 'pendientes' => ['Mis no leídos', $pendientes, '●'], 'leidas' => ['Mis leídos', $total - $pendientes, '✓']] as $key => $folder)
                <a class="poa-mail-folder {{ $filtros['filtro'] === $key && !isset($filtros['evento']) ? 'is-active' : '' }}" href="{{ route('notificaciones.index', ['filtro' => $key]) }}" @if($filtros['filtro'] === $key && !isset($filtros['evento'])) aria-current="page" @endif><span aria-hidden="true">{{ $folder[2] }}</span><span>{{ $folder[0] }}</span><span class="poa-mail-count">{{ $folder[1] }}</span></a>
            @endforeach
            <p class="poa-mail-label">TIPOS DE AVISO</p>
            @foreach($asuntos as $codigo => $asunto)
                <a class="poa-mail-folder poa-mail-event {{ ($filtros['evento'] ?? '') === $codigo ? 'is-active' : '' }}" href="{{ route('notificaciones.index', ['filtro' => $filtros['filtro'], 'evento' => $codigo]) }}" @if(($filtros['evento'] ?? '') === $codigo) aria-current="page" @endif><span class="poa-mail-dot event-{{ $codigo }}" aria-hidden="true"></span><span>{{ $asunto }}</span><span class="poa-mail-count">{{ $eventos[$codigo] ?? 0 }}</span></a>
            @endforeach
            @if(auth()->user()->tienePermiso('notificaciones.historial'))
                <a class="poa-mail-folder poa-mail-history" href="{{ route('notificaciones.historial') }}"><span aria-hidden="true">↗</span><span>Historial en tabla</span></a>
            @endif
            <details class="poa-mail-settings"><summary>Preferencias de avisos</summary>
                <form method="post" action="{{ route('notificaciones.preferencias') }}">
                    @csrf
                    <label><input type="checkbox" name="bandeja" value="1" @checked($pref?->bandeja ?? true)> Bandeja interna</label>
                    <label><input type="checkbox" name="correo" value="1" @checked($pref?->correo ?? true)> Correo institucional</label>
                    <p>EV-02 (Rechazada) y EV-05 son obligatorias. EV-04 solo utiliza la bandeja.</p>
                    <button class="poa-mail-btn primary" type="submit">Guardar</button>
                </form>
            </details>
        </nav>
        <section class="poa-mail-list" aria-label="Lista de mensajes">
            <form method="get" action="{{ route('notificaciones.index') }}" class="poa-mail-search">
                @if(isset($filtros['filtro']))<input type="hidden" name="filtro" value="{{ $filtros['filtro'] }}">@endif
                <label for="poa-mail-q" class="visually-hidden">Buscar mensajes</label>
                <div class="poa-mail-search-row"><input id="poa-mail-q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="Buscar asunto, código o destinatario" maxlength="150"><button class="poa-mail-btn primary" type="submit">Buscar</button></div>
                <label for="poa-mail-event" class="poa-mail-label-inline">Tipo de evento</label>
                <select id="poa-mail-event" name="evento"><option value="">Todos los eventos</option>@foreach($asuntos as $codigo => $asunto)<option value="{{ $codigo }}" @selected(($filtros['evento'] ?? '') === $codigo)>{{ $codigo }} — {{ $asunto }} ({{ $eventos[$codigo] ?? 0 }})</option>@endforeach</select>
                @if($esHistorial)
                    <label for="poa-mail-recipient" class="poa-mail-label-inline">Destinatario</label>
                    <select id="poa-mail-recipient" name="usuario_id"><option value="">Todos los destinatarios</option>@foreach($destinatarios as $id => $nombre)<option value="{{ $id }}" @selected((string)($filtros['usuario_id'] ?? '') === (string)$id)>{{ $nombre }}</option>@endforeach</select>
                @endif
                <label for="poa-mail-delivery" class="poa-mail-label-inline">Estado del correo</label>
                <select id="poa-mail-delivery" name="estado_correo"><option value="">Todos los estados</option>@foreach($estadosCorreo as $estado)<option value="{{ $estado }}" @selected(($filtros['estado_correo'] ?? '') === $estado)>{{ $estado }}</option>@endforeach</select>
                <button class="poa-mail-btn primary poa-mail-filter-submit" type="submit">Aplicar filtros</button>
            </form>
            <div class="poa-mail-listhead"><div><h3>{{ match($filtros['filtro']) {'historial' => 'Bandeja consolidada', 'pendientes' => 'Mis no leídos', 'leidas' => 'Mis leídos', default => 'Mis notificaciones'} }}</h3><small>{{ $notificaciones->total() }} mensajes · {{ $pendientes }} personales sin leer</small></div><a href="{{ route('notificaciones.index', ['filtro' => $filtros['filtro']]) }}">Limpiar</a></div>
            @if($esHistorial)<p class="poa-mail-scope">Incluye todos los avisos de tu alcance de historial, incluso los enviados solo por correo. La consulta de avisos ajenos no cambia su lectura.</p>@endif
            @forelse($notificaciones as $n)
                @php
                    $evento = $n->evento;
                    $actividad = $evento->actividad;
                    $activa = $seleccionada?->id === $n->id;
                    $asunto = $asuntos[$evento->tipo] ?? 'Notificación POA';
                    $puedeMarcar = (int)$n->usuario_id === (int)auth()->id() && $n->bandeja && \App\Services\AccesoV2::puedeVerPoa(auth()->user(), $actividad);
                    $sinLeer = $n->bandeja && !$n->leida_en;
                    $lectura = !$n->bandeja ? 'Solo correo' : ($n->leida_en ? 'Leído' : 'No leído');
                @endphp
                @if($puedeMarcar && $sinLeer)
                    <form class="poa-mail-message-form" method="post" action="{{ route('notificaciones.leer', $n) }}">
                        @csrf
                        <input type="hidden" name="abrir" value="1">
                        @foreach($filtros as $campo => $valor)<input type="hidden" name="{{ $campo }}" value="{{ $valor }}">@endforeach
                        <button type="submit" class="poa-mail-message {{ $sinLeer ? 'unread' : '' }} {{ $activa ? 'selected' : '' }}" @if($activa) aria-current="true" @endif>
                @else
                    <a class="poa-mail-message {{ $sinLeer ? 'unread' : '' }} {{ $activa ? 'selected' : '' }}" href="{{ route('notificaciones.index', array_merge($filtros, ['mensaje' => $n->id])) }}" @if($activa) aria-current="true" @endif>
                @endif
                    <span class="poa-mail-message-top"><span>@if($sinLeer)<span class="poa-mail-unread-dot" aria-hidden="true"></span>@endif Sistema SIPeIP</span><time datetime="{{ $n->created_at?->toIso8601String() }}">{{ $n->created_at?->format('d/m H:i') }}</time></span>
                    <strong>{{ $asunto }}</strong>
                    @if($esHistorial)<span class="poa-mail-recipient">Para: {{ $n->usuario?->name ?? 'Sin destinatario' }}</span>@endif
                    <span class="poa-mail-preview">{{ $actividad->codigo }} · {{ $actividad->nombre }}</span>
                    <span class="poa-mail-message-bottom"><span class="poa-mail-tag event-{{ $evento->tipo }}">{{ $evento->tipo }}</span><span class="{{ $sinLeer ? 'poa-mail-unread-label' : '' }}">{{ $lectura }}</span></span>
                    <span class="poa-mail-delivery-summary">Correo: {{ $n->estado_correo }} · Intentos: {{ $n->intentos }}</span>
                    @if($n->error)<span class="poa-mail-incident">Incidencia registrada</span>@endif
                @if($puedeMarcar && $sinLeer)</button></form>@else</a>@endif
            @empty
                <div class="poa-mail-empty-list"><strong>No hay mensajes</strong><p>{{ ($esHistorial ? $totalHistorial : $total) ? 'No se encontraron coincidencias. Cambia los filtros.' : 'Todavía no existen notificaciones en esta carpeta.' }}</p></div>
            @endforelse
            @if($notificaciones->hasPages())<div class="poa-mail-pagination">{{ $notificaciones->links() }}</div>@endif
        </section>
        <section class="poa-mail-reader" aria-label="Panel de lectura">
            @if($seleccionada)
                @php
                    $eventoActual = $seleccionada->evento;
                    $actividadActual = $eventoActual->actividad;
                    $puedeAbrirActividad = \App\Services\AccesoV2::puedeVerPoa(auth()->user(), $actividadActual);
                    $puedeLeerActual = (int)$seleccionada->usuario_id === (int)auth()->id() && $seleccionada->bandeja && $puedeAbrirActividad;
                    $nombreDestino = $seleccionada->usuario?->name ?? 'Sin destinatario';
                @endphp
                <header class="poa-mail-reader-head"><a href="{{ route('notificaciones.index', $filtros) }}">← Volver a la bandeja</a><span class="poa-mail-tag event-{{ $eventoActual->tipo }}">{{ $eventoActual->tipo }}</span><h3>{{ $asuntos[$eventoActual->tipo] ?? 'Notificación POA' }}</h3></header>
                <div class="poa-mail-reader-body">
                    <div class="poa-mail-sender"><span class="poa-mail-avatar system" aria-hidden="true">S</span><div><strong>Sistema SIPeIP</strong><small>Notificación automática del POA</small><small>Para: {{ $nombreDestino }}</small></div></div>
                    <p class="poa-mail-datetime">Registrado: {{ $seleccionada->created_at?->format('d/m/Y H:i') }} · {{ !$seleccionada->bandeja ? 'Solo correo' : ($seleccionada->leida_en ? 'Leído' : 'No leído') }}</p>
                    <div class="poa-mail-content"><p>Estimado/a {{ $nombreDestino }}:</p><p>{{ $seleccionada->mensaje }}</p>
                        <dl class="poa-mail-data"><dt>Actividad</dt><dd>{{ $actividadActual->codigo }} — {{ $actividadActual->nombre }}</dd><dt>Estado del evento</dt><dd>{{ $eventoActual->estado }}</dd><dt>Fecha del evento</dt><dd>{{ $eventoActual->ocurrido_en?->format('d/m/Y H:i') }}</dd><dt>Unidad administrativa</dt><dd>{{ $actividadActual->unidad_administrativa }}</dd><dt>Responsable actual</dt><dd>{{ $actividadActual->responsable?->name ?? 'Sin responsable' }}</dd><dt>Fecha límite actual</dt><dd>{{ $actividadActual->fecha_fin?->format('d/m/Y') }}</dd></dl>
                        <h4 class="poa-mail-delivery-heading">Historial de entrega</h4>
                        <dl class="poa-mail-data poa-mail-delivery-data">
                            <dt>Destinatario</dt><dd>{{ $nombreDestino }}</dd>
                            <dt>Bandeja interna</dt><dd>{{ $seleccionada->bandeja ? ($seleccionada->leida_en ? 'Leída' : 'Disponible') : 'Deshabilitada' }}</dd>
                            <dt>Fecha de lectura</dt><dd>{{ $seleccionada->leida_en?->format('d/m/Y H:i') ?? 'Sin lectura registrada' }}</dd>
                            <dt>Canal correo</dt><dd>{{ $seleccionada->correo ? 'Habilitado' : 'No habilitado' }}</dd>
                            <dt>Estado del correo</dt><dd>{{ $seleccionada->estado_correo }}</dd>
                            <dt>Intentos de envío</dt><dd>{{ $seleccionada->intentos }}</dd>
                            <dt>Fecha de envío</dt><dd>{{ $seleccionada->correo_en?->format('d/m/Y H:i') ?? 'Sin envío registrado' }}</dd>
                            <dt>Incidencia</dt><dd>{{ $seleccionada->error ?: 'Sin incidencia registrada' }}</dd>
                        </dl>
                        <p class="poa-mail-delivery-note">«Enviado» indica aceptación por el transporte de correo, no confirmación de lectura. «Simulado» corresponde al modo local de pruebas.</p>
                        @if($puedeAbrirActividad)<a class="poa-mail-btn primary" href="{{ route('poa.show', $actividadActual->id) }}">Ver actividad POA →</a>@endif
                        @if($puedeLeerActual && !$seleccionada->leida_en)<form class="poa-mail-read-action" method="post" action="{{ route('notificaciones.leer', $seleccionada) }}">@csrf<input type="hidden" name="abrir" value="1">@foreach($filtros as $campo => $valor)<input type="hidden" name="{{ $campo }}" value="{{ $valor }}">@endforeach<button class="poa-mail-btn" type="submit">Marcar como leído</button></form>@endif
                    </div>
                    <p class="poa-mail-footnote">Mensaje generado automáticamente. Las decisiones y acciones deben realizarse desde la ficha de la actividad.</p>
                </div>
            @else
                <div class="poa-mail-empty-reader"><svg width="64" height="52" viewBox="0 0 64 52" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="8" width="56" height="36" rx="5"/><path d="M5 11 32 31 59 11"/></svg><h3>Selecciona una notificación</h3><p>Abre un mensaje de la lista para consultar su contenido y acceder a la actividad relacionada.</p></div>
            @endif
        </section>
    </div>
</section>
@endsection
