@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Seguimiento Institucional</h2>
        <small class="text-muted">RF-05: avances físicos, financieros, riesgos y estado.</small>
    </div>
    <a href="{{ route('seguimientos.create') }}" class="btn btn-primary">Nuevo Seguimiento</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Plan</th>
                    <th>Fecha</th>
                    <th>Avance físico</th>
                    <th>Avance financiero</th>
                    <th>Riesgo</th>
                    <th>Estado</th>
                    <th width="180">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seguimientos as $seguimiento)
                    <tr>
                        <td>{{ $seguimiento->planes->nombre ?? 'Sin plan' }}</td>
                        <td>{{ $seguimiento->fecha_reporte }}</td>
                        <td>{{ $seguimiento->avance_fisico }}%</td>
                        <td>{{ $seguimiento->avance_financiero }}%</td>
                        <td>{{ $seguimiento->riesgo }}</td>
                        <td>{{ $seguimiento->estado }}</td>
                        <td>
                            <a href="{{ route('seguimientos.edit', $seguimiento) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('seguimientos.destroy', $seguimiento) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar seguimiento?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No existen seguimientos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $seguimientos->links() }}
    </div>
</div>

@endsection
