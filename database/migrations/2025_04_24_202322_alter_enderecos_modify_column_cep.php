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
        //moficicar a coluna cep para suportar 10 caracteres
        Schema::table('enderecos', function (Blueprint $table) {
            $table->string('cep', 10)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //voltar com a mudança
        Schema::table('enderecos', function (Blueprint $table) {
            $table->string('cep', 9)->change();
        });
    }
};
