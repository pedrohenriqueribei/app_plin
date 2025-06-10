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
        Schema::create('inscricoes', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade');
            $table->foreignId('crianca_id')->constrained('criancas')->onDelete('cascade');
            $table->foreignId('mae_id')->nullable()->constrained('maes')->onDelete('cascade');
            $table->foreignId('pai_id')->nullable()->constrained('pais')->onDelete('cascade');
            $table->foreignId('classe_id')->constrained('classe_alunos')->onDelete('cascade');
            
            $table->integer('status_pagamento')->nullable();
            $table->string('comprovante')->nullable();
            
            $table->foreignId('igreja_id')->constrained('igrejas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscricoes');
    }
};
