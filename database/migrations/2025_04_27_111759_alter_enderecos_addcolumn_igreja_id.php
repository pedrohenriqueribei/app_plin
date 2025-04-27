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
        Schema::table('enderecos', function (Blueprint $table) {
            //adicionar foreign key na tabela de endereços
            $table->foreignId('igreja_id')->nullable()->constrained('igrejas')->onDelete('cascade')->after('pai_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enderecos', function (Blueprint $table) {
            //remover foreign key na tabela de endereços
            $table->dropForeign(['igreja_id']);
            $table->dropColumn('igreja_id');
        });
    }
};
