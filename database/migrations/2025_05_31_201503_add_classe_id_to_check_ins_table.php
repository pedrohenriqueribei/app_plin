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
        
            //adicionar a coluna classe_id
            Schema::table('check_ins', function (Blueprint $table) {
                $table->foreignId('classe_id')->nullable()->constrained('classe_alunos')->onDelete('cascade');
            });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
            //remover o relacionamento com classe
            Schema::table('check_ins', function (Blueprint $table) {
                $table->dropForeign(['classe_id']);
                $table->dropColumn('classe_id');
            });
    }
};
