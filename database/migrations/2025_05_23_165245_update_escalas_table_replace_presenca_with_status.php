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
        //
        Schema::table('escalas', function (Blueprint $table) {
            // Remove a coluna 'presenca' se existir
            if (Schema::hasColumn('escalas', 'presenca')) {
                $table->dropColumn('presenca');
            }

            // Adiciona a nova coluna 'status'
            $table->integer('status')->default(0)->after('dt_escala');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('escalas', function (Blueprint $table) {
            // Remove a coluna 'status'
            $table->dropColumn('status');

            // Restaura a coluna 'presenca' como boolean (ou ajuste conforme o tipo original)
            $table->boolean('presenca')->default(false)->after('dt_escala');
        });
    }
};
