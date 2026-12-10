<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol_id',
        'entidad_publica_id',
        'estado',
        'estado_cuenta',
        'ultimo_acceso',
        'ultima_ip',
        'intentos_fallidos',
        'bloqueado_hasta',
        'cargo',
        'unidad_administrativa',
        'telefono',
        'debe_cambiar_password',
        'observaciones_administrativas',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'estado' => 'boolean',
            'ultimo_acceso' => 'datetime',
            'bloqueado_hasta' => 'datetime',
            'intentos_fallidos' => 'integer',
            'debe_cambiar_password' => 'boolean',
            ];
    }

    /*
    |--------------------------------------------------------------------------
    | Rol asignado
    |--------------------------------------------------------------------------
    */

    public function rol(): BelongsTo
    {
        return $this->belongsTo(
            Rol::class,
            'rol_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Entidad pública asignada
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
    | Registros de auditoría del usuario
    |--------------------------------------------------------------------------
    */

    public function auditorias(): HasMany
    {
        return $this->hasMany(
            Auditoria::class,
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Verificar si la cuenta está activa
    |--------------------------------------------------------------------------
    */

    public function estaActivo(): bool
    {
        return $this->estado_cuenta === 'Activo'
            && (bool) $this->estado;
    }

    /*
    |--------------------------------------------------------------------------
    | Verificar bloqueo
    |--------------------------------------------------------------------------
    */

    public function estaBloqueado(): bool
    {
        if ($this->estado_cuenta === 'Bloqueado') {
            return true;
        }

        return $this->bloqueado_hasta !== null
            && $this->bloqueado_hasta->isFuture();
    }

    /*
    |--------------------------------------------------------------------------
    | Obtener permisos heredados del rol
    |--------------------------------------------------------------------------
    */

    public function permisos(): array
    {
        if (!$this->rol) {
            return [];
        }

        $permisos = $this->rol->permisos;

        if (is_array($permisos)) {
            return $permisos;
        }

        if (is_string($permisos)) {
            $decodificados = json_decode(
                $permisos,
                true
            );

            return is_array($decodificados)
                ? $decodificados
                : [];
        }

        return [];
    }

    /*
    |--------------------------------------------------------------------------
    | Verificar permiso específico
    |--------------------------------------------------------------------------
    */

    public function tienePermiso(string $permiso): bool
    {
        $permisos = $this->permisos();

        if (in_array('*', $permisos, true)) {
            return true;
        }

        if (in_array($permiso, $permisos, true)) {
            return true;
        }

        foreach ($permisos as $modulo => $acciones) {
            if (is_string($modulo) && is_array($acciones) && str_starts_with($permiso, $modulo.'.')) {
                if (in_array('*', $acciones, true) || in_array($permiso, $acciones, true) || in_array(substr($permiso, strlen($modulo)+1), $acciones, true)) return true;
            }
        }

        return false;
    }
}
