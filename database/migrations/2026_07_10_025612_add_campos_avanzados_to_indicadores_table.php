<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indicadores', function (Blueprint $table) {
            if (!Schema::hasColumn('indicadores', 'objetivo_pnd')) {
                $table->string('objetivo_pnd')->nullable()->after('plan_institucional_id');
            }

            if (!Schema::hasColumn('indicadores', 'objetivo_ods')) {
                $table->string('objetivo_ods')->nullable()->after('objetivo_pnd');
            }

            if (!Schema::hasColumn('indicadores', 'tipo_indicador')) {
                $table->string('tipo_indicador')->nullable()->after('objetivo_ods');
            }
        });
    }

    public function down(): void
    {
        Schema::table('indicadores', function (Blueprint $table) {
            $table->dropColumn([
                'objetivo_pnd',
                'objetivo_ods',
                'tipo_indicador',
            ]);
        });
    }
};
