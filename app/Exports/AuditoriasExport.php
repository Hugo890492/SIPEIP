<?php

namespace App\Exports;

use App\Models\Auditoria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AuditoriasExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Auditoria::with('usuario')->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Fecha', 'Usuario', 'Acción', 'Módulo', 'Descripción', 'IP'];
    }

    public function map($auditoria): array
    {
        return [
            $auditoria->id,
            optional($auditoria->created_at)->format('d/m/Y H:i'),
            $auditoria->usuario->name ?? 'Sistema',
            $auditoria->accion,
            $auditoria->modulo,
            $auditoria->descripcion,
            $auditoria->ip,
        ];
    }
}
