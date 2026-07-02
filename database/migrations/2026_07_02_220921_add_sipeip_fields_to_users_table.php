<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('rol_id')->nullable()->after('id')->constrained('roles');
            $table->foreignId('entidad_publica_id')->nullable()->after('rol_id')->constrained('entidades_publicas');
            $table->boolean('estado')->default(true)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol_id']);
            $table->dropForeign(['entidad_publica_id']);
            $table->dropColumn(['rol_id', 'entidad_publica_id', 'estado']);
        });
    }
};