<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('chamadas', function (Blueprint $table) {
            //remove a coluna
            $table->dropColumn(['propagada', 'atendida']);
            $table->boolean('propagada')->default(false)->after('checkin_id');
            $table->boolean('atendida')->default(false)->after('propagada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chamadas', function (Blueprint $table) {
            //
        });
    }
};
