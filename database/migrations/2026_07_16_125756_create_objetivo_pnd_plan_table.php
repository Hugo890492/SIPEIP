<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objetivo_pnd_plan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('plan_institucional_id')
                ->constrained('planes_institucionales')
                ->cascadeOnDelete();

            $table->foreignId('objetivo_pnd_id')
                ->constrained('objetivos_pnd')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'plan_institucional_id',
                'objetivo_pnd_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objetivo_pnd_plan');
    }
};
