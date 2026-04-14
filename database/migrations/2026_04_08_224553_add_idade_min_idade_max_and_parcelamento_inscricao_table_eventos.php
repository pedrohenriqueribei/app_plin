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
        //
        Schema::table('eventos', function (Blueprint $table) {
            $table->integer('parcelamento')->nullable()->after('taxa_inscricao');
            $table->integer('idade_min')->nullable()->after('banner');
            $table->integer('idade_max')->nullable()->after('idade_min');
            $table->string('local', 100)->nullable()->after('dt_limite_inscricoes');
        });

        Schema::table('inscricoes', function(Blueprint $table){
            $table->dropColumn('comprovante');

            $table->integer('parcelamento')->nullable()->after('status_pagamento');
        });

        Schema::create('parcelas_inscricao', function(Blueprint $table){
            $table->id();
            $table->foreignId('inscricao_id')->constrained('inscricoes')->cascadeOnDelete();
            $table->integer('numero_parcela');
            $table->decimal('valor_parcela', 8, 2);
            $table->date('dt_vencimento');
            $table->string('status')->default('pendente');
            $table->date('dt_pagamento')->nullable();
            $table->string('forma_pagamento')->nullable();
            $table->string('comprovante')->nullable();
            $table->unsignedBigInteger('confirmado_por')->nullable();
            $table->timestamps();
            $table->unique(['inscricao_id', 'numero_parcela']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn(['parcelamento', 'idade_min', 'idade_max', 'local']);
        });

        Schema::table('inscricoes', function(Blueprint $table){
            $table->string('comprovante')->nullable();
            $table->dropColumn('parcelamento');
        });

        Schema::dropIfExists('parcelas_inscricao');
    }
};
