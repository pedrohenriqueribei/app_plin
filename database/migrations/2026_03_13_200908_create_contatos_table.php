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
        Schema::create('contatos', function (Blueprint $table) {
            $table->id();

            // Relacionamento opcional com o usuário logado (professor/coordenador)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            
            $table->string('assunto');
            $table->enum('prioridade', ['baixa', 'alta'])->default('baixa');
            $table->text('mensagem');
            
            // Controle de atendimento
            $table->boolean('lido')->default(false);
            $table->text('resposta_adm')->nullable();
            $table->timestamp('respondido_em')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contatos');
    }
};
