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
        Schema::create('reuniao_participantes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reuniao_id')->constrained('reunioes')->cascadeOnDelete();

            // pode ser professor ou coordenador
            $table->unsignedBigInteger('participante_id');
            $table->string('participante_type'); // Professor, Coordenador, etc

            $table->enum('status', [
                'pendente',
                'confirmado',
                'recusado',
                'presente',
                'ausente'
            ])->default('pendente');

            $table->timestamp('confirmado_em')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reuniao_participantes');
    }
};
