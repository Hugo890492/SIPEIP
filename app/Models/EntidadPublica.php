<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntidadPublica extends Model
{
    protected $table = 'entidades_publicas';

    protected $fillable = [
        'codigo_institucional',
        'nombre',
        'ruc',
        'tipo_entidad',
        'nivel_gobierno',
        'sector',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function planes(): HasMany
    {
        return $this->hasMany(
            PlanInstitucional::class,
            'entidad_publica_id'
        );
    }
}
