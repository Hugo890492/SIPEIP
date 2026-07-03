<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EntidadPublica;

class PlanInstitucional extends Model
{
    protected $table = 'planes_institucionales';

    protected $fillable = [
        'entidad_publica_id',
        'nombre',
        'periodo',
        'descripcion',
        'estado',
        'archivo_nombre',
        'archivo_path',
        'archivo_tipo',
    ];

    public function entidad()
    {
        return $this->belongsTo(EntidadPublica::class, 'entidad_publica_id');
    }
}
