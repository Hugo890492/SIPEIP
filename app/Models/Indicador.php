<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Indicador extends Model
{
    protected $table = 'indicadores';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo_indicador',
        'linea_base',
        'meta',
        'valor_actual',
        'unidad_medida',
        'periodicidad',
        'responsable',
        'estado',
    ];

    protected $casts = [
        'linea_base' => 'float',
        'meta' => 'float',
        'valor_actual' => 'float',
        'estado' => 'boolean',
    ];

    public function planes(): BelongsToMany
    {
        return $this->belongsToMany(
            PlanInstitucional::class,
            'indicador_plan',
            'indicador_id',
            'plan_institucional_id'
        )->withTimestamps();
    }

    public function objetivosPnd(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjetivoPnd::class,
            'indicador_objetivo_pnd',
            'indicador_id',
            'objetivo_pnd_id'
        )->withTimestamps();
    }

    public function objetivosOds(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjetivoOds::class,
            'indicador_objetivo_ods',
            'indicador_id',
            'objetivo_ods_id'
        )->withTimestamps();
    }

    public function porcentajeCumplimiento(): float
    {
        if ((float) $this->meta <= 0) {
            return 0;
        }

        return round(
            ((float) $this->valor_actual / (float) $this->meta) * 100,
            2
        );
    }

    public function estadoCumplimiento(): string
    {
        $porcentaje = $this->porcentajeCumplimiento();

        if ($porcentaje >= 100) {
            return 'Cumplido';
        }

        if ($porcentaje >= 81) {
            return 'En progreso';
        }

        if ($porcentaje >= 51) {
            return 'En seguimiento';
        }

        return 'Crítico';
    }

    public function colorCumplimiento(): string
    {
        return match ($this->estadoCumplimiento()) {
            'Cumplido' => 'success',
            'En progreso' => 'primary',
            'En seguimiento' => 'warning',
            default => 'danger',
        };
    }
            public function sincronizarObjetivosDesdePlanes(): void
        {
            $this->load([
                'planes.objetivosPnd',
                'planes.objetivosOds',
            ]);

            $pndIds = $this->planes
                ->flatMap(function ($plan) {
                    return $plan->objetivosPnd->pluck('id');
                })
                ->unique()
                ->values()
                ->toArray();

            $odsIds = $this->planes
                ->flatMap(function ($plan) {
                    return $plan->objetivosOds->pluck('id');
                })
                ->unique()
                ->values()
                ->toArray();

            $this->objetivosPnd()->sync($pndIds);
            $this->objetivosOds()->sync($odsIds);
        }
}
