<?php

namespace App\Exports;

use App\Models\Indicador;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class IndicadoresExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Indicador::with('planes')->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Plan Institucional', 'Código', 'Indicador', 'Línea Base', 'Meta', 'Valor Actual', 'Unidad', 'Cumplimiento', 'Periodicidad', 'Responsable', 'Estado'];
    }

    public function map($indicador): array
    {
        return [
            $indicador->id,
            $indicador->planes->nombre ?? 'Sin plan',
            $indicador->codigo,
            $indicador->nombre,
            $indicador->linea_base,
            $indicador->meta,
            $indicador->valor_actual,
            $indicador->unidad_medida,
            $indicador->porcentajeCumplimiento() . '%',
            $indicador->periodicidad,
            $indicador->responsable,
            $indicador->estado ? 'Activo' : 'Inactivo',
        ];
    }
}
