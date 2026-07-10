<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PlanInstitucional;

class Indicador extends Model
{
    protected $table = 'indicadores';

    protected $fillable = [
        'plan_institucional_id',
        'codigo',
        'nombre',
        'linea_base',
        'meta',
        'valor_actual',
        'unidad_medida',
        'periodicidad',
        'responsable',
        'estado',
        'objetivo_pnd',
        'objetivo_ods',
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
}
