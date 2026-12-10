<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proyecto extends Model
{
    protected $table = 'proyectos';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'entidad_publica_id',
        'plan_institucional_id', 'responsable', 'beneficiarios',
        'actividades', 'presupuesto', 'fecha_inicio', 'fecha_fin', 'estado',
    ];

    protected $casts = [
        'presupuesto' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function entidad(): BelongsTo
    {
        return $this->belongsTo(EntidadPublica::class, 'entidad_publica_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanInstitucional::class, 'plan_institucional_id');
    }
public function objetivos(){return $this->belongsToMany(ObjetivoEstrategico::class,'proyecto_oei','proyecto_id','oei_id');}
public function foda(){return $this->hasOne(AnalisisFoda::class);}
}
