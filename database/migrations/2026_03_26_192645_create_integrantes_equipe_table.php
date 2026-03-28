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
        Schema::create('integrantes_equipes', function (Blueprint $table) {
            $table->id();

            // relação com equipe
            $table->foreignId('equipe_id')
                  ->constrained('equipes_eventos')
                  ->cascadeOnDelete();

            // relação polimórfica (professor
            $table->morphs('integrante'); 
            $table->string('tarefa')->nullable();
            $table->boolean('realizado')->default(false);
            $table->timestamp('dt_realizado')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integrantes_equipes');
    }
};
