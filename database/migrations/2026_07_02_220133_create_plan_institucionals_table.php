<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planes_institucionales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entidad_publica_id')->constrained('entidades_publicas');
            $table->string('nombre');
            $table->string('periodo', 20);
            $table->text('descripcion')->nullable();
            $table->string('estado')->default('Borrador');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planes_institucionales');
    }
};