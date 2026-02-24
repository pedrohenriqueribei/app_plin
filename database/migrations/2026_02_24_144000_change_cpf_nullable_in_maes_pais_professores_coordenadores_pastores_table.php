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
        //maes
        Schema::table('maes', function (Blueprint $table) {
            //alterar para nullable
            $table->string('cpf', 14)->nullable()->change();
        });

        //pais
        Schema::table('pais', function (Blueprint $table) {
            //alterar para nullable
            $table->string('cpf', 14)->nullable()->change();
        });

        //professores
        Schema::table('professores', function (Blueprint $table) {
            //alterar para nullable
            $table->string('cpf', 14)->nullable()->change();
            $table->date('dt_nasc')->nullable()->change();
        });

        //coordenadores
        Schema::table('coordenadores', function (Blueprint $table) {
            //alterar para nullable
            $table->string('cpf', 14)->nullable()->change();
            $table->date('dt_nasc')->nullable()->change();
        });

        //pastores
        Schema::table('pastores', function (Blueprint $table) {
            //alterar para nullable
            $table->string('cpf', 14)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //maes
        Schema::table('maes', function (Blueprint $table) {
            // Para reverter, voltamos para NOT NULL
            // Certifique-se de que não haja nulos antes de rodar o rollback!
            $table->string('cpf', 14)->nullable(false)->change();
        });

        //pais
        Schema::table('pais', function (Blueprint $table) {
            // Para reverter, voltamos para NOT NULL
            // Certifique-se de que não haja nulos antes de rodar o rollback!
            $table->string('cpf', 14)->nullable(false)->change();
        });

        //professores
        Schema::table('professores', function (Blueprint $table) {
            // Para reverter, voltamos para NOT NULL
            // Certifique-se de que não haja nulos antes de rodar o rollback!
            $table->string('cpf', 14)->nullable(false)->change();
            $table->date('dt_nasc')->nullable(false)->change();
        });

        //coordenadores
        Schema::table('coordenadores', function (Blueprint $table) {
            // Para reverter, voltamos para NOT NULL
            // Certifique-se de que não haja nulos antes de rodar o rollback!
            $table->string('cpf', 14)->nullable(false)->change();
            $table->date('dt_nasc')->nullable(false)->change();
        });

        //pastores
        Schema::table('pastores', function (Blueprint $table) {
            // Para reverter, voltamos para NOT NULL
            // Certifique-se de que não haja nulos antes de rodar o rollback!
            $table->string('cpf', 14)->nullable(false)->change();
        });
    }
};
