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
        //CRIANÇAS
        Schema::create('criancas', function (Blueprint $table) {
            $table->id();

            $table->string('nome');
            $table->date('data_nasc');
            $table->enum('sexo', ['M', 'F'])->comment('M = Masculino, F = Feminino');
            $table->boolean('membro')->default(false)->comment('Se é membro da igreja');
            $table->text('alergias')->nullable();
            $table->text('restricao_alimentar')->nullable();
            $table->boolean('pne')->default(false)->comment('Pessoa com Necessidades Especiais');
            $table->text('medicamentos')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        //MÃES
        Schema::create('maes' , function(Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cpf', 11)->nullable();
            $table->string('telefone', 11);
            $table->string('email')->unique();
            $table->date('data_nasc')->nullable();
            $table->string('estado_civil')->nullable();
            $table->boolean('membro')->nullable();
            $table->boolean('batizada')->nullable();
            $table->boolean('obreira')->nullable();
            $table->string('lider')->nullable();
            $table->date('membro_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        //PAIS
        Schema::create('pais' , function(Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cpf', 11)->nullable();
            $table->string('telefone', 11);
            $table->string('email')->unique();
            $table->date('data_nasc')->nullable();
            $table->string('estado_civil')->nullable();
            $table->boolean('membro')->nullable();
            $table->boolean('batizado')->nullable();
            $table->boolean('obreiro')->nullable();
            $table->string('lider')->nullable();
            $table->date('membro_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        //ENDERECOS
        Schema::create('enderecos', function (Blueprint $table) {
            $table->id();

            // Relacionamento (MAE)
            $table->foreignId('mae_id')->nullable()->constrained('maes')->onDelete('cascade');
            $table->foreignId('pai_id')->nullable()->constrained('pais')->onDelete('cascade');

            // Campos de endereço
            $table->string('descricao')->nullable();
            $table->string('cep', 9);
            $table->string('logradouro');
            $table->string('numero', 10);
            $table->string('complemento')->nullable();
            $table->string('bairro');
            $table->string('cidade');
            $table->string('estado', 2);
            $table->string('pais')->default('Brasil');

            $table->timestamps();
        });

        //MEDIDAS DA CRIANÇA
        Schema::create('medidasCriancas', function(Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('crianca_id')->nullable()->constrained('criancas')->onDelete('cascade');
            $table->decimal('peso',12,2)->nullable();
            $table->decimal('altura',12,2)->nullable();
            $table->decimal('temperatura',12,2)->nullable();
            $table->integer('idade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enderecos');
        Schema::dropIfExists('pais');
        Schema::dropIfExists('maes');
        Schema::dropIfExists('criancas');
    }
};
