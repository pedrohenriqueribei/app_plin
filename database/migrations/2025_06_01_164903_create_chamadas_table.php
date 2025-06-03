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
        Schema::create('chamadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crianca_id')->constrained('criancas')->onDelete('cascade');
            $table->foreignId('professor_id')->constrained('professores')->onDelete('cascade');
            $table->foreignId('checkin_id')->constrained('check_ins')->onDelete('cascade');
            $table->boolean('propagada')->nullable();
            $table->dateTime('dt_propagacao')->nullable();
            $table->boolean('atendida')->nullable();
            $table->dateTime('dt_atendimento')->nullable();
            $table->text('motivo')->nullable();
            $table->string('decisao_responsavel')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chamadas');
    }
};
