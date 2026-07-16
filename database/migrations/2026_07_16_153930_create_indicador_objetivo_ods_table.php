<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicador_objetivo_ods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('indicador_id')
                ->constrained('indicadores')
                ->cascadeOnDelete();

            $table->foreignId('objetivo_ods_id')
                ->constrained('objetivos_ods')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'indicador_id',
                'objetivo_ods_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicador_objetivo_ods');
    }
};
