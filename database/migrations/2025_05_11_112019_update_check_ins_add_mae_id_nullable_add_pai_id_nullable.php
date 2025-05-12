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
        Schema::table('check_ins', function (Blueprint $table) {
            // remover campos desnecessários
            $table->dropColumn(['checkin_at', 'responsavel_id', 'tipo_responsavel']);

            // Adicionar novas colunas
            $table->foreignId('mae_id')->nullable()->constrained('maes')->onDelete('cascade');
            $table->foreignId('pai_id')->nullable()->constrained('pais')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_ins', function (Blueprint $table) {
            // Remover colunas novas
            $table->dropForeign(['mae_id']);
            $table->dropForeign(['pai_id']);
            $table->dropColumn(['mae_id', 'pai_id']);

            // Restaurar colunas antigas
            $table->timestamp('checkin_at')->nullable();
            $table->foreignId('responsavel_id')->nullable();
            $table->string('tipo_responsavel')->nullable();

        });
    }
};
