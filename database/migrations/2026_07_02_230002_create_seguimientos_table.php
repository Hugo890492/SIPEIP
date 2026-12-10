<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_institucional_id')->constrained('planes_institucionales')->cascadeOnDelete();
            $table->date('fecha_reporte');
            $table->decimal('avance_fisico', 5, 2)->default(0);
            $table->decimal('avance_financiero', 5, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->string('riesgo')->default('Bajo');
            $table->string('estado')->default('En seguimiento');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientos');
    }
};
