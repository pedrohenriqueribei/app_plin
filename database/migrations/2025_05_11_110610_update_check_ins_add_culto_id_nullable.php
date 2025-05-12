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
            // Tornar evento_id nullable
            $table->unsignedBigInteger('evento_id')->nullable()->change();

            // Adicionar culto_id nullable
            $table->foreignId('culto_id')->nullable()->constrained('cultos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_ins', function (Blueprint $table) {
            // Remover culto_id
            $table->dropForeign(['culto_id']);
            $table->dropColumn('culto_id');

            // Voltar evento_id como obrigatório (ajuste conforme necessidade)
            $table->unsignedBigInteger('evento_id')->nullable(false)->change();
        });
    }
};
