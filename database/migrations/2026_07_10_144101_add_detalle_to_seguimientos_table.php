<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seguimientos', function (Blueprint $table) {

            $table->string('periodo_evaluado')->nullable();

            $table->text('resultado_obtenido')->nullable();
            $table->text('analisis_tecnico')->nullable();

            $table->string('nivel_alerta')->nullable();
            $table->text('causa_desviacion')->nullable();

            $table->text('accion_correctiva')->nullable();
            $table->date('fecha_compromiso')->nullable();

            $table->string('responsable')->nullable();
            $table->string('cargo_responsable')->nullable();
            $table->string('correo_responsable')->nullable();

        });
    }


    public function down(): void
    {
        Schema::table('seguimientos', function (Blueprint $table) {

            $table->dropColumn([
                'periodo_evaluado',
                'resultado_obtenido',
                'analisis_tecnico',
                'nivel_alerta',
                'causa_desviacion',
                'accion_correctiva',
                'fecha_compromiso',
                'responsable',
                'cargo_responsable',
                'correo_responsable',
            ]);

        });
    }
};
