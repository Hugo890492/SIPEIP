<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('estado_cuenta', 30)
                ->default('Activo')
                ->after('password');

            $table->timestamp('ultimo_acceso')
                ->nullable()
                ->after('estado_cuenta');

            $table->string('ultima_ip', 45)
                ->nullable()
                ->after('ultimo_acceso');

            $table->unsignedInteger('intentos_fallidos')
                ->default(0)
                ->after('ultima_ip');

            $table->timestamp('bloqueado_hasta')
                ->nullable()
                ->after('intentos_fallidos');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'estado_cuenta',
                'ultimo_acceso',
                'ultima_ip',
                'intentos_fallidos',
                'bloqueado_hasta',
            ]);
        });
    }
};
