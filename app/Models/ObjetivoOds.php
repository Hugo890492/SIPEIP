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
}
