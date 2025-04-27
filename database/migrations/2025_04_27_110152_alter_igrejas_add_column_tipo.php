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
        //adicionar coluna tipo
        Schema::table('igrejas', function(Blueprint $table) {
            $table->enum('tipo', ['sede', 'congregacao'])->nullable()->after('telefone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //remove a coluna
        Schema::table('igrejas', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });
    }
};
