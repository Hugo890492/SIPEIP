<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Obra extends Model
{
    protected $table = 'obras';

    protected $fillable = [
        'codigo', 'proyecto_id', 'nombre', 'ubicacion', 'descripcion',
        'presupuesto', 'monto_ejecutado', 'porcentaje_avance',
        'fecha_inicio', 'fecha_fin', 'estado', 'observaciones',
    ];

    protected $casts = [
        'presupuesto' => 'decimal:2',
        'monto_ejecutado' => 'decimal:2',
        'porcentaje_avance' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }
}
