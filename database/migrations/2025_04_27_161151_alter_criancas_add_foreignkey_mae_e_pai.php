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
        Schema::table('criancas', function (Blueprint $table) {
            //adicionar a coluna de foreign keys de mae e pai
            $table->foreignId('mae_id')->nullable()->constrained('maes')->nullOnDelete();
            $table->foreignId('pai_id')->nullable()->constrained('pais')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('criancas', function (Blueprint $table) {
            //remover as foreign keys
            $table->dropForeign(['mae_id']);
            $table->dropForeign(['pai_id']);
            $table->dropColumn(['mae_id', 'pai_id']);
        });
    }
};
