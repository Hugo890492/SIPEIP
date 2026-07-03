<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PlanInstitucional;

class Seguimiento extends Model
{
    protected $table = 'seguimientos';

    protected $fillable = [
        'plan_institucional_id',
        'fecha_reporte',
        'avance_fisico',
        'avance_financiero',
        'observaciones',
        'riesgo',
        'estado',
    ];

    public function plan()
    {
        return $this->belongsTo(PlanInstitucional::class, 'plan_institucional_id');
    }
}
