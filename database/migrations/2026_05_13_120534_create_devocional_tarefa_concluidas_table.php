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
        Schema::create('devocional_tarefa_concluidas', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELACIONAMENTOS
            |--------------------------------------------------------------------------
            */

            $table->foreignId('crianca_id')
                ->constrained('criancas')
                ->cascadeOnDelete();

            $table->foreignId('tarefa_id')
                ->constrained('devocional_tarefas')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | RESPONSÁVEL
            |--------------------------------------------------------------------------
            */

            $table->string('responsavel_type');

            $table->unsignedBigInteger('responsavel_id');

            $table->index(
                ['responsavel_type', 'responsavel_id'],
                'resp_idx'
            );

            /*
            |--------------------------------------------------------------------------
            | CONCLUSÃO
            |--------------------------------------------------------------------------
            */

            $table->timestamp('data_conclusao');

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | REGRAS
            |--------------------------------------------------------------------------
            */

            // Evita marcar a mesma tarefa duas vezes
            $table->unique([
                'crianca_id',
                'tarefa_id',
            ]);

            /*
            |--------------------------------------------------------------------------
            | ÍNDICES
            |--------------------------------------------------------------------------
            */

            $table->index('data_conclusao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devocional_tarefa_concluidas');
    }
};