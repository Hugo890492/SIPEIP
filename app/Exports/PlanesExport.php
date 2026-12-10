<?php

namespace App\Exports;

use App\Models\PlanInstitucional;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PlanesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return PlanInstitucional::with('entidad')->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Entidad Pública', 'Nombre del Plan', 'Periodo', 'Estado', 'Archivo', 'Fecha de creación'];
    }

    public function map($planes): array
    {
        return [
            $planes->id,
            $planes->entidad->nombre ?? 'Sin entidad',
            $planes->nombre,
            $planes->periodo,
            $planes->estado,
            $planes->archivo_nombre ?? 'Sin archivo',
            optional($planes->created_at)->format('d/m/Y H:i'),
        ];
    }
}
