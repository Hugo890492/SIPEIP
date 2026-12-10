<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ObjetivoOds extends Model
{
    protected $table = 'objetivos_ods';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function planes(): BelongsToMany
    {
        return $this->belongsToMany(
            PlanInstitucional::class,
            'objetivo_ods_plan',
            'objetivo_ods_id',
            'plan_institucional_id'
        )->withTimestamps();
    }
    public function indicadores()
{
    return $this->belongsToMany(
        Indicador::class,
        'indicador_objetivo_ods',
        'objetivo_ods_id',
        'indicador_id'
    )->withTimestamps();
}
}
