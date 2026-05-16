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
        Schema::create('devocionais', function (Blueprint $table) {

            $table->id();

            $table->string('titulo');

            $table->text('descricao')
                ->nullable();

            $table->date('data_inicio');

            $table->date('data_fim')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | RELACIONAMENTOS
            |--------------------------------------------------------------------------
            */

            $table->foreignId('igreja_id')
                ->constrained('igrejas')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | AUDITORIA
            |--------------------------------------------------------------------------
            */

            $table->nullableMorphs('created_by');

            $table->nullableMorphs('updated_by');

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

            $table->index('data_inicio');

            $table->index('data_fim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devocionais');
    }
};