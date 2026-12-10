<?php

namespace App\Exports;

use App\Models\Seguimiento;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SeguimientosExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Seguimiento::with('planes')->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Plan Institucional', 'Fecha de Reporte', 'Avance Físico', 'Avance Financiero', 'Riesgo', 'Estado', 'Observaciones'];
    }

    public function map($seguimiento): array
    {
        return [
            $seguimiento->id,
            $seguimiento->planes->nombre ?? 'Sin plan',
            $seguimiento->fecha_reporte,
            $seguimiento->avance_fisico . '%',
            $seguimiento->avance_financiero . '%',
            $seguimiento->riesgo,
            $seguimiento->estado,
            $seguimiento->observaciones,
        ];
    }
}
