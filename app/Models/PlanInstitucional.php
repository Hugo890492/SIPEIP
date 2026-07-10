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
        'objetivo_pnd',
        'objetivo_ods',
        'politica_publica',
        'meta_nacional',
        'responsable',
        'cargo_responsable',
        'correo_responsable',
        'unidad_administrativa',
        'observaciones',
    ];

    public function entidad()
    {
        return $this->belongsTo(EntidadPublica::class, 'entidad_publica_id');
    }
}
