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

    /*
    |--------------------------------------------------------------------------
    | Entidad pública propietaria del plan
    |--------------------------------------------------------------------------
    */

    public function entidad(): BelongsTo
    {
        return $this->belongsTo(
            EntidadPublica::class,
            'entidad_publica_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Objetivos del Plan Nacional de Desarrollo
    |--------------------------------------------------------------------------
    */

    public function objetivosPnd(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjetivoPnd::class,
            'objetivo_pnd_plan',
            'plan_institucional_id',
            'objetivo_pnd_id'
        )->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Objetivos de Desarrollo Sostenible
    |--------------------------------------------------------------------------
    */

    public function objetivosOds(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjetivoOds::class,
            'objetivo_ods_plan',
            'plan_institucional_id',
            'objetivo_ods_id'
        )->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Indicadores relacionados
    |--------------------------------------------------------------------------
    | Un plan puede tener varios indicadores y un indicador puede estar
    | relacionado con varios planes.
    */

    public function indicadores(): BelongsToMany
    {
        return $this->belongsToMany(
            Indicador::class,
            'indicador_plan',
            'plan_institucional_id',
            'indicador_id'
        )->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Seguimientos del plan
    |--------------------------------------------------------------------------
    | Cada seguimiento sigue perteneciendo a un solo plan institucional.
    */

    public function seguimientos(): HasMany
    {
        return $this->hasMany(
            Seguimiento::class,
            'plan_institucional_id'
        );
    }
}
