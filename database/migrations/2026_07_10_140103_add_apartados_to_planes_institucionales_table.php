<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planes_institucionales', function (Blueprint $table) {
            $table->string('objetivo_pnd')->nullable();
            $table->string('objetivo_ods')->nullable();
            $table->string('politica_publica')->nullable();
            $table->string('meta_nacional')->nullable();

            $table->string('responsable')->nullable();
            $table->string('cargo_responsable')->nullable();
            $table->string('correo_responsable')->nullable();
            $table->string('unidad_administrativa')->nullable();

            $table->text('observaciones')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('planes_institucionales', function (Blueprint $table) {
            $table->dropColumn([
                'objetivo_pnd',
                'objetivo_ods',
                'politica_publica',
                'meta_nacional',
                'responsable',
                'cargo_responsable',
                'correo_responsable',
                'unidad_administrativa',
                'observaciones',
            ]);
        });
    }
};
