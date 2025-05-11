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
        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crianca_id')->constrained()->onDelete('cascade');
            $table->foreignId('evento_id')->constrained('eventos'); //id do evento, culto ou atividade extra
            $table->timestamp('checkin_at');
            $table->foreignId('responsavel_id'); // mãe ou pai ou tutor
            $table->string('tipo_responsavel'); // 'mae' ou 'pai' ou tutor
            $table->text('observacao_responsavel')->nullable();
            $table->text('observacao_professor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('check_ins');
    }
};
