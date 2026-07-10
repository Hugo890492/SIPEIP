<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PlanInstitucional;

class Indicador extends Model
{
    protected $table = 'indicadores';

    protected $fillable = [
        'plan_institucional_id',
        'objetivo_pnd',
        'objetivo_ods',
        'tipo_indicador',
        'codigo',
        'nombre',
        'linea_base',
        'meta',
        'valor_actual',
        'unidad_medida',
        'periodicidad',
        'responsable',
        'estado',
    ];

    public function plan()
    {
        return $this->belongsTo(PlanInstitucional::class, 'plan_institucional_id');
    }

    public function porcentajeCumplimiento()
    {
        if ($this->meta == 0) {
            return 0;
        }

        return round(($this->valor_actual / $this->meta) * 100, 2);
    }

    public function estadoCumplimiento()
    {
        $porcentaje = $this->porcentajeCumplimiento();

        if ($porcentaje >= 100) {
            return 'Cumplido';
        }

        if ($porcentaje >= 81) {
            return 'En progreso';
        }

        if ($porcentaje >= 51) {
            return 'En seguimiento';
        }

        return 'Crítico';
    }

    public function colorCumplimiento()
    {
        $estado = $this->estadoCumplimiento();

        return match ($estado) {
            'Cumplido' => 'success',
            'En progreso' => 'primary',
            'En seguimiento' => 'warning',
            default => 'danger',
        };
    }
}
