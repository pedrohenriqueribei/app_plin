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
        //mãe
        Schema::table('maes', function(Blueprint $table) {
            $table->string('cpf',14)->change();
            $table->string('telefone', 15)->change();
        });

        //pai
        Schema::table('pais', function(Blueprint $table) {
            $table->string('cpf',14)->change();
            $table->string('telefone', 15)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //mãe
        Schema::table('maes', function (Blueprint $table) {
            $table->string('cpf', 11)->change(); // Volta para VARCHAR(11) se precisar reverter
        });

        //pai
        Schema::table('pais', function (Blueprint $table) {
            $table->string('cpf', 11)->change(); // Volta para VARCHAR(11) se precisar reverter
        });
    }
};
