<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicador_plan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('indicador_id')
                ->constrained('indicadores')
                ->cascadeOnDelete();

            $table->foreignId('plan_institucional_id')
                ->constrained('planes_institucionales')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'indicador_id',
                'plan_institucional_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicador_plan');
    }
};
