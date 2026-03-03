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
        Schema::create('reunioes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('igreja_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coordenador_id')->nullable()
                ->constrained('coordenadores')
                ->nullOnDelete();

            $table->string('titulo');
            $table->text('descricao')->nullable();

            $table->date('data');
            $table->time('hora_inicio');
            $table->time('hora_fim')->nullable();

            $table->string('local')->nullable();
            $table->boolean('online')->default(false);
            $table->string('link_reuniao')->nullable();

            $table->enum('status', ['agendada', 'realizada', 'cancelada'])
                ->default('agendada');

            $table->enum('tipo', ['professores', 'coordenacao', 'pais', 'geral'])
                ->default('professores');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reunioes');
    }
};
