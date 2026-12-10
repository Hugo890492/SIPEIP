<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_institucional_id')->constrained('planes_institucionales')->cascadeOnDelete();
            $table->string('codigo', 50)->unique();
            $table->string('nombre');
            $table->decimal('linea_base', 10, 2)->default(0);
            $table->decimal('meta', 10, 2)->default(0);
            $table->decimal('valor_actual', 10, 2)->default(0);
            $table->string('unidad_medida', 50)->nullable();
            $table->string('periodicidad', 50)->nullable();
            $table->string('responsable')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicadores');
    }
};
