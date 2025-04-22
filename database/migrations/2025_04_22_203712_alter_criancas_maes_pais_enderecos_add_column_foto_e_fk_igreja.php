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
        // CRIANCAS
        Schema::table('criancas', function (Blueprint $table){
            $table->string('foto')->nullable()->after('id');
            $table->foreignId('igreja_id')->nullable()->constrained('igrejas');
        });

        //MAES
        Schema::table('maes', function (Blueprint $table){
            $table->string('foto')->nullable()->after('id');
            $table->foreignId('igreja_id')->nullable()->constrained('igrejas');
        });

        //PAIS
        Schema::table('pais', function (Blueprint $table){
            $table->string('foto')->nullable()->after('id');
            $table->foreignId('igreja_id')->nullable()->constrained('igrejas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // CRIANCAS
        Schema::table('criancas', function (Blueprint $table){
            $table->dropColumn('foto');
            $table->dropForeign(['igreja_id']); // remove a constraint
            $table->dropColumn('igreja_id');    // remove a coluna
        });

        //MAES
        Schema::table('maes', function (Blueprint $table){
            $table->dropColumn('foto');
            $table->dropForeign(['igreja_id']); // remove a constraint
            $table->dropColumn('igreja_id');    // remove a coluna
        });

        //PAIS
        Schema::table('pais', function (Blueprint $table){
            $table->dropColumn('foto');
            $table->dropForeign(['igreja_id']); // remove a constraint
            $table->dropColumn('igreja_id');    // remove a coluna
        });
    }
};
