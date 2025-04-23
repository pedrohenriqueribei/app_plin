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
        //IGREJAS
        Schema::create('igrejas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('razao_social', 255);
            $table->string('telefone', 15);
            $table->string('cnpj', 18);
            $table->boolean('ativo')->default(true);
            $table->string('logo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        //PROFESSORES
        Schema::create('professores', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('cpf', 14);
            $table->string('email', 255)->nullable();
            $table->string('estado_civil')->nullable();
            $table->string('telefone', 15);
            $table->date('dt_nasc');
            $table->date('dt_entrada');
            $table->date('dt_saida')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('igreja_id')->nullable()->constrained('igrejas');
        });

        //COORDENADORES
        Schema::create('coordenadores', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('cpf', 14);
            $table->string('email', 255)->nullable();
            $table->string('estado_civil')->nullable();
            $table->string('telefone', 15);
            $table->date('dt_nasc');
            $table->date('dt_entrada');
            $table->date('dt_saida')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('igreja_id')->nullable()->constrained('igrejas');
        });

        //PASTORES
        Schema::create('pastores', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('cpf', 14);
            $table->string('email', 255)->nullable();
            $table->string('estado_civil')->nullable();
            $table->string('telefone', 15);
            $table->date('dt_nasc');
            $table->date('dt_entrada');
            $table->date('dt_saida')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('igreja_id')->nullable()->constrained('igrejas');
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pastores', function (Blueprint $table) {
            $table->dropForeign(['igreja_id']); // remove a constraint
            $table->dropColumn('igreja_id');    // remove a coluna
        });

        Schema::table('coordenadores', function (Blueprint $table) {
            $table->dropForeign(['igreja_id']); // remove a constraint
            $table->dropColumn('igreja_id');    // remove a coluna
        });

        Schema::table('professores', function (Blueprint $table) {
            $table->dropForeign(['igreja_id']); // remove a constraint
            $table->dropColumn('igreja_id');    // remove a coluna
        });

        Schema::dropIfExists('igrejas');
        Schema::dropIfExists('pastores');
        Schema::dropIfExists('coordenadores');
        Schema::dropIfExists('professores');
    }
};
