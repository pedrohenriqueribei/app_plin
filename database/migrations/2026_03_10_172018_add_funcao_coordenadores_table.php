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
        Schema::table('coordenadores', function (Blueprint $table) {
            //adicionar coluna de função de coordenador
            $table->string('funcao', 20)->nullable()->after('email');
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coordenadores', function (Blueprint $table) {
            //remover a coluna função
            $table->dropColumn('funcao');
        });
    }
};
