<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'descripcion',
        'permisos',
        'estado',
    ];

    protected $casts = [
        'permisos' => 'array',
        'estado' => 'boolean',
    ];
}
