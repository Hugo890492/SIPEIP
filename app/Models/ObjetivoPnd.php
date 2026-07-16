<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ObjetivoPnd extends Model
{
    protected $table = 'objetivos_pnd';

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
            'objetivo_pnd_plan',
            'objetivo_pnd_id',
            'plan_institucional_id'
        )->withTimestamps();
    }
}
