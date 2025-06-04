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
            //adiconar igreja na tabela
            $table->foreignId('igreja_id')->nullable()->constrained('igrejas')->onDelete('cascade');
        });

        Schema::table('chamadas', function(Blueprint $table) {
            //adiconar igreja na tabela
            $table->foreignId('igreja_id')->nullable()->constrained('igrejas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_ins', function (Blueprint $table) {
            //remover igreja na tabela
            $table->dropForeign('igreja_id');
            $table->dropColumn('igreja_id');
        });

        Schema::table('chamadas', function (Blueprint $table) {
            //remover igreja na tabela
            $table->dropForeign('igreja_id');
            $table->dropColumn('igreja_id');
        });
    }
};
