<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seguimiento extends Model
{
    protected $table = 'seguimientos';

    protected $fillable = [
        'plan_institucional_id',
        'fecha_reporte',
        'avance_fisico',
        'avance_financiero',
        'riesgo',
        'estado',
        'observaciones',

        'periodo_evaluado',
        'resultado_obtenido',
        'analisis_tecnico',
        'nivel_alerta',
        'causa_desviacion',
        'accion_correctiva',
        'fecha_compromiso',

        'responsable',
        'cargo_responsable',
        'correo_responsable',
    ];

    protected $casts = [
        'fecha_reporte' => 'date',
        'fecha_compromiso' => 'date',
        'avance_fisico' => 'float',
        'avance_financiero' => 'float',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(
            PlanInstitucional::class,
            'plan_institucional_id'
        );
    }
}
