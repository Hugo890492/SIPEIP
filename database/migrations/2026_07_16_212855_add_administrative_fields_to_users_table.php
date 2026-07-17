<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cargo', 150)
                ->nullable()
                ->after('entidad_publica_id');

            $table->string('unidad_administrativa', 180)
                ->nullable()
                ->after('cargo');

            $table->string('telefono', 30)
                ->nullable()
                ->after('unidad_administrativa');

            $table->boolean('debe_cambiar_password')
                ->default(false)
                ->after('bloqueado_hasta');

            $table->text('observaciones_administrativas')
                ->nullable()
                ->after('debe_cambiar_password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'cargo',
                'unidad_administrativa',
                'telefono',
                'debe_cambiar_password',
                'observaciones_administrativas',
            ]);
        });
    }
};
