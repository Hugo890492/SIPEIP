<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entidades_publicas', function (Blueprint $table) {
            $table->string('codigo_institucional')->nullable()->unique()->after('id');
            $table->string('sector')->nullable()->after('nivel_gobierno');
        });
    }

    public function down(): void
    {
        Schema::table('entidades_publicas', function (Blueprint $table) {
            $table->dropColumn(['codigo_institucional', 'sector']);
        });
    }
};
