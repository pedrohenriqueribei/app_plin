<?php

use App\Enums\DiaSemana;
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
        Schema::create('devocional_tarefas', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELACIONAMENTO
            |--------------------------------------------------------------------------
            */

            $table->foreignId('devocional_id')
                ->constrained('devocionais')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | CONTEÚDO
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('ordem')
                ->default(0);

            $table->string('titulo');

            $table->text('descricao')
                ->nullable();

            $table->string('imagem')
                ->nullable();

            $table->longText('video_texto')
                ->nullable();

            $table->string('video_url')
                ->nullable();

            $table->enum(
                'dia_semana',
                array_column(DiaSemana::cases(), 'value')
            )->nullable();

            $table->text('sugestao_leitura')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | ÍNDICES
            |--------------------------------------------------------------------------
            */

            $table->index('ordem');

            $table->index('dia_semana');

            $table->unique([
                'devocional_id',
                'ordem'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devocional_tarefas');
    }
};