<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanInstitucional extends Model
{
    protected $table = 'planes_institucionales';

    protected $fillable = [
        'entidad_publica_id',
        'nombre',
        'periodo',
        'descripcion',
        'estado',
    ];
}
