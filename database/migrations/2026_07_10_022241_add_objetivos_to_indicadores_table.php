<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indicadores', function (Blueprint $table) {
            $table->string('objetivo_pnd')->nullable()->after('plan_institucional_id');
            $table->string('objetivo_ods')->nullable()->after('objetivo_pnd');
        });
    }

    public function down(): void
    {
        Schema::table('indicadores', function (Blueprint $table) {
            $table->dropColumn(['objetivo_pnd', 'objetivo_ods']);
        });
    }
};
