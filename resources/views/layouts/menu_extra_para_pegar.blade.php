{{-- Copia estos enlaces dentro del sidebar en resources/views/layouts/app.blade.php --}}

<a href="{{ route('indicadores.index') }}" class="btn btn-dark w-100 text-start mb-2">
    Indicadores
</a>

<a href="{{ route('seguimientos.index') }}" class="btn btn-dark w-100 text-start mb-2">
    Seguimiento
</a>

<a href="{{ route('auditoria.index') }}" class="btn btn-dark w-100 text-start mb-2">
    Auditoría
</a>
