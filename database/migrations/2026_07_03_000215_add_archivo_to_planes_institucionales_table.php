<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planes_institucionales', function (Blueprint $table) {

            $table->string('archivo_nombre')->nullable();

            $table->string('archivo_path')->nullable();

            $table->string('archivo_tipo')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('planes_institucionales', function (Blueprint $table) {

            $table->dropColumn([
                'archivo_nombre',
                'archivo_path',
                'archivo_tipo'
            ]);

        });
    }
};
