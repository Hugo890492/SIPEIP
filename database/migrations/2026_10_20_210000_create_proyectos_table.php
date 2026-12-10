<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->foreignId('entidad_publica_id')->constrained('entidades_publicas')->restrictOnDelete();
            $table->foreignId('plan_institucional_id')->constrained('planes_institucionales')->restrictOnDelete();
            $table->string('responsable', 255)->nullable();
            $table->text('beneficiarios')->nullable();
            $table->text('actividades')->nullable();
            $table->decimal('presupuesto', 15, 2)->default(0);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('estado', 40)->default('En formulación');
            $table->timestamps();
            $table->index(['entidad_publica_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
