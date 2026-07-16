<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanInstitucional extends Model
{
    protected $table = 'planes_institucionales';

    protected $fillable = [
        'entidad_publica_id',
        'nombre',
        'periodo',
        'descripcion',
        'estado',

        'politica_publica',
        'meta_nacional',

        'responsable',
        'cargo_responsable',
        'correo_responsable',
        'unidad_administrativa',
        'observaciones',

        'archivo_nombre',
        'archivo_path',
        'archivo_tipo',
    ];

    public function entidad(): BelongsTo
    {
        return $this->belongsTo(
            EntidadPublica::class,
            'entidad_publica_id'
        );
    }

    public function objetivosPnd(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjetivoPnd::class,
            'objetivo_pnd_plan',
            'plan_institucional_id',
            'objetivo_pnd_id'
        )->withTimestamps();
    }

    public function objetivosOds(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjetivoOds::class,
            'objetivo_ods_plan',
            'plan_institucional_id',
            'objetivo_ods_id'
        )->withTimestamps();
    }

    public function indicadores(): HasMany
    {
        return $this->hasMany(
            Indicador::class,
            'plan_institucional_id'
        );
    }

    public function seguimientos(): HasMany
    {
        return $this->hasMany(
            Seguimiento::class,
            'plan_institucional_id'
        );
    }
}
