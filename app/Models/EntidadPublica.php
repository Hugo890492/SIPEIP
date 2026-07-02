<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntidadPublica extends Model
{
    protected $table = 'entidades_publicas';

    protected $fillable = [
        'nombre',
        'ruc',
        'tipo_entidad',
        'nivel_gobierno',
        'estado',
    ];
}
